<?php

namespace App\Http\Requests\Web;

use App\Models\ContactEnquiry;
use App\Services\Content\CompanyContentService;
use App\Services\Content\ProductContentService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreContactEnquiryRequest extends FormRequest
{
    public const DUPLICATE_WINDOW_MINUTES = 15;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $cleanString = static fn (mixed $val): string => is_string($val)
            ? trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $val) ?? '')
            : '';

        $relatedProduct = $cleanString($this->input('related_product'));

        $this->merge([
            'full_name' => $cleanString($this->input('full_name')),
            'business_email' => Str::lower($cleanString($this->input('business_email'))),
            'company_name' => $cleanString($this->input('company_name')),
            'enquiry_type' => $cleanString($this->input('enquiry_type')),
            'related_product' => $relatedProduct !== '' ? $relatedProduct : null,
            'message' => is_string($this->input('message'))
                ? trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $this->input('message')) ?? '')
                : '',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $allowedTopics = app(CompanyContentService::class)->getContactPageData()['enquiry_types'] ?? [];
        $allowedProducts = array_column(app(ProductContentService::class)->getAllProducts(), 'slug');

        return [
            // Honeypot trap — must remain empty for legitimate visitors
            'website_url' => ['nullable', 'string', 'max:0'],

            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'business_email' => ['required', 'string', 'email', 'max:255'],
            'company_name' => ['required', 'string', 'min:2', 'max:160'],
            'enquiry_type' => ['required', 'string', Rule::in($allowedTopics)],
            'related_product' => ['nullable', 'string', Rule::in($allowedProducts)],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
            'privacy_consent' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website_url.max' => 'Unable to process your submission. Please try again.',
            'full_name.required' => 'Please enter your full name.',
            'business_email.required' => 'Please enter your business email address.',
            'business_email.email' => 'Please enter a valid email address.',
            'company_name.required' => 'Please enter your company name.',
            'enquiry_type.required' => 'Please select an enquiry focus.',
            'enquiry_type.in' => 'Please choose a valid enquiry focus from the list.',
            'related_product.in' => 'Please select a valid FlowIQ product.',
            'message.required' => 'Please share a brief overview of your project or workflow.',
            'message.min' => 'Please provide at least 10 characters describing your enquiry.',
            'privacy_consent.accepted' => 'Please confirm consent so our team can review your enquiry.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                // Spam check: reject link-stuffing spam payloads (4+ external URLs)
                $message = (string) $this->input('message');
                if (preg_match_all('/https?:\/\/|www\./i', $message) >= 4) {
                    $validator->errors()->add(
                        'message',
                        'Please remove excessive external links from your enquiry message.'
                    );

                    return;
                }

                // Duplicate submission check within recent window
                $hash = $this->submissionHash();
                $duplicateExists = ContactEnquiry::withTrashed()
                    ->where('submission_hash', $hash)
                    ->where('submitted_at', '>=', now()->subMinutes(self::DUPLICATE_WINDOW_MINUTES))
                    ->exists();

                if ($duplicateExists) {
                    $validator->errors()->add(
                        'duplicate',
                        'We have already received this exact enquiry recently. Our team will review it shortly.'
                    );
                }
            },
        ];
    }

    public function submissionHash(): string
    {
        return ContactEnquiry::computeSubmissionHash(
            (string) $this->input('business_email'),
            (string) $this->input('company_name'),
            (string) $this->input('enquiry_type'),
            $this->input('related_product'),
            (string) $this->input('message')
        );
    }
}
