<?php

namespace App\Services\Settings;

use App\Models\Lead;
use App\Models\WebsiteSetting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class WebsiteSettings
{
    public const SECTIONS = [
        'general' => 'General Settings', 'contact' => 'Contact Information', 'social' => 'Social Media',
        'seo' => 'SEO Settings', 'content' => 'Website Content', 'business' => 'Business Preferences',
        'notifications' => 'Notification Preferences', 'email' => 'Email Preferences',
    ];

    private ?array $values = null;

    public function values(): array
    {
        return $this->values ??= WebsiteSetting::query()->get(['key', 'value'])->mapWithKeys(
            fn (WebsiteSetting $setting): array => [$setting->key => $setting->value]
        )->all();
    }

    public function publicValues(): array
    {
        return Arr::only($this->values(), [
            ...array_keys(config('website.general')), ...array_keys(config('website.contact')),
            ...array_keys(config('website.social')), ...array_keys(config('website.seo')),
            ...array_keys(config('website.content')), 'business_hours',
        ]);
    }

    public function rules(string $section): array
    {
        $rules = [];
        foreach (config('website.'.$section) as $key => [, $type, , $limit]) {
            $rules[$key] = match ($type) {
                'boolean' => ['required', 'boolean'],
                'timezone' => ['required', 'string', 'timezone:all', 'max:'.$limit],
                'currency' => ['present', 'nullable', 'string', Rule::in(Lead::CURRENCIES)],
                'url' => [
                    'bail', 'present', 'nullable', 'string', 'url:https', 'max:'.$limit,
                    function (string $attribute, string $url, \Closure $fail): void {
                        $parts = parse_url($url);
                        if (empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
                            $fail('Enter a public HTTPS URL without embedded credentials.');
                        }
                    },
                ],
                'email-list' => [
                    'bail', 'present', 'nullable', 'string', 'max:'.$limit,
                    function (string $attribute, string $value, \Closure $fail): void {
                        if (Validator::make(['addresses' => $this->emailList($value)], [
                            'addresses' => ['array', 'max:10'],
                            'addresses.*' => ['required', 'email:rfc', 'max:255'],
                        ])->fails()) {
                            $fail('Enter up to ten valid email addresses, separated by commas or new lines.');
                        }
                    },
                ],
                'email' => ['present', 'nullable', 'string', 'email', 'max:'.$limit],
                'tel' => ['present', 'nullable', 'string', 'regex:/^\+?[0-9 ().-]+$/', 'regex:/^(?:\D*\d){5,}\D*$/', 'max:'.$limit],
                'whatsapp' => ['present', 'nullable', 'string', 'regex:/^\+[1-9]\d{6,14}$/'],
                'optional-textarea' => ['present', 'nullable', 'string', 'max:'.$limit],
                default => ['required', 'string', 'max:'.$limit],
            };
        }

        return $rules;
    }

    public function update(string $section, array $validated): array
    {
        $changed = [];
        foreach (config('website.'.$section) as $key => [$label, $type]) {
            $value = $type === 'boolean' ? (bool) $validated[$key] : $validated[$key];
            if ($type === 'email-list' && $value !== null) {
                $value = implode("\n", $this->emailList($value)) ?: null;
            }
            $setting = WebsiteSetting::query()->findOrFail($key);
            if ($setting->value !== $value) {
                $setting->value = $value;
                $setting->save();
                $changed[] = $label;
            }
        }

        $this->values = null;

        return $changed;
    }
    private function emailList(string $value): array
    {
        $addresses = preg_split('/[\r\n,]+/', $value, flags: PREG_SPLIT_NO_EMPTY);

        return array_values(array_unique(array_filter(array_map(fn ($address) => strtolower(trim($address)), $addresses))));
    }

}
