@props(['src', 'fallback'])
@php
    $bundled = 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/83/Lambang_Kab_Jembrana.png/1280px-Lambang_Kab_Jembrana.png';
@endphp
<img src="{{ $src === $bundled ? asset('images/lambang-jembrana.webp') : $src }}"
     onerror="this.onerror=null;this.src='{{ $fallback }}';" {{ $attributes }}>
