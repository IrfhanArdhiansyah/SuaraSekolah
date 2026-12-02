@props(['name' => null, 'label' => null, 'variant' => 'solid'])

@php
    $aliases = [
        'paper-plane' => 'send',
        'send' => 'send',
        'star' => 'star',
        'chevron-right' => 'chevron-right',
        'chevron-down' => 'chevron-down',
        'circle-check' => 'circle-check',
        'check-circle' => 'circle-check',
        'check' => 'check',
        'tag' => 'tag',
        'arrow-right' => 'arrow-right',
        'arrow-left' => 'arrow-left',
        'arrow-up' => 'arrow-up',
        'circle-info' => 'info-circle',
        'info-circle' => 'info-circle',
        'shield-halved' => 'shield-check',
        'shield' => 'shield-check',
        'location-dot' => 'map-pin',
        'map-pin' => 'map-pin',
        'bolt' => 'bolt',
        'bolt-lightning' => 'bolt',
        'wifi' => 'wifi',
        'user-plus' => 'user-plus',
        'graduation-cap' => 'school',
        'school' => 'school',
        'lightbulb' => 'bulb',
        'bulb' => 'bulb',
        'bell' => 'bell',
        'clock-rotate-left' => 'history',
        'history' => 'history',
        'spinner' => 'loader-2',
        'loader' => 'loader-2',
        'loader-2' => 'loader-2',
        'lock' => 'lock',
        'envelope' => 'mail',
        'mail' => 'mail',
        'eye' => 'eye',
        'eye-slash' => 'eye-off',
        'eye-off' => 'eye-off',
        'book-open-reader' => 'book',
        'book' => 'book',
        'comments' => 'messages',
        'messages' => 'messages',
        'plus' => 'plus',
        'check-double' => 'checks',
        'checks' => 'checks',
        'arrow-right-from-bracket' => 'logout',
        'logout' => 'logout',
        'broom' => 'vacuum-cleaner',
        'vacuum-cleaner' => 'vacuum-cleaner',
        'circle-exclamation' => 'alert-circle',
        'alert-circle' => 'alert-circle',
        'screwdriver-wrench' => 'tools',
        'tools' => 'tools',
        'fan' => 'propeller',
        'propeller' => 'propeller',
        'heart' => 'heart',
        'gauge-high' => 'gauge',
        'gauge' => 'gauge',
        'chart-line' => 'chart-line',
        'arrow-right-to-bracket' => 'login',
        'login' => 'login',
        'sparkles' => 'sparkles',
        'toilet' => 'toilet-paper',
        'toilet-paper' => 'toilet-paper',
        'droplet' => 'droplet',
        'water' => 'droplet',
        'bullhorn' => 'speakerphone',
        'speakerphone' => 'speakerphone',
        'list-check' => 'list-check',
        'clipboard-question' => 'clipboard-text',
        'clipboard-text' => 'clipboard-text',
        'clock' => 'clock',
        'pen-to-square' => 'edit',
        'edit' => 'edit',
        'pen' => 'pencil',
        'pen-nib' => 'pencil',
        'pencil' => 'pencil',
        'comment-dots' => 'message-dots',
        'message-dots' => 'message-dots',
        'instagram' => 'brand-instagram',
        'brand-instagram' => 'brand-instagram',
        'border-all' => 'border-all',
        'circle-question' => 'help-circle',
        'help-circle' => 'help-circle',
        'help' => 'help-circle',
        'rectangle-list' => 'list',
        'list' => 'list',
        'house' => 'home',
        'home' => 'home',
        'handshake-angle' => 'heart-handshake',
        'heart-handshake' => 'heart-handshake',
        'inbox' => 'inbox',
        'layer-group' => 'stack-2',
        'stack-2' => 'stack-2',
        'trophy' => 'trophy',
        'message' => 'message',
        'trash-can' => 'trash',
        'trash' => 'trash',
        'folder-open' => 'folder-open',
        'users' => 'users',
        'magnifying-glass' => 'search',
        'search' => 'search',
        'gears' => 'settings',
        'settings' => 'settings',
        'cloud-arrow-up' => 'cloud-upload',
        'cloud-upload' => 'cloud-upload',
        'image' => 'photo',
        'photo' => 'photo',
        'tiktok' => 'brand-tiktok',
        'brand-tiktok' => 'brand-tiktok',
        'user' => 'user',
        'calendar-days' => 'calendar',
        'calendar' => 'calendar',
        'medal' => 'medal',
        'school-flag' => 'school',
        'youtube' => 'brand-youtube',
        'brand-youtube' => 'brand-youtube',
        'x-twitter' => 'brand-x',
        'brand-x' => 'brand-x',
        'xmark' => 'x',
        'x' => 'x',
        'heading' => 'heading',
        'chart-pie' => 'chart-pie',
        'stopwatch' => 'stopwatch',
        'rocket' => 'rocket',
        'megaphone' => 'speakerphone',
        'download' => 'download',
    ];

    $iconName = strtolower((string) $name);
    $iconName = preg_replace('/^fa-/', '', $iconName);
    $iconName = $aliases[$iconName] ?? 'info-circle';

    $fontAwesomeIcons = [
        'send' => 'paper-plane', 'star' => 'star', 'chevron-right' => 'chevron-right',
        'chevron-down' => 'chevron-down', 'circle-check' => 'circle-check', 'check' => 'check',
        'tag' => 'tag', 'arrow-right' => 'arrow-right', 'arrow-left' => 'arrow-left',
        'arrow-up' => 'arrow-up', 'info-circle' => 'circle-info', 'shield-check' => 'shield-halved',
        'map-pin' => 'location-dot', 'bolt' => 'bolt', 'wifi' => 'wifi', 'user-plus' => 'user-plus',
        'school' => 'school', 'bulb' => 'lightbulb', 'bell' => 'bell', 'history' => 'clock-rotate-left',
        'loader-2' => 'spinner', 'lock' => 'lock', 'mail' => 'envelope', 'eye' => 'eye',
        'eye-off' => 'eye-slash', 'book' => 'book-open', 'messages' => 'comments', 'plus' => 'plus',
        'checks' => 'check-double', 'logout' => 'right-from-bracket', 'vacuum-cleaner' => 'broom',
        'alert-circle' => 'circle-exclamation', 'tools' => 'screwdriver-wrench', 'propeller' => 'fan',
        'heart' => 'heart', 'gauge' => 'gauge-high', 'chart-line' => 'chart-line',
        'login' => 'right-to-bracket', 'sparkles' => 'sparkles', 'toilet-paper' => 'toilet',
        'droplet' => 'droplet', 'speakerphone' => 'bullhorn', 'list-check' => 'list-check',
        'clipboard-text' => 'clipboard-list', 'clock' => 'clock', 'edit' => 'pen-to-square',
        'pencil' => 'pen', 'message-dots' => 'comment-dots', 'brand-instagram' => 'instagram',
        'border-all' => 'border-all', 'help-circle' => 'circle-question', 'list' => 'list',
        'home' => 'house', 'heart-handshake' => 'handshake-angle', 'inbox' => 'inbox',
        'stack-2' => 'layer-group', 'trophy' => 'trophy', 'message' => 'comment', 'trash' => 'trash-can',
        'folder-open' => 'folder-open', 'users' => 'users', 'search' => 'magnifying-glass',
        'settings' => 'gears', 'cloud-upload' => 'cloud-arrow-up', 'photo' => 'image',
        'brand-tiktok' => 'tiktok', 'user' => 'user', 'calendar' => 'calendar-days',
        'medal' => 'medal', 'brand-youtube' => 'youtube', 'brand-x' => 'x-twitter', 'x' => 'xmark',
        'heading' => 'heading', 'chart-pie' => 'chart-pie', 'stopwatch' => 'stopwatch',
        'rocket' => 'rocket',
    ];

    $fontAwesomeName = $fontAwesomeIcons[$iconName] ?? 'circle-info';
    $fontAwesomePrefix = str_starts_with($iconName, 'brand-') ? 'fa-brands' : 'fa-solid';
