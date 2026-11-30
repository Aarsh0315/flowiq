<?php

namespace App\Services\Admin;

use App\Models\ContactEnquiry;
use App\Models\DemoRequest;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\User;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LeadWorkflow
{
    public function write(Closure $operation): mixed
    {
        // SQLite can immediately reject a deferred read transaction that tries to
        // become a writer. Back off after rollback so the competing writer can finish.
        return retry([10, 30, 90, 180], fn () => DB::transaction($operation), when: function ($error): bool {
            if (! $error instanceof QueryException || DB::connection()->getDriverName() !== 'sqlite') {
                return false;
            }

            $sqliteCode = (int) ($error->errorInfo[1] ?? 0) & 0xFF;

            return in_array($sqliteCode, [5, 6], true); // SQLITE_BUSY and SQLITE_LOCKED.
        });
    }

    public function submission(string $type, int $id): ContactEnquiry|DemoRequest
    {
        return match ($type) {
            'enquiry' => ContactEnquiry::withTrashed()->findOrFail($id),
            'demo' => DemoRequest::withTrashed()->findOrFail($id),
            default => abort(404),
        };
    }

    public function customer(ContactEnquiry|DemoRequest $submission): array
    {
        $isDemo = $submission instanceof DemoRequest;
        // Country-code labels include a country name. Copy the dialing prefix only.
        $dialingCode = Str::before($isDemo ? ($submission->country_code ?? '') : '', ' ');
        $phone = $isDemo ? $submission->phone_number : null;

        if ($phone && $dialingCode && ! str_starts_with($phone, '+')) {
            $phone = $dialingCode.' '.$phone;
        }

        return [
            'full_name' => $isDemo ? $submission->fullName() : $submission->full_name,
            'email' => Str::lower(trim($submission->business_email)),
            'phone' => $phone,
            'phone_digits' => Lead::phoneDigits($phone),
            'company_name' => $submission->company_name,
            'interested_product' => $isDemo ? $submission->interested_product : $submission->related_product,
        ];
    }

    public function convert(string $type, int $id, ?int $existingId, bool $confirmDuplicate, User $actor): Lead
    {
        $key = $type === 'enquiry' ? 'contact_enquiry_id' : 'demo_request_id';

        try {
            return $this->write(function () use ($type, $id, $existingId, $confirmDuplicate, $actor, $key): Lead {
                $submission = $this->submission($type, $id);
                $existing = LeadSource::where($key, $id)->first();
                if ($existing) {
                    return $existing->lead;
                }

                $customer = $this->customer($submission);
                $matches = Lead::matchingCustomer($customer['email'], $customer['phone']);
                if ($existingId !== null) {
                    $lead = $matches->find($existingId);
                    if (! $lead) {
                        throw ValidationException::withMessages(['lead_id' => 'Select a lead that matches this customer.']);
                    }
                } else {
                    if (! $confirmDuplicate && $matches->exists()) {
                        throw ValidationException::withMessages(['lead_id' => 'Link a matching lead or confirm that this is a separate prospect.']);
                    }
                    $lead = Lead::create($customer + ['status' => 'new', 'priority' => 'normal']);
                }

                $lead->sources()->create(['type' => $type, $key => $id]);
                $this->record($lead, $actor, 'source_linked', LeadSource::TYPES[$type]." {$submission->reference} linked.");

                return $lead;
            });
        } catch (UniqueConstraintViolationException $exception) {
            $source = LeadSource::where($key, $id)->first();
            if ($source) {
                return $source->lead;
            }

            throw $exception;
        }
    }

    public function record(Lead $lead, User $actor, string $type, string $description): void
    {
        $lead->activities()->create(['actor_id' => $actor->id, 'type' => $type, 'description' => $description]);
    }
}
