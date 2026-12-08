@props(['code' => 'en', 'width' => 20, 'height' => 14])
@php
    $locale = strtolower((string) $code);
@endphp
<span class="d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: {{ $width }}px; height: {{ $height }}px; border-radius: 3px; overflow: hidden; box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.14); vertical-align: middle;">
    @if($locale === 'tet' || $locale === 'tl')
        {{-- Timor-Leste Flag --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 24" width="{{ $width }}" height="{{ $height }}" aria-label="Timor-Leste">
            <rect width="36" height="24" fill="#DC241F"/>
            <polygon points="0,0 18,12 0,24" fill="#FFC726"/>
            <polygon points="0,0 12,12 0,24" fill="#000000"/>
            <polygon points="4.3,9.2 5.1,11.4 7.4,11.5 5.5,12.9 6.2,15.1 4.3,13.8 2.4,15.1 3.1,12.9 1.2,11.5 3.5,11.4" fill="#FFFFFF" transform="rotate(-18 4.3 12.2)"/>
        </svg>
    @elseif($locale === 'pt')
        {{-- Portugal Flag --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 24" width="{{ $width }}" height="{{ $height }}" aria-label="Portugal">
            <rect width="14.4" height="24" fill="#006600"/>
            <rect x="14.4" width="21.6" height="24" fill="#FF0000"/>
            <circle cx="14.4" cy="12" r="4.8" fill="#FFFF00" stroke="#B45309" stroke-width="0.6"/>
            <rect x="12.6" y="9.8" width="3.6" height="4.4" rx="1.6" fill="#FF0000" stroke="#FFFF00" stroke-width="0.5"/>
            <rect x="13.4" y="10.6" width="2.0" height="2.6" rx="0.8" fill="#FFFFFF"/>
        </svg>
    @elseif($locale === 'id')
        {{-- Indonesia Flag --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 24" width="{{ $width }}" height="{{ $height }}" aria-label="Indonesia">
            <rect width="36" height="12" fill="#CE1126"/>
            <rect y="12" width="36" height="12" fill="#FFFFFF"/>
        </svg>
    @elseif($locale === 'en' || $locale === 'gb' || $locale === 'uk')
        {{-- United Kingdom (Union Jack) Flag --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 36" width="{{ $width }}" height="{{ $height }}" aria-label="United Kingdom">
            <rect width="60" height="36" fill="#012169"/>
            <path d="M0,0 L60,36 M60,0 L0,36" stroke="#FFFFFF" stroke-width="7"/>
            <path d="M0,0 L60,36 M60,0 L0,36" stroke="#C8102E" stroke-width="3.6"/>
            <path d="M30,0 V36 M0,18 H60" stroke="#FFFFFF" stroke-width="11"/>
            <path d="M30,0 V36 M0,18 H60" stroke="#C8102E" stroke-width="6.5"/>
        </svg>
    @else
        {{-- Fallback Globe --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="{{ $width }}" height="{{ $height }}" fill="none" stroke="#f97316" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <line x1="2" y1="12" x2="22" y2="12"/>
            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
        </svg>
    @endif
</span>
