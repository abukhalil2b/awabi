<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مسابقة المثقف الأول — اختبر ثقافتك وكن الأول</title>
    @include('layouts._meta_og', [
        'ogTitle' => 'مسابقة المثقف الأول',
        'ogDescription' => 'سؤال ثقافي جديد كل يوم، ومسابقة حضورية للفرق — اجمع النقاط وتصدّر ترتيب الشهر',
    ])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes floaty { 0%,100% { transform: translateY(0) rotate(var(--r,0deg)); } 50% { transform: translateY(-14px) rotate(var(--r,0deg)); } }
        @keyframes drift { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(30px,-20px) scale(1.08); } }
        @keyframes pop { 0% { transform: scale(.9); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
        .floaty { animation: floaty 6s ease-in-out infinite; }
        .drift { animation: drift 14s ease-in-out infinite; }
        .pop { animation: pop .35s ease-out both; }
        .grid-bg { background-image: linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px); background-size: 42px 42px; }
    </style>
</head>

<body class="bg-slate-950 text-slate-100 overflow-x-hidden ramadan-pattern-dark">

    {{-- ================= NAV ================= --}}
    <header class="absolute inset-x-0 top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="w-11 h-11 rounded-2xl bg-amber-400/10 border border-amber-400/30 p-1.5 flex items-center justify-center shadow-sm shadow-amber-500/10">
                    <x-application-logo class="w-8 h-8 object-contain" />
                </span>
                <div>
                    <span class="block font-black text-lg leading-tight">المثقف الأول</span>
                    <span class="block text-[11px] font-bold text-amber-300">🌙 رمضان مبارك</span>
                </div>
            </a>
            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-300">
                <a href="#try" class="hover:text-white">جرّب سؤالاً</a>
                <a href="#competitions" class="hover:text-white">المسابقات</a>
                <a href="#how" class="hover:text-white">كيف تعمل؟</a>
                <a href="#rules" class="hover:text-white">احتساب النقاط</a>
            </nav>
            @if ($contestant)
                <a href="{{ route('remote.home') }}" class="px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-sm font-extrabold">لوحتي</a>
            @else
                <a href="{{ route('remote.login') }}" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-sm font-bold">دخول</a>
            @endif
        </div>
    </header>

    {{-- ================= HERO ================= --}}
    <section class="relative overflow-hidden min-h-screen flex items-center pt-24 pb-16 grid-bg">
        <x-ramadan-ornaments />
        <div class="absolute -top-32 -right-32 w-[28rem] h-[28rem] rounded-full bg-indigo-600/30 blur-3xl drift"></div>
        <div class="absolute bottom-0 -left-40 w-[30rem] h-[30rem] rounded-full bg-amber-500/20 blur-3xl drift" style="animation-delay:-7s"></div>

        {{-- حروف الخيارات العائمة --}}
        <div class="pointer-events-none absolute inset-0 hidden lg:block">
            <span class="floaty absolute top-[18%] right-[6%] w-14 h-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-xl font-black text-indigo-300" style="--r:-12deg">A</span>
            <span class="floaty absolute bottom-[6%] right-[3%] w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-lg font-black text-amber-300" style="--r:10deg;animation-delay:-2s">B</span>
            <span class="floaty absolute top-[14%] left-[42%] w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center font-black text-emerald-300" style="--r:8deg;animation-delay:-4s">C</span>
            <span class="floaty absolute bottom-[8%] left-[46%] w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-lg font-black text-rose-300" style="--r:-6deg;animation-delay:-1s">D</span>
        </div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-12 items-center w-full">
            <div class="space-y-7 text-center lg:text-right">
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2">
                    <x-ramadan-badge text="رمضان مبارك • الليالي الثقافية" />
                    @if ($openQuestion)
                        <a href="{{ $contestant ? route('remote.home') : route('remote.register') }}"
                            class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-xs font-bold">
                            <span class="relative flex w-2.5 h-2.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span><span class="relative inline-flex rounded-full w-2.5 h-2.5 bg-emerald-400"></span></span>
                            سؤال اليوم متاح الآن — أجب قبل الإغلاق
                        </a>
                    @else
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/5 border border-white/15 text-slate-200 text-xs font-bold">
                            ✦ سؤال ثقافي جديد كل يوم
                        </span>
                    @endif
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black leading-[1.25]">
                    اختبر ثقافتك…
                    <span class="block bg-gradient-to-l from-amber-300 via-amber-400 to-orange-400 bg-clip-text text-transparent">وكن المثقف الأول</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-xl mx-auto lg:mx-0">
                   المسابقة بنسختين:
                    <strong class="text-white">عن بُعد</strong> بسؤال يومي يجيب عنه الجميع من أي مكان،
                    و<strong class="text-white">حضورية</strong> تتنافس فيها الفرق وجهاً لوجه على المسرح.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                    <a href="{{ $contestant ? route('remote.home') : route('remote.register') }}"
                        class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-black text-base shadow-xl shadow-amber-500/20 transition">
                        {{ $contestant ? 'اذهب إلى سؤال اليوم' : 'ابدأ المسابقة عن بُعد مجاناً' }}
                        <span aria-hidden="true">←</span>
                    </a>
                    @if ($registrationOpen)
                        <a href="{{ route('team.register.create') }}"
                            class="inline-flex items-center justify-center px-7 py-4 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/15 font-bold text-base transition">
                            سجّل فريقك في الحضورية
                        </a>
                    @else
                        <span class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl bg-white/5 border border-white/10 text-slate-400 font-bold text-base cursor-not-allowed">
                            🔒 تسجيل الفرق مغلق حالياً
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-center lg:justify-start gap-6 text-xs text-slate-400 pt-2">
                    <span>✓ تسجيل بالاسم والهاتف</span>
                    <span>✓ من أي ولاية</span>
                    <span>✓ جوائز ختام رمضان</span>
                </div>
            </div>

            {{-- بطاقة سؤال تفاعلية --}}
            <div id="try" class="relative" x-data="sampleQuiz()">
                <div class="absolute -inset-4 rounded-[2.5rem] bg-gradient-to-br from-indigo-500/30 to-amber-400/20 blur-2xl"></div>
                <div class="relative rounded-[2rem] bg-slate-900/90 border border-white/10 shadow-2xl p-6 sm:p-7 backdrop-blur">
                    <div class="flex items-center justify-between mb-5">
                        <span class="text-xs font-bold text-amber-300">جرّب قبل أن تسجّل</span>
                        <span class="text-xs text-slate-400">سؤال <span x-text="idx + 1"></span> من <span x-text="questions.length"></span></span>
                    </div>

                    <template x-if="!finished">
                        <div :key="idx" class="pop">
                            <p class="text-lg sm:text-xl font-extrabold leading-relaxed min-h-[3.5rem]" x-text="q().text"></p>
                            <div class="mt-5 space-y-2.5">
                                <template x-for="(opt, letter) in q().options" :key="letter">
                                    <button type="button" @click="pick(letter)" :disabled="picked !== null"
                                        class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl border text-right transition"
                                        :class="optionClass(letter)">
                                        <span class="w-8 h-8 shrink-0 rounded-xl flex items-center justify-center text-sm font-black"
                                            :class="badgeClass(letter)" x-text="letter"></span>
                                        <span class="font-semibold" x-text="opt"></span>
                                    </button>
                                </template>
                            </div>

                            <div class="mt-5 min-h-[3rem]">
                                <div x-show="picked !== null" x-cloak class="pop flex items-center justify-between gap-3">
                                    <span class="text-sm font-bold" :class="picked === q().ans ? 'text-emerald-300' : 'text-rose-300'"
                                        x-text="picked === q().ans ? '🎉 إجابة صحيحة! +10 نقاط' : 'ليست هذه… الإجابة الصحيحة: ' + q().ans"></span>
                                    <button type="button" @click="next()" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-sm font-bold"
                                        x-text="idx + 1 < questions.length ? 'السؤال التالي' : 'النتيجة'"></button>
                                </div>
                            </div>
                        </div>
                    </template>

                    <template x-if="finished">
                        <div class="pop text-center py-6 space-y-4">
                            <div class="text-5xl" x-text="score === questions.length ? '🏆' : (score > 0 ? '⭐' : '💡')"></div>
                            <p class="text-2xl font-black">مجموع نقاطك: <span class="text-amber-300" x-text="score * 10"></span></p>
                            <p class="text-sm text-slate-400">هذه مجرد تجربة — في المسابقة الحقيقية تُحتسب نقاطك ويُعلن ترتيبك ختام شهر رمضان المبارك.</p>
                            <div class="flex flex-col sm:flex-row gap-2 justify-center pt-2">
                                <a href="{{ $contestant ? route('remote.home') : route('remote.register') }}" class="px-6 py-3 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-black">
                                    {{ $contestant ? 'إلى سؤال اليوم' : 'سجّل وشارك الآن' }}
                                </a>
                                <button type="button" @click="restart()" class="px-6 py-3 rounded-2xl bg-white/10 hover:bg-white/15 font-bold">أعد التجربة</button>
                            </div>
                        </div>
                    </template>

                    <div class="mt-4 h-1.5 rounded-full bg-white/10 overflow-hidden">
                        <div class="h-full bg-gradient-to-l from-amber-300 to-indigo-400 transition-all duration-500"
                            :style="`width: ${((idx + (picked !== null || finished ? 1 : 0)) / questions.length) * 100}%`"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= STATS + RAMADAN COUNTDOWN ================= --}}
    <section class="relative border-y border-white/10 bg-slate-900/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-2 lg:grid-cols-5 gap-6 text-center items-center">
            <div>
                <div class="text-3xl sm:text-4xl font-black text-white">{{ number_format($stats['contestants']) }}</div>
                <div class="text-xs text-slate-400 mt-1">متسابق مسجّل عن بُعد</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-black text-amber-300">{{ number_format($stats['teams']) }}</div>
                <div class="text-xs text-slate-400 mt-1">فريق مسجّل في الحضورية</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-black text-white">{{ number_format($stats['questions']) }}</div>
                <div class="text-xs text-slate-400 mt-1">سؤال طُرح حتى الآن</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-black text-white">{{ $stats['states'] }}</div>
                <div class="text-xs text-slate-400 mt-1">ولاية مشاركة</div>
            </div>
            <div class="col-span-2 lg:col-span-1" x-data="countdown('{{ $countdownTargetIso }}')" x-init="start()">
                <div class="flex justify-center gap-1.5 tabular-nums">
                    @foreach (['d' => 'يوم', 'h' => 'ساعة', 'm' => 'دقيقة', 's' => 'ثانية'] as $unit => $label)
                        <div class="min-w-[2.75rem] rounded-xl bg-white/5 border border-white/10 px-1.5 py-1">
                            <div class="text-lg sm:text-xl font-black text-amber-300" x-text="{{ $unit }}">{{ $unit === 'd' ? $daysLeft : '00' }}</div>
                            <div class="text-[10px] text-slate-400">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="text-xs text-slate-300 font-semibold mt-1.5">{{ $countdownLabel }}</div>
                <div class="mt-2 h-1.5 rounded-full bg-white/10 overflow-hidden max-w-[12rem] mx-auto">
                    <div class="h-full bg-amber-400" style="width: {{ $countdownProgress }}%"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= COMPETITIONS ================= --}}
    <section id="competitions" class="max-w-6xl mx-auto px-4 sm:px-6 py-20">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-3xl sm:text-4xl font-black">مسابقتان… وهدف واحد</h2>
            <p class="text-slate-400 mt-3">اختر طريقتك في المنافسة، أو شارك في الاثنتين.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <article class="group relative overflow-hidden rounded-3xl p-7 sm:p-8 bg-gradient-to-br from-indigo-600 to-indigo-900 border border-indigo-400/30">
                <div class="absolute -left-10 -bottom-10 text-[10rem] leading-none opacity-10 select-none">📱</div>
                <div class="relative space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-xs font-bold">يومية • فردية • من أي مكان</span>
                        <span class="inline-block px-3 py-1 rounded-full bg-slate-950/30 border border-white/15 text-xs font-extrabold">المسجّلون: {{ number_format($stats['contestants']) }} متسابق</span>
                    </div>
                    <h3 class="text-2xl font-black">المسابقة عن بُعد</h3>
                    <ul class="space-y-2 text-sm text-indigo-100">
                        <li>✦ سؤال واحد يُرسل بداية كل يوم في شهر رمضان.</li>
                        <li>✦ إجابة واحدة لكل متسابق، والنتيجة تُعلن نهاية اليوم.</li>
                        <li>✦ يُختار الفائزون في ختام الشهر الكريم.</li>
                    </ul>
                    <div class="flex flex-wrap gap-2 pt-2">
                        @if ($contestant)
                            <a href="{{ route('remote.home') }}" class="px-5 py-3 rounded-2xl bg-white text-indigo-900 font-black text-sm">لوحتي</a>
                        @else
                            <a href="{{ route('remote.register') }}" class="px-5 py-3 rounded-2xl bg-white text-indigo-900 font-black text-sm">تسجيل متسابق جديد</a>
                            <a href="{{ route('remote.login') }}" class="px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 font-bold text-sm">لدي حساب</a>
                        @endif
                    </div>
                </div>
            </article>

            <article class="group relative overflow-hidden rounded-3xl p-7 sm:p-8 bg-gradient-to-br from-amber-500 to-orange-700 border border-amber-300/30">
                <div class="absolute -left-10 -bottom-10 text-[10rem] leading-none opacity-10 select-none">🎤</div>
                <div class="relative space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-block px-3 py-1 rounded-full bg-black/15 text-xs font-bold">جماهيرية • فرق • على المسرح</span>
                        <span class="inline-block px-3 py-1 rounded-full bg-slate-950/30 border border-white/15 text-xs font-extrabold">الفرق المسجّلة: {{ number_format($stats['teams']) }} فريق</span>
                    </div>
                    <h3 class="text-2xl font-black">المسابقة الحضورية</h3>
                    <ul class="space-y-2 text-sm text-amber-50">
                        <li>✦ فرق تتنافس مباشرة أمام الجمهور في جولات.</li>
                        <li>✦ تُعرض الأسئلة على الشاشة ويجيب كل فريق من جهازه.</li>
                        <li>✦ منافسات رمضانية مباشرة نحو التتويج باللقب.</li>
                    </ul>
                    <div class="flex flex-wrap items-center gap-2 pt-2">
                        @if ($registrationOpen)
                            <a href="{{ route('team.register.create') }}" class="px-5 py-3 rounded-2xl bg-slate-950 text-white font-black text-sm">طلب تسجيل فريق</a>
                        @else
                            <span class="px-5 py-3 rounded-2xl bg-slate-950/60 text-white/90 font-black text-sm">🔒 التسجيل مغلق حالياً</span>
                        @endif
                    </div>
                </div>
            </article>
        </div>
    </section>

    {{-- ================= HOW IT WORKS (DAY CYCLE) ================= --}}
    <section id="how" class="bg-slate-900/50 border-y border-white/10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-20">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <x-ramadan-badge text="أجواء رمضانية يومية" class="mb-3" />
                <h2 class="text-3xl sm:text-4xl font-black">يومك الرمضاني في المسابقة عن بُعد</h2>
                <p class="text-slate-400 mt-3">دقيقة واحدة في يومك الرمضاني تكفي لتبقى في صدارة المنافسة.</p>
            </div>

            <ol class="relative grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ([
                    ['🌅', 'بداية اليوم', 'يُرسل سؤال اليوم', 'تفتح الإدارة سؤالاً ثقافياً جديداً لجميع المتسابقين.'],
                    ['🏮', 'طوال اليوم', 'أجب مرة واحدة', 'اختر إجابتك في الوقت الأنسب لك'],
                    ['🌙', 'مساء اليوم', 'تُعلن النتيجة', 'يُغلق السؤال، وتظهر الإجابة الصحيحة '],
                    ['🏆', 'ختام الشهر', 'القرعة', 'يتم أختيار 10 فائزين بشكل عشوائي'],
                ] as $i => [$icon, $time, $title, $desc])
                    <li class="relative rounded-3xl bg-slate-950/60 border border-white/10 p-6 hover:border-amber-400/40 transition">
                        <div class="flex items-center justify-between">
                            <span class="text-3xl">{{ $icon }}</span>
                            <span class="text-5xl font-black text-white/5">{{ $i + 1 }}</span>
                        </div>
                        <div class="text-xs font-bold text-amber-300 mt-3">{{ $time }}</div>
                        <h3 class="text-lg font-extrabold mt-1">{{ $title }}</h3>
                        <p class="text-sm text-slate-400 mt-2 leading-relaxed">{{ $desc }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ================= SCORING RULES ================= --}}
    <section id="rules" class="max-w-6xl mx-auto px-4 sm:px-6 py-20">
        <div class="grid lg:grid-cols-2 gap-10 items-center">
            <div>
                <h2 class="text-3xl sm:text-4xl font-black">كيف يُحسم الترتيب؟</h2>
                <p class="text-slate-400 mt-3 leading-relaxed">قواعد واضحة وعادلة للجميع، تُطبّق تلقائياً عند إغلاق كل سؤال.</p>
            </div>
            <div class="space-y-3">
                @foreach ([
                    ['1', 'مجموع النقاط', 'كل إجابة صحيحة تمنحك نقطة'],
                    ['2', 'عدد الإجابات الصحيحة', 'عدد الإجابات الصحيحة يساوي عدد النقاط التي تحصل عليها'],
                    ['3', 'دخول القرعة', 'احرص على المشاركة من أول سؤال إلى آخر سؤال'],
                ] as [$n, $title, $desc])
                    <div class="flex items-start gap-4 rounded-2xl bg-white/5 border border-white/10 p-5">
                        <span class="w-10 h-10 shrink-0 rounded-xl bg-amber-400 text-slate-950 font-black flex items-center justify-center">{{ $n }}</span>
                        <div>
                            <div class="font-extrabold">{{ $title }}</div>
                            <div class="text-sm text-slate-400 mt-0.5">{{ $desc }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= FINAL CTA ================= --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pb-16">
        <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-l from-amber-400 to-orange-500 text-slate-950 p-8 sm:p-12 text-center">
            <div class="absolute inset-0 grid-bg opacity-40"></div>
            <div class="relative space-y-4">
                <h2 class="text-3xl sm:text-4xl font-black">هل أنت المثقف الأول؟</h2>
                <p class="font-semibold max-w-xl mx-auto">التسجيل يستغرق أقل من دقيقة: الاسم، رقم الهاتف، والولاية.</p>
                <a href="{{ $contestant ? route('remote.home') : route('remote.register') }}"
                    class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-slate-950 hover:bg-slate-800 text-white font-black transition">
                    {{ $contestant ? 'اذهب إلى سؤال اليوم' : 'سجّل الآن' }} <span aria-hidden="true">←</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ================= GALLERY ================= --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pb-20">
        <div class="grid md:grid-cols-2 gap-6">
            <figure class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/60 shadow-xl">
                <img src="{{ asset('images/3302529.jpg') }}" alt="المنافسات على المسرح في مسابقة المثقف الأول" loading="lazy" class="w-full h-64 sm:h-80 object-cover hover:scale-[1.02] transition duration-500">
            </figure>
            <figure class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/60 shadow-xl">
                <img src="{{ asset('images/3309688.jpg') }}" alt="الحضور الجماهيري في مسابقة المثقف الأول" loading="lazy" class="w-full h-64 sm:h-80 object-cover hover:scale-[1.02] transition duration-500">
            </figure>
        </div>
    </section>

    <footer class="border-t border-amber-400/15 py-8 text-center text-xs text-slate-500 space-y-2">
        <div class="text-amber-300/90 font-bold">🌙 رمضان مبارك — تقبّل الله صيامكم وطاعاتكم</div>
        <div class="flex justify-center gap-4">
            <a href="{{ route('remote.login') }}" class="hover:text-slate-300">دخول المسابقة عن بُعد</a>
        </div>
        <div>© {{ date('Y') }} مسابقة المثقف الأول — فريق اتحاد العوابي الرياضي الثقافي</div>
    </footer>

    <script>
        function sampleQuiz() {
            return {
                questions: [
                    { text: 'أين تقع محمية السليل الطبيعية؟', options: { A: 'هيما', B: 'الكامل والوافي', C: 'مرباط', D: 'قريات' }, ans: 'B' },
                    { text: 'أين يوجد كهف أبو هبّان؟', options: { A: 'دماء والطائيين', B: 'قريات', C: 'المضيبي', D: 'صور' }, ans: 'A' },
                    { text: 'خطة التنمية (2006 – 2010) في سلطنة عُمان هي الخطة الخمسية…', options: { A: 'الخامسة', B: 'السادسة', C: 'السابعة', D: 'الثامنة' }, ans: 'C' },
                ],
                idx: 0,
                picked: null,
                score: 0,
                finished: false,
                q() { return this.questions[this.idx]; },
                pick(letter) {
                    if (this.picked !== null) return;
                    this.picked = letter;
                    if (letter === this.q().ans) this.score++;
                },
                next() {
                    if (this.idx + 1 < this.questions.length) { this.idx++; this.picked = null; }
                    else { this.finished = true; }
                },
                restart() { this.idx = 0; this.picked = null; this.score = 0; this.finished = false; },
                optionClass(letter) {
                    if (this.picked === null) return 'bg-white/5 border-white/10 hover:bg-white/10 hover:border-indigo-400/60';
                    if (letter === this.q().ans) return 'bg-emerald-500/15 border-emerald-400 text-emerald-100';
                    if (letter === this.picked) return 'bg-rose-500/15 border-rose-400 text-rose-100';
                    return 'bg-white/5 border-white/5 opacity-50';
                },
                badgeClass(letter) {
                    if (this.picked === null) return 'bg-white/10 text-slate-200';
                    if (letter === this.q().ans) return 'bg-emerald-500 text-white';
                    if (letter === this.picked) return 'bg-rose-500 text-white';
                    return 'bg-white/10 text-slate-400';
                },
            };
        }

        function countdown(endIso) {
            return {
                end: new Date(endIso).getTime(),
                d: '0', h: '00', m: '00', s: '00',
                start() { this.tick(); setInterval(() => this.tick(), 1000); },
                tick() {
                    const diff = Math.max(0, this.end - Date.now());
                    const pad = n => String(n).padStart(2, '0');
                    this.d = String(Math.floor(diff / 86400000));
                    this.h = pad(Math.floor(diff / 3600000) % 24);
                    this.m = pad(Math.floor(diff / 60000) % 60);
                    this.s = pad(Math.floor(diff / 1000) % 60);
                },
            };
        }
    </script>
</body>

</html>
