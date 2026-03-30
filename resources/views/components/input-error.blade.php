@props(['messages'])
@if ($messages)
  @foreach ((array) $messages as $message)
    <p {{ $attributes }} style="color:#f66;font-size:0.8rem;margin-top:4px;font-family:'Rajdhani',sans-serif;">{{ $message }}</p>
  @endforeach
@endif

