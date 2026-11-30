<?php

namespace App\Http\Requests\Web;

use App\Models\DemoRequest;
use App\Services\Content\ProductContentService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreDemoRequest extends FormRequest
{
    public const DUPLICATE_WINDOW_MINUTES = 15;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $clean = static fn (mixed $val): string => is_string($val)
            ? trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $val) ?? '')
            : '';

        $nullable = static function (mixed $val) use ($clean): ?string {
            $trimmed = $clean($val);

            return $trimmed !== '' ? $trimmed : null;
        };

        $contactMethod = $clean($this->input('preferred_contact_method'));

        $this->merge([
            'first_name' => $clean($this->input('first_name')),
            'last_name' => $clean($this->input('last_name')),
            'business_email' => Str::lower($clean($this->input('business_email'))),
            'company_name' => $clean($this->input('company_name')),
            'interested_product' => $clean($this->input('interested_product')),
            'business_requirements' => is_string($this->input('business_requirements'))
                ? trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $this->input('business_requirements')) ?? '')
                : '',
            'preferred_contact_method' => $contactMethod !== '' ? $contactMethod : 'email',
            'country_code' => $nullable($this->input('country_code')),
            'phone_number' => $nullable($this->input('phone_number')),
            'country' => $nullable($this->input('country')),
            'preferred_language' => $nullable($this->input('preferred_language')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $productService = app(ProductContentService::class);
        $demoMeta = $productService->getBookDemoPageData(null);
        $allowedProducts = array_column($productService->getAllProducts(), 'slug');

        return [
            // Honeypot spam protection trap — must remain empty
            'website_url' => ['nullable', 'string', 'max:0'],

            'first_name' => ['required', 'string', 'min:2', 'max:80'],
            'last_name' => ['required', 'string', 'min:2', 'max:80'],
            'business_email' => ['required', 'string', 'email', 'max:255'],
            'company_name' => ['required', 'string', 'min:2', 'max:160'],
            'interested_product' => ['required', 'string', Rule::in($allowedProducts)],
            'business_requirements' => ['required', 'string', 'min:10', 'max:4000'],

            'preferred_contact_method' => ['required', 'string', Rule::in(array_keys(DemoRequest::CONTACT_METHODS))],
            'country_code' => ['nullable', 'string', Rule::in($demoMeta['dial_codes'] ?? [])],
            'phone_number' => [
                'nullable',
                'required_if:preferred_contact_method,phone,whatsapp',
                'string',
                'max:32',
                'regex:/^[0-9+\-\s()]{5,32}$/',
            ],
            'country' => ['nullable', 'string', Rule::in($demoMeta['countries'] ?? [])],
            'preferred_language' => ['nullable', 'string', Rule::in($demoMeta['languages'] ?? [])],
            'privacy_consent' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website_url.max' => 'Unable to process your demo request. Please try again.',
            'first_name.required' => 'Please enter your first name.',
            'last_name.required' => 'Please enter your last name.',
            'business_email.required' => 'Please enter your business email address.',
            'business_email.email' => 'Please enter a valid business email address.',
            'company_name.required' => 'Please enter your company name.',
            'interested_product.required' => 'Please choose a product of interest.',
            'interested_product.in' => 'Please select one of the available FlowIQ products.',
            'business_requirements.required' => 'Please describe what you would like to automate.',
            'business_requirements.min' => 'Please share at least 10 characters describing your workflow goals.',
            'preferred_contact_method.in' => 'Please choose a valid preferred contact method.',
            'phone_number.required_if' => 'Please provide a phone number when selecting Phone Call or WhatsApp as your preferred contact method.',
            'phone_number.regex' => 'Please enter a valid phone number.',
            'privacy_consent.accepted' => 'Please confirm consent so our team can review your demo request.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                // Link-stuffing spam protection
                $requirements = (string) $this->input('business_requirements');
                if (preg_match_all('/https?:\/\/|www\./i', $requirements) >= 4) {
                    $validator->errors()->add(
                        'business_requirements',
                        'Please remove excessive external links from your requirements.'
                    );

                    return;
                }

                // Duplicate submission guard within 15-minute window
                $hash = $this->submissionHash();
                $duplicateExists = DemoRequest::withTrashed()
                    ->where('submission_hash', $hash)
                    ->where('submitted_at', '>=', now()->subMinutes(self::DUPLICATE_WINDOW_MINUTES))
                    ->exists();

                if ($duplicateExists) {
                    $validator->errors()->add(
                        'duplicate',
                        'We have already received this exact demo request recently. Our team will review it and follow up.'
                    );
                }
            },
        ];
    }

    public function submissionHash(): string
    {
        return DemoRequest::computeSubmissionHash(
            (string) $this->input('business_email'),
            (string) $this->input('company_name'),
            (string) $this->input('interested_product'),
            (string) $this->input('business_requirements')
        );
    }
}
