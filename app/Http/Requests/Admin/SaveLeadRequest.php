<?php

namespace App\Http\Requests\Admin;

use App\Models\Lead;
use App\Services\Content\ProductContentService;
use App\Services\Settings\WebsiteSettings;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveLeadRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->routeIs('admin.leads.store') && $this->filled('estimated_value') && $this->input('currency') === null) {
            $this->merge(['currency' => app(WebsiteSettings::class)->values()['lead_currency']]);
        }
    }

    public function rules(): array
    {
        $products = array_column(app(ProductContentService::class)->getInternalProducts(), 'slug');
        $lead = $this->route('lead');
        $currentProduct = $lead?->interested_product;
        if ($currentProduct) {
            $products[] = $currentProduct;
        }

        return [
            'full_name' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'required_without:phone', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:40', 'regex:/^\+?[0-9 ().-]+$/', 'regex:/^(?:\D*\d){7,}\D*$/'],
            'company_name' => ['nullable', 'string', 'max:160'],
            'interested_product' => ['nullable', 'string', Rule::in($products)],
            'assigned_to' => [
                'nullable', 'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where(function ($eligible) use ($lead): void {
                    $eligible->where(fn ($active) => $active->where('is_admin', true)->where('is_active', true));
                    if ($lead?->assigned_to) {
                        $eligible->orWhere('id', $lead->assigned_to);
                    }
                })),
            ],
            'priority' => ['required', 'string', Rule::in(array_keys(Lead::PRIORITIES))],
            'estimated_value' => ['nullable', 'string', 'regex:/^\d{1,12}(?:\.\d{1,2})?$/'],
            'currency' => ['nullable', 'required_with:estimated_value', 'string', Rule::in(Lead::CURRENCIES)],
            'separate_prospect' => ['sometimes', 'accepted'],
            'internal_notes' => ['nullable', 'string', 'max:10000'],
        ];
    }

    public function leadAttributes(): array
    {
        $attributes = $this->safe()->except(['estimated_value', 'separate_prospect', 'currency']);
        if (isset($attributes['email'])) {
            $attributes['email'] = Str::lower($attributes['email']);
        }
        if (array_key_exists('phone', $attributes)) {
            $attributes['phone_digits'] = Lead::phoneDigits($attributes['phone']);
        }

        if ($this->has('estimated_value')) {
            $amount = $this->validated('estimated_value');
            $attributes['estimated_value_minor'] = null;
            $attributes['currency'] = null;
            if ($amount !== null) {
                [$whole, $fraction] = array_pad(explode('.', $amount), 2, '');
                $attributes['estimated_value_minor'] = (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
                $attributes['currency'] = $this->validated('currency');
            }
        }

        return $attributes;
    }
}
