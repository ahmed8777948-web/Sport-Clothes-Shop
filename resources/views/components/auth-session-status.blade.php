@props(['status'])
@if ($status)
<div {{ $attributes->merge(['class' => 'alert-sp-success']) }}>{{ $status }}</div>
@endif

