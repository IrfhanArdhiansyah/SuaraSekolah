@props([
    'name' => 'sparkles',
    'size' => '20',
    'class' => ''
])

@php
    $sizeNum = is_numeric($size) ? $size : '20';
    $customClass = $class ? " {$class}" : '';
@endphp

@switch($name)
    @case('waving-hand')
        <svg class="svg-emoji{{ $customClass }}" width="{{ $sizeNum }}" height="{{ $sizeNum }}" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M19.5 3C18.67 3 18 3.67 18 4.5V14.25L17.25 14C16.42 13.72 15.53 14.17 15.25 15C14.97 15.83 15.42 16.72 16.25 17L18.5 17.75V19.5C18.5 24.19 22.31 28 27 28C31.69 28 35.5 24.19 35.5 19.5V11.5C35.5 10.67 34.83 10 34 10C33.17 10 32.5 10.67 32.5 11.5V13H31V7.5C31 6.67 30.33 6 29.5 6C28.67 6 28 6.67 28 7.5V13H26.5V5.5C26.5 4.67 25.83 4 25 4C24.17 4 23.5 4.67 23.5 5.5V13H22V4.5C22 3.67 21.33 3 20.5 3H19.5Z" fill="url(#wave-grad)"/>
            <path d="M7 6C6.45 6 6 6.45 6 7C6 11.42 9.58 15 14 15C14.55 15 15 14.55 15 14C15 13.45 14.55 13 14 13C10.69 13 8 10.31 8 7C8 6.45 7.55 6 7 6Z" fill="#F59E0B" opacity="0.6"/>
            <path d="M4 10C3.45 10 3 10.45 3 11C3 16.52 7.48 21 13 21C13.55 21 14 20.55 14 20C14 19.45 13.55 19 13 19C8.58 19 5 15.42 5 11C5 10.45 4.55 10 4 10Z" fill="#F59E0B" opacity="0.4"/>
            <defs>
                <linearGradient id="wave-grad" x1="15" y1="3" x2="33" y2="28" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#FCD34D"/>
                    <stop offset="1" stop-color="#F59E0B"/>
                </linearGradient>
            </defs>
        </svg>
        @break

    @case('lightbulb')
        <svg class="svg-emoji{{ $customClass }}" width="{{ $sizeNum }}" height="{{ $sizeNum }}" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M12 2C8.13 2 5 5.13 5 9C5 11.38 6.19 13.47 8 14.74V17C8 17.55 8.45 18 9 18H15C15.55 18 16 17.55 16 17V14.74C17.81 13.47 19 11.38 19 9C19 5.13 15.87 2 12 2Z" fill="url(#bulb-grad)"/>
            <path d="M9 21C9 21.55 9.45 22 10 22H14C14.55 22 15 21.55 15 21V20H9V21Z" fill="#94A3B8"/>
            <circle cx="12" cy="9" r="3" fill="#FFFBEB" opacity="0.8"/>
            <defs>
                <linearGradient id="bulb-grad" x1="5" y1="2" x2="19" y2="18" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#FDE047"/>
                    <stop offset="1" stop-color="#F59E0B"/>
                </linearGradient>
            </defs>
        </svg>
        @break

    @case('rocket')
        <svg class="svg-emoji{{ $customClass }}" width="{{ $sizeNum }}" height="{{ $sizeNum }}" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M13.5 2C13.5 2 18.5 3 20.5 8C22.5 13 21 16 21 16L16 14.5L14 17.5L8 15.5L7 10L13.5 2Z" fill="url(#rocket-body)"/>
            <path d="M13.5 2C11 5 10 9 10 9L15 14C15 14 19 13 22 10.5C20.5 4.5 13.5 2 13.5 2Z" fill="url(#rocket-head)"/>
            <circle cx="15.5" cy="8.5" r="2" fill="#E0F2FE"/>
            <path d="M4 18C4 18 6.5 17.5 8 15.5L9 16.5C7 18 6.5 20.5 6.5 20.5L4 18Z" fill="#EF4444"/>
            <path d="M7 21C7 21 8.5 18 10 17.5L11 18.5C10.5 20 8.5 21.5 8.5 21.5L7 21Z" fill="#F59E0B"/>
            <path d="M4 22C3 21 4.5 19 5.5 19L5 20.5L4 22Z" fill="#FDE047"/>
            <defs>
                <linearGradient id="rocket-body" x1="7" y1="2" x2="22" y2="17.5" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#F8FAFC"/>
                    <stop offset="1" stop-color="#E2E8F0"/>
                </linearGradient>
                <linearGradient id="rocket-head" x1="10" y1="2" x2="22" y2="14" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#1685f8"/>
                    <stop offset="1" stop-color="#026B96"/>
                </linearGradient>
            </defs>
        </svg>
        @break

    @case('sparkles')
        <svg class="svg-emoji{{ $customClass }}" width="{{ $sizeNum }}" height="{{ $sizeNum }}" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M12 2L13.8 8.2L20 10L13.8 11.8L12 18L10.2 11.8L4 10L10.2 8.2L12 2Z" fill="url(#sparkle-main)"/>
            <path d="M19 15L19.9 17.1L22 18L19.9 18.9L19 21L18.1 18.9L16 18L18.1 17.1L19 15Z" fill="#38ACD1"/>
            <path d="M5 4L5.6 5.4L7 6L5.6 6.6L5 8L4.4 6.6L3 6L4.4 5.4L5 4Z" fill="#FCD34D"/>
            <defs>
                <linearGradient id="sparkle-main" x1="4" y1="2" x2="20" y2="18" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#38ACD1"/>
                    <stop offset="0.5" stop-color="#1685f8"/>
                    <stop offset="1" stop-color="#026B96"/>
                </linearGradient>
            </defs>
        </svg>
        @break

    @case('shield-check')
        <svg class="svg-emoji{{ $customClass }}" width="{{ $sizeNum }}" height="{{ $sizeNum }}" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M12 2L4 5V11C4 16.55 7.42 21.74 12 23C16.58 21.74 20 16.55 20 11V5L12 2Z" fill="url(#shield-grad)"/>
            <path d="M10 15.5L6.5 12L7.91 10.59L10 12.67L16.09 6.59L17.5 8L10 15.5Z" fill="#FFFFFF"/>
            <defs>
                <linearGradient id="shield-grad" x1="4" y1="2" x2="20" y2="23" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#10B981"/>
                    <stop offset="1" stop-color="#059669"/>
                </linearGradient>
            </defs>
        </svg>
        @break

    @case('megaphone')
        <svg class="svg-emoji{{ $customClass }}" width="{{ $sizeNum }}" height="{{ $sizeNum }}" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M18 11V6L6 10V14L18 18V13H20C20.55 13 21 12.55 21 12C21 11.45 20.55 11 20 11H18Z" fill="url(#mega-grad)"/>
            <path d="M4 10H6V14H4C3.45 14 3 13.55 3 13V11C3 10.45 3.45 10 4 10Z" fill="#025B7D"/>
            <path d="M7 14L8 19C8.2 19.6 8.7 20 9.3 20H10C10.6 20 11 19.6 11 19V14H7Z" fill="#1685f8"/>
            <defs>
                <linearGradient id="mega-grad" x1="6" y1="6" x2="21" y2="18" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#1685f8"/>
                    <stop offset="1" stop-color="#026B96"/>
                </linearGradient>
            </defs>
        </svg>
        @break

    @default
        <svg class="svg-emoji{{ $customClass }}" width="{{ $sizeNum }}" height="{{ $sizeNum }}" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="12" cy="12" r="10" fill="#026B96"/>
        </svg>
@endswitch
