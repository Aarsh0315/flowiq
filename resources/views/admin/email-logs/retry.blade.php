<form id="retry-email-{{ $email->id }}-{{ $layout }}" method="post" action="{{ route('admin.email-logs.retry', $email) }}">
    @csrf @method('PATCH')
    <button type="submit" class="rounded-xl px-3 py-2 text-xs font-semibold admin-btn-secondary"
        data-confirm-form="retry-email-{{ $email->id }}-{{ $layout }}"
        data-confirm-title="Retry this email?"
        data-confirm-message="{{ $email->error_code === 'outcome_unknown' ? 'Check the transport first. This email may already have been accepted.' : 'This adds another attempt to the email queue.' }}"
        data-confirm-action="Retry email">Retry</button>
</form>
