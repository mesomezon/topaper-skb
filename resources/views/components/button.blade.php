<button {{ $attributes->merge(['type' => 'submit', 'class' => 'rounded bg-black px-4 py-2 text-white']) }}>
    {{ $slot }}
</button>
