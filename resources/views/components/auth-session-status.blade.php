@props(['status'])

@if ($status)
    <div {{ $attributes->merge([
        'class' => 'rounded-xl border border-sage/30 bg-sage/10 px-4 py-3 text-sm font-medium text-espresso'
    ]) }}>
        {{ $status }}
    </div>
@endif