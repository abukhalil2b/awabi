@props([
    'compact' => false,
    'opacity' => 'opacity-90',
])

{{-- فوانيس وهلال شهر رمضان المبارك — زخرفة معلّقة لا تعيق التفاعل وتختفي عند الطباعة --}}
<div aria-hidden="true" class="pointer-events-none select-none print:hidden absolute inset-x-0 top-0 overflow-hidden z-10 {{ $compact ? 'h-28' : 'h-48 sm:h-56' }} {{ $opacity }}">
    <div class="max-w-7xl mx-auto relative h-full">
        {{-- الفانوس الأيمن --}}
        <svg class="ramadan-sway absolute top-0 {{ $compact ? 'right-3 w-8 h-24' : 'right-4 sm:right-10 w-10 sm:w-14 h-36 sm:h-48' }} drop-shadow-[0_0_14px_rgba(251,191,36,0.35)]" viewBox="0 0 64 190" fill="none" xmlns="http://www.w3.org/2000/svg">
            <line x1="32" y1="0" x2="32" y2="54" stroke="#fbbf24" stroke-opacity="0.65" stroke-width="1.6" stroke-dasharray="3 2"/>
            <circle cx="32" cy="57" r="3.5" stroke="#fbbf24" stroke-width="1.8"/>
            {{-- قبة الفانوس --}}
            <path d="M20 74 C20 63, 44 63, 44 74 Z" fill="#f59e0b" fill-opacity="0.3" stroke="#fbbf24" stroke-width="1.8"/>
            <rect x="17" y="74" width="30" height="4.5" rx="2" fill="#fbbf24"/>
            {{-- جسم الفانوس المضيء --}}
            <path d="M19 79 L14 106 L21 134 L43 134 L50 106 L45 79 Z" fill="url(#lanternGlowR)" stroke="#fbbf24" stroke-width="1.8"/>
            <line x1="32" y1="79" x2="32" y2="134" stroke="#fde68a" stroke-opacity="0.6" stroke-width="1.2"/>
            <path d="M23 79 L20 106 L24 134" stroke="#fde68a" stroke-opacity="0.45" stroke-width="1"/>
            <path d="M41 79 L44 106 L40 134" stroke="#fde68a" stroke-opacity="0.45" stroke-width="1"/>
            {{-- شعلة النور الداخلية --}}
            <ellipse cx="32" cy="107" rx="7" ry="11" fill="#fef08a" fill-opacity="0.75"/>
            {{-- قاعدة الفانوس --}}
            <rect x="19" y="134" width="26" height="4.5" rx="2" fill="#fbbf24"/>
            <path d="M24 139 L32 149 L40 139 Z" fill="#f59e0b" stroke="#fbbf24" stroke-width="1.5"/>
            <circle cx="32" cy="154" r="2.5" fill="#fde68a"/>
            <defs>
                <radialGradient id="lanternGlowR" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(32 106) rotate(90) scale(30 20)">
                    <stop stop-color="#fef08a" stop-opacity="0.55"/>
                    <stop offset="1" stop-color="#d97706" stop-opacity="0.2"/>
                </radialGradient>
            </defs>
        </svg>

        {{-- الهلال والنجمة المعلّقان (يسار) --}}
        <svg class="ramadan-sway-slow absolute top-0 {{ $compact ? 'left-3 w-9 h-24' : 'left-4 sm:left-12 w-12 sm:w-16 h-32 sm:h-44' }} drop-shadow-[0_0_14px_rgba(251,191,36,0.35)]" viewBox="0 0 80 175" fill="none" xmlns="http://www.w3.org/2000/svg">
            <line x1="40" y1="0" x2="40" y2="52" stroke="#fbbf24" stroke-opacity="0.6" stroke-width="1.5" stroke-dasharray="3 2"/>
            {{-- الهلال الذهبي --}}
            <path d="M54 96 C37 96, 26 83, 26 68 C26 56, 33 46, 44 42 C26 44, 14 58, 14 75 C14 94, 30 109, 49 109 C57 109, 64 106, 69 101 C64 98, 59 96, 54 96 Z"
                  fill="url(#crescentGold)" stroke="#fde68a" stroke-width="1.4"/>
            {{-- النجمة الثمانية --}}
            <polygon class="ramadan-twinkle" points="53,61 55.5,67.5 62,70 55.5,72.5 53,79 50.5,72.5 44,70 50.5,67.5" fill="#fef08a"/>
            <defs>
                <linearGradient id="crescentGold" x1="14" y1="42" x2="69" y2="109" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#fef08a"/>
                    <stop offset="1" stop-color="#f59e0b"/>
                </linearGradient>
            </defs>
        </svg>

        @unless ($compact)
            {{-- فانوس صغير إضافي على الشاشات الواسعة --}}
            <svg class="ramadan-sway-slow hidden md:block absolute top-0 right-24 lg:right-32 w-8 h-28 opacity-75" viewBox="0 0 48 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                <line x1="24" y1="0" x2="24" y2="36" stroke="#fbbf24" stroke-opacity="0.55" stroke-width="1.4"/>
                <path d="M15 48 C15 40, 33 40, 33 48 Z" fill="#fbbf24" fill-opacity="0.35" stroke="#fbbf24" stroke-width="1.4"/>
                <path d="M14 49 L11 68 L16 86 L32 86 L37 68 L34 49 Z" fill="#fbbf24" fill-opacity="0.22" stroke="#fbbf24" stroke-width="1.5"/>
                <circle cx="24" cy="68" r="4.5" fill="#fef08a" fill-opacity="0.8"/>
                <path d="M18 87 L24 95 L30 87 Z" fill="#f59e0b"/>
            </svg>

            {{-- نجوم رمضانية متلألئة --}}
            <svg class="ramadan-twinkle hidden sm:block absolute top-8 left-32 w-4 h-4 text-amber-300/70" viewBox="0 0 24 24" fill="currentColor">
                <polygon points="12,1 14.8,9.2 23,12 14.8,14.8 12,23 9.2,14.8 1,12 9.2,9.2"/>
            </svg>
            <svg class="ramadan-twinkle hidden lg:block absolute top-14 right-48 w-3.5 h-3.5 text-amber-200/60" style="animation-delay:-1.8s" viewBox="0 0 24 24" fill="currentColor">
                <polygon points="12,1 14.8,9.2 23,12 14.8,14.8 12,23 9.2,14.8 1,12 9.2,9.2"/>
            </svg>
        @endunless
    </div>
</div>
