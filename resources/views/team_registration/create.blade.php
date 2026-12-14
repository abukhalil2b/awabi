<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>التسجيل في مسابقة المثقف الأول</title>
    @include('layouts._meta_og', [
        'ogTitle' => 'التسجيل في مسابقة المثقف الأول',
        'ogDescription' => 'سجّل فريقك الآن للمشاركة في مسابقة المثقف الأول الحضورية'
    ])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 ramadan-pattern-light text-slate-900 py-8 px-4">
    <div class="max-w-2xl mx-auto space-y-6" x-data="{ showPolicy: false }">
        <!-- Header -->
        <div class="relative overflow-hidden rounded-3xl bg-slate-950 ramadan-pattern-dark border border-amber-400/30 text-white p-6 sm:p-8 text-center shadow-lg">
            <x-ramadan-ornaments :compact="true" />
            <div class="relative z-20">
                <div class="mb-2">
                    <x-ramadan-badge text="رمضان مبارك • الموسم الرمضاني" />
                </div>
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-amber-400/10 border border-amber-400/30 mb-3 p-2">
                    <x-application-logo class="w-12 h-12 object-contain" />
                </div>
                <h1 class="text-2xl sm:text-3xl font-black">مسابقة المثقف الأول</h1>
                <div class="mt-2 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-bold text-amber-200">
                    <span>الفرق المسجّلة حتى الآن:</span>
                    <span class="font-black text-white">{{ number_format($teamsCount) }}</span>
                </div>
                @if (!empty($announcement))
                    <div class="mt-4 text-sm text-slate-200 leading-relaxed whitespace-pre-line bg-white/5 border border-amber-400/20 rounded-2xl p-4 text-right">{{ $announcement }}</div>
                @endif
            </div>
        </div>

        @if (session('closed_error'))
            <div class="rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-bold text-center">
                {{ session('closed_error') }}
            </div>
        @endif

        @if ($confirmedTeam)
            <!-- Confirmation Summary Card -->
            <div class="bg-white rounded-3xl border-2 border-emerald-500 shadow-md p-6 sm:p-8 space-y-5">
                <div class="text-center space-y-2">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 text-3xl font-black">
                        ✓
                    </div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-emerald-800">تم حفظ تسجيل فريقك بنجاح!</h2>
                    <p class="text-xs text-slate-500">رقم التسجيل: <span class="font-extrabold text-slate-800">#{{ $confirmedTeam->id }}</span> — يمكنك أخذ لقطة شاشة لهذه البيانات للاحتفاظ بها</p>
                </div>

                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-3 text-sm">
                    <div class="flex justify-between gap-2 pb-2 border-b border-slate-200">
                        <span class="text-slate-500 font-semibold">رئيس الفريق:</span>
                        <span class="font-extrabold text-slate-900">{{ $confirmedTeam->leader_name }}</span>
                    </div>
                    <div class="flex justify-between gap-2 pb-2 border-b border-slate-200">
                        <span class="text-slate-500 font-semibold">رقم الهاتف:</span>
                        <span class="font-extrabold text-indigo-700" dir="ltr">{{ $confirmedTeam->leader_phone }}</span>
                    </div>
                    <div class="flex justify-between gap-2 pb-2 border-b border-slate-200">
                        <span class="text-slate-500 font-semibold">العمر:</span>
                        <span class="font-extrabold text-slate-900">{{ $confirmedTeam->leader_age }} سنة</span>
                    </div>
                    <div class="flex justify-between gap-2 pb-2 border-b border-slate-200">
                        <span class="text-slate-500 font-semibold">العضو الأول:</span>
                        <span class="font-bold text-slate-800">{{ $confirmedTeam->member_1 }}</span>
                    </div>
                    <div class="flex justify-between gap-2 {{ $confirmedTeam->member_3 ? 'pb-2 border-b border-slate-200' : '' }}">
                        <span class="text-slate-500 font-semibold">العضو الثاني:</span>
                        <span class="font-bold text-slate-800">{{ $confirmedTeam->member_2 }}</span>
                    </div>
                    @if ($confirmedTeam->member_3)
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500 font-semibold">العضو الثالث:</span>
                            <span class="font-bold text-slate-800">{{ $confirmedTeam->member_3 }}</span>
                        </div>
                    @endif
                </div>

                <div class="text-center text-xs text-slate-500">
                    تم توثيق موافقتك على الشروط وسياسة حفظ البيانات بتاريخ {{ $confirmedTeam->agreed_at?->format('Y-m-d H:i') }}.
                </div>

                <div class="pt-2 text-center">
                    @if ($registrationOpen)
                        <a href="{{ route('team.register.create') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm transition">
                            تسجيل فريق آخر
                        </a>
                    @else
                        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-sm transition">
                            العودة للصفحة الرئيسية
                        </a>
                    @endif
                </div>
            </div>
        @elseif (!$registrationOpen)
            <!-- Registration Closed Notice -->
            <div class="bg-white rounded-3xl border border-rose-200 shadow-sm p-8 sm:p-10 text-center space-y-4">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-rose-100 text-rose-600 text-2xl">
                    🔒
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">باب تسجيل الفرق مغلق حالياً</h2>
                <p class="text-sm text-slate-600 max-w-md mx-auto leading-relaxed">
                    تم إغلاق التسجيل في المسابقة الحضورية من قِبل إدارة المسابقة. يمكنك المشاركة في المسابقة اليومية عن بُعد أو متابعة الإعلانات القادمة.
                </p>
                <div class="flex flex-wrap justify-center gap-3 pt-2">
                    <a href="{{ route('remote.register') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold text-sm transition">
                        المشاركة في المسابقة عن بُعد
                    </a>
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm transition">
                        الصفحة الرئيسية
                    </a>
                </div>
            </div>
        @else
            <!-- Registration Form -->
            <form method="POST" action="{{ route('team.register.store') }}" class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                @csrf

                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 pb-2 border-b border-slate-100">بيانات رئيس الفريق</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                        <div class="sm:col-span-2">
                            <x-input-label for="leader_name" :value="'اسم رئيس الفريق *'" class="mb-1.5 font-bold text-slate-700" />
                            <x-text-input id="leader_name" name="leader_name" type="text" :value="old('leader_name')" placeholder="الاسم الثلاثي لرئيس الفريق" required />
                            <x-input-error :messages="$errors->get('leader_name')" class="mt-1.5" />
                        </div>

                        <div>
                            <x-input-label for="leader_phone" :value="'رقم هاتف رئيس الفريق *'" class="mb-1.5 font-bold text-slate-700" />
                            <x-text-input id="leader_phone" name="leader_phone" type="tel" :value="old('leader_phone')" placeholder="مثال: 9XXXXXXX" required />
                            <x-input-error :messages="$errors->get('leader_phone')" class="mt-1.5" />
                        </div>

                        <div>
                            <x-input-label for="leader_age" :value="'العمر *'" class="mb-1.5 font-bold text-slate-700" />
                            <x-text-input id="leader_age" name="leader_age" type="number" min="10" max="99" :value="old('leader_age')" placeholder="العمر بالسنوات" required />
                            <x-input-error :messages="$errors->get('leader_age')" class="mt-1.5" />
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 pb-2 border-b border-slate-100">أسماء أعضاء الفريق</h2>
                    <div class="space-y-4 mt-4">
                        <div>
                            <x-input-label for="member_1" :value="'العضو الأول *'" class="mb-1.5 font-bold text-slate-700" />
                            <x-text-input id="member_1" name="member_1" type="text" :value="old('member_1')" placeholder="اسم العضو الأول" required />
                            <x-input-error :messages="$errors->get('member_1')" class="mt-1.5" />
                        </div>

                        <div>
                            <x-input-label for="member_2" :value="'العضو الثاني *'" class="mb-1.5 font-bold text-slate-700" />
                            <x-text-input id="member_2" name="member_2" type="text" :value="old('member_2')" placeholder="اسم العضو الثاني" required />
                            <x-input-error :messages="$errors->get('member_2')" class="mt-1.5" />
                        </div>

                        <div>
                            <x-input-label for="member_3" :value="'العضو الثالث'" class="mb-1.5 font-bold text-slate-700" />
                            <x-text-input id="member_3" name="member_3" type="text" :value="old('member_3')" placeholder="اسم العضو الثالث" />
                            <x-input-error :messages="$errors->get('member_3')" class="mt-1.5" />
                        </div>
                    </div>
                </div>

                <!-- Privacy Policy & Consent Box -->
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-slate-800">الشروط وسياسة حفظ وجمع البيانات</span>
                        <button type="button" @click="showPolicy = !showPolicy" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 underline">
                            <span x-text="showPolicy ? 'إخفاء التفاصيل' : 'قراءة السياسة كاملة'"></span>
                        </button>
                    </div>

                    <div x-cloak x-show="showPolicy" class="text-xs text-slate-600 leading-relaxed space-y-2 pt-2 border-t border-slate-200">
                        <p><strong>1. البيانات المجموعة:</strong> نجمع فقط اسم رئيس الفريق، رقم هاتفه، عمره، وأسماء أعضاء الفريق.</p>
                        <p><strong>2. الغرض من الجمع:</strong> تُستخدم هذه البيانات حصرياً لتنظيم مسابقة «المثقف الأول» الحضورية، إعداد قرعة المواجهات، والتواصل مع رئيس الفريق بخصوص مواعيد وتعليمات المسابقة.</p>
                        <p><strong>3. السرية والحماية:</strong> تُحفظ البيانات في قاعدة بيانات مؤمّنة واتصال مشفّر (HTTPS)، ولا يُسمح بالوصول إليها إلا لإدارة المسابقة، ولا تُشارك أو تُنشر أو تُباع لأي جهة خارجية.</p>
                        <p><strong>4. مدة الاحتفاظ والحذف:</strong> يُحتفظ بالبيانات طوال فترة إقامة المسابقة، وتُحذف بعد انتهائها أو فور طلب صاحب البيانات.</p>
                        <p><strong>5. حقوق المشارك:</strong> وفق ضوابط حماية البيانات الشخصية، يحق لرئيس الفريق أو أي عضو طلب الاطلاع على بياناته أو تصحيحها أو حذفها نهائياً عبر التواصل مع إدارة المسابقة، كما يقرّ رئيس الفريق بحصوله على موافقة أعضاء فريقه قبل تسجيل أسمائهم.</p>
                    </div>

                    <label class="flex items-start gap-3 cursor-pointer pt-1">
                        <input
                            type="checkbox"
                            name="agreed_terms"
                            value="1"
                            @checked(old('agreed_terms'))
                            required
                            class="mt-0.5 w-5 h-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 shrink-0"
                        >
                        <span class="text-xs sm:text-sm font-semibold text-slate-700 leading-relaxed">
                            أوافق على شروط المسابقة و<button type="button" @click="showPolicy = true" class="text-indigo-600 underline font-bold">سياسة جمع وحفظ البيانات</button>، وأقرّ بموافقة جميع أعضاء الفريق على تسجيل بياناتهم لغرض المشاركة.
                        </span>
                    </label>
                    <x-input-error :messages="$errors->get('agreed_terms')" class="mt-1" />
                </div>

                <x-primary-button type="submit" class="w-full py-3.5 text-base">
                    حفظ وإرسال طلب التسجيل
                </x-primary-button>
            </form>
        @endif

        <p class="text-center text-xs text-slate-400 space-y-1">
            <span class="block text-amber-700/80 font-bold">🌙 رمضان مبارك — تقبّل الله طاعاتكم</span>
            <span class="block">© {{ date('Y') }} مسابقة المثقف الأول — جميع الحقوق محفوظة</span>
        </p>
    </div>
</body>

</html>
