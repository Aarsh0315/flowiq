<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'proposal_sent' => 'Proposal Sent',
        'negotiation' => 'Negotiation',
        'won' => 'Won',
        'lost' => 'Lost',
    ];

    public const CLOSED = ['won', 'lost'];

    public const PRIORITIES = ['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'];

    public const CURRENCIES = ['INR', 'USD', 'EUR', 'GBP', 'AED', 'SGD', 'AUD', 'CAD'];

    protected $fillable = [
        'full_name', 'email', 'phone', 'phone_digits', 'company_name', 'interested_product',
        'assigned_to', 'status', 'priority', 'estimated_value_minor', 'currency',
        'internal_notes', 'lost_reason',
    ];

    protected function casts(): array
    {
        return ['estimated_value_minor' => 'integer'];
    }

    protected static function booted(): void
    {
        static::creating(function (Lead $lead): void {
            $lead->reference ??= 'LEAD-'.Str::upper((string) Str::ulid());
        });
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function sources(): HasMany
    {
        return $this->hasMany(LeadSource::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class);
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(LeadFollowUp::class);
    }

    public static function phoneDigits(?string $phone): ?string
    {
        return preg_replace('/\D+/', '', $phone ?? '') ?: null;
    }

    public static function matchingCustomer(?string $email, ?string $phone): Builder
    {
        $digits = self::phoneDigits($phone);

        return self::withTrashed()->where(function (Builder $query) use ($email, $digits): void {
            $query->whereRaw('0 = 1');
            if (filled($email)) {
                $query->orWhere('email', Str::lower(trim($email)));
            }
            if (strlen($digits ?? '') >= 7) {
                $query->orWhere('phone_digits', $digits);
            }
        });
    }

    public static function formatMinor(int $amount): string
    {
        return intdiv($amount, 100).'.'.str_pad((string) ($amount % 100), 2, '0', STR_PAD_LEFT);
    }

    public function formattedEstimate(): ?string
    {
        return $this->estimated_value_minor === null ? null
            : $this->currency.' '.self::formatMinor($this->estimated_value_minor);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'interested_product', 'slug');
    }
}
