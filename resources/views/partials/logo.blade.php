@php
    $size = $size ?? 80;
    $logoAda = file_exists(public_path('images/logo-musaba.png'));
@endphp

@if ($logoAda)
    <img src="{{ asset('images/logo-musaba.png') }}" alt="Logo MUSABA"
         width="{{ $size }}" height="{{ $size }}" class="logo-img">
@else
    <span class="logo-fallback"
          style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ $size * 0.45 }}px;">
        <i class="bi bi-receipt"></i>
    </span>
@endif