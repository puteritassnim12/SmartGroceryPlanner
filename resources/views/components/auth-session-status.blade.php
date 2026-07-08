@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-[#708238]']) }}>
        {{ $status }}
    </div>
@endif
