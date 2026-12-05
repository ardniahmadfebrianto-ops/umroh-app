<button {{ $attributes->merge(['type' => 'submit', 'class' => 'package-action package-action-delete']) }}>
    {{ $slot }}
</button>