@endphp

<span {{ $attributes->merge(['class' => 'app-icon']) }}>
    @if ($variant === 'outline')
        <svg class="icon-stroke" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            @switch($iconName)
                @case('gauge')
                    <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" />
                    <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" />
                    <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" />
                    <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" />
                    @break
                @case('send')
                    <path d="M21.5 2.5 14 21l-4-8-8-4 19.5-6.5Z" />
                    <path d="m21.5 2.5-11.5 10.5" />
                    @break
                @case('list')
                    <path d="M9 6h11M9 12h11M9 18h11" />
                    <path d="M4 6h.01M4 12h.01M4 18h.01" />
                    @break
                @case('bell')
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                    <path d="M10 21h4" />
                    @break
                @case('user')
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 21a8 8 0 0 1 16 0" />
                    @break
                @case('home')
                    <path d="m3 10 9-7 9 7" />
                    <path d="M5 9v12h14V9M9 21v-7h6v7" />
                    @break
                @case('logout')
                    <path d="M10 17l5-5-5-5M15 12H3" />
                    <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                    @break
                @default
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8v4m0 4h.01" />
            @endswitch
        </svg>
    @else
        <i class="{{ $fontAwesomePrefix }} fa-{{ $fontAwesomeName }}" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif></i>
    @endif
</span>
