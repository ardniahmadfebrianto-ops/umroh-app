@props([
    'id',
    'name' => null,
    'label',
    'type' => 'text',
    'icon' => null,
    'placeholder' => null,
    'autocomplete' => 'off',
    'value' => null,
    'validate' => null,
    'toggle' => false,
    'autofocus' => false,
])

@php
    $name ??= $id;
    $icons = [
        'mail' => '<rect x="3.5" y="5" width="17" height="14" rx="3" stroke="currentColor" stroke-width="1.6"/><path d="m5 7 7 5.5L19 7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>',
        'lock' => '<rect x="4.5" y="10" width="15" height="11" rx="2.5" stroke="currentColor" stroke-width="1.6"/><path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="12" cy="15.5" r="1.2" fill="currentColor"/>',
        'user' => '<circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.6"/><path d="M4 20a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>',
    ];
    $extra = match ($validate) {
        'email' => 'inputmode="email" autocapitalize="none" spellcheck="false" maxlength="255"',
        'name' => 'autocapitalize="words" maxlength="255"',
        default => '',
    };
@endphp

<div class="auth-field">
    <div class="auth-label-row">
        <label for="{{ $id }}">{{ $label }}</label>
        {{ $aside ?? '' }}
    </div>
    <div class="auth-input-wrap" data-field>
        @if ($icon && isset($icons[$icon]))
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">{!! $icons[$icon] !!}</svg>
        @endif
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            autocomplete="{{ $autocomplete }}" required @if ($autofocus) autofocus @endif
            @if ($validate) data-validate="{{ $validate }}" @endif
            @if ($type === 'password') data-password-input @endif
            aria-describedby="{{ $id }}-error" {!! $extra !!} />
        @if ($toggle)
            <button type="button" class="password-toggle" data-toggle-password aria-label="Tampilkan kata sandi">
                <svg data-eye-open viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>
                <svg data-eye-closed hidden viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6.2 0 9.5 6 9.5 6a15 15 0 0 1-2.6 3.2M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.3 6 9.5 6c1.2 0 2.3-.2 3.3-.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
            </button>
        @endif
        <span class="auth-state" aria-hidden="true"></span>
    </div>
    <p class="auth-error" id="{{ $id }}-error" data-error hidden role="alert"></p>
    <x-input-error :messages="$errors->get($name)" class="auth-error" />
</div>
