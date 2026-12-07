@php $gradId = 'logo-'.uniqid(); @endphp
<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
    <defs>
        <linearGradient id="{{ $gradId }}" x1="4" y1="4" x2="44" y2="44" gradientUnits="userSpaceOnUse">
            <stop stop-color="#3B82F6"/>
            <stop offset="0.55" stop-color="#2563EB"/>
            <stop offset="1" stop-color="#4338CA"/>
        </linearGradient>
    </defs>

    <rect width="48" height="48" rx="13" fill="url(#{{ $gradId }})"/>

    <path d="M24 9 39 17 24 25 9 17 24 9Z" fill="#fff" fill-opacity=".95"/>
    <path d="M9 17 24 25v14L9 31V17Z" fill="#fff" fill-opacity=".55"/>
    <path d="M39 17 24 25v14l15-8V17Z" fill="#fff" fill-opacity=".75"/>

    <circle cx="37.5" cy="36.5" r="6.5" fill="#10B981" stroke="#fff" stroke-width="2.5"/>
    <path d="m35 36.5 1.9 1.9 3.4-3.6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
