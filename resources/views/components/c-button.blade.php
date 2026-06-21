@props(['variant' => 'primary', 'wrapperClass' => 'text-center p-3'])

<div class="{{ $wrapperClass }}">
    <button {{ $attributes->merge(['class' => "btn btn-{$variant}", 'type' => 'submit']) }}>
        {{ $slot }}
    </button>
</div>