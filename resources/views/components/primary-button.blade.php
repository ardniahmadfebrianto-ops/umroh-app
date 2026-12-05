<button {{ $attributes->merge(['type' => 'submit', 'class' => 'package-submit']) }}>
    {{ $slot }}
</button>
