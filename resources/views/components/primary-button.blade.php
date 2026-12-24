<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-gold btn-block']) }}>
    {{ $slot }}
</button>
