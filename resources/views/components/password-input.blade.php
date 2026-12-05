<div class="pw-field mt-1">
    <x-text-input type="password" data-password-input {{ $attributes->merge(['class' => 'block w-full pr-12']) }} />
    <button type="button" class="password-toggle" data-toggle-password aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi">
        <svg data-eye-open viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>
        <svg data-eye-closed hidden viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6.2 0 9.5 6 9.5 6a15 15 0 0 1-2.6 3.2M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.3 6 9.5 6c1.2 0 2.3-.2 3.3-.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
    </button>
</div>
