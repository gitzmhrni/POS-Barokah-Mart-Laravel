<div {{ $attributes->merge([
    'class' => 'bg-white overflow-hidden shadow-sm rounded-lg p-6'
]) }}>
    {{ $slot }}
</div>