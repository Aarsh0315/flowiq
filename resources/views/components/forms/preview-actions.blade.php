@props(['prefix', 'action'])

<div class="sales-consent">
    <input type="checkbox" id="{{ $prefix }}_privacy_consent" data-preview-field="privacy_consent" data-preview-required="true" aria-required="true">
    <label for="{{ $prefix }}_privacy_consent">I understand that this is a local preview and my information will stay in this browser tab. <span aria-hidden="true">*</span></label>
</div>
<p data-preview-validation-banner role="alert" class="hidden sales-feedback sales-feedback--error">Check the highlighted fields and confirm the preview notice.</p>
<p data-consultation-preview-feedback role="status" class="hidden sales-feedback">Preview complete. Your information stayed in this browser tab.</p>
<div class="sales-form-actions">
    <button type="button" disabled data-enable-preview data-consultation-submit class="marketing-button marketing-button--pink">{{ $action }}</button>
    <button type="reset" data-consultation-preview-reset class="marketing-button marketing-button--outline">Clear fields</button>
</div>
