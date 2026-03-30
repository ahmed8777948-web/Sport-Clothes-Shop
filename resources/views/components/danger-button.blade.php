<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-sp-primary']) }} style="background:var(--red);">
    {{ $slot }}
</button>
