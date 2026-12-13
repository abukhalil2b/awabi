<x-admin-layout>
    <div
        x-data="questionCategoryPage({
            cateTitle: @js($cate->title),
            cateStatus: @js($cate->status),
            storeQuestionUrl: '{{ route('admin.attendance.question.store', $cate->id) }}',
            updateCateUrl: '{{ route('admin.attendance.cate.update', $cate->id) }}',
            toggleCateUrl: '{{ route('admin.attendance.cate.toggle_status', $cate->id) }}'
        })"
        class="space-y-6"
    >
        <!-- Category Header Card -->
        <section class="rounded-3xl border shadow-sm p-6 transition"
                 :class="cateStatus === 'disable' ? 'bg-rose-50 border-rose-200' : 'bg-white border-slate-200/80'">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-2xl font-extrabold text-slate-900" x-text="cateTitle"></h1>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold"
                              :class="cateStatus === 'disable' ? 'bg-rose-200 text-rose-800' : 'bg-emerald-100 text-emerald-800'"
                              x-text="cateStatus === 'disable' ? 'معطّل' : 'مفعّل'"></span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">عدد الأسئلة النشطة في هذا التصنيف: {{ $questions->count() }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.attendance.cate.create') }}" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        ← التصنيفات
                    </a>

                    <x-secondary-button @click="toggleCateStatus()" x-bind:disabled="loadingCate">
                        <span x-text="cateStatus === 'disable' ? 'تفعيل التصنيف' : 'تعطيل التصنيف'"></span>
                    </x-secondary-button>

                    <x-primary-button @click.prevent="$dispatch('open-modal', 'create-question')">
                        + سؤال جديد
                    </x-primary-button>
                </div>
            </div>

            <!-- Inline Title Edit -->
            <div x-data="{ show: false }" class="mt-4 pt-4 border-t border-slate-200/70">
                <button type="button" @click="show = true" x-cloak x-show="!show" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                    ✏️ تعديل اسم التصنيف
                </button>
                <div x-cloak x-show="show" class="flex flex-wrap items-center gap-2 max-w-md">
                    <x-text-input x-model="editTitle" class="flex-1" />
                    <x-primary-button type="button" @click="updateCateTitle().then(() => { show = false })" x-bind:disabled="savingTitle">
                        حفظ التعديل
                    </x-primary-button>
                    <x-secondary-button @click="show = false">إلغاء</x-secondary-button>
                </div>
            </div>

            <!-- Create Question Modal -->
            <x-modal name="create-question" :show="false" focusable>
                <div class="p-6 space-y-5">
                    <div class="border-b border-slate-100 pb-3">
                        <h3 class="text-lg font-extrabold text-slate-900">إضافة سؤال جديد</h3>
                        <p class="text-xs text-slate-500 mt-0.5">أدخل نص السؤال والخيارات واضغط على حرف الإجابة الصحيحة</p>
                    </div>

                    <div>
                        <x-input-label for="content" :value="'نص السؤال'" class="mb-1.5 font-bold" />
                        <x-text-input id="content" x-model="form.content" placeholder="اكتب محتوى السؤال هنا..." />
                        <p x-show="errors.content" x-text="errors.content?.[0]" class="text-xs text-rose-600 mt-1.5"></p>
                    </div>

                    <div class="space-y-3">
                        <div class="text-xs font-bold text-slate-600">
                            حدد الإجابة الصحيحة بالضغط على رمز الخيار:
                            <p x-show="errors.ans" x-text="errors.ans?.[0]" class="text-xs text-rose-600 mt-1"></p>
                        </div>

                        @foreach (['A', 'B', 'C', 'D'] as $letter)
                            <div>
                                <div class="flex items-stretch">
                                    <button
                                        type="button"
                                        @click="form.ans = '{{ $letter }}'"
                                        class="w-11 rounded-r-xl font-black text-sm flex justify-center items-center transition cursor-pointer"
                                        :class="form.ans === '{{ $letter }}' ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600 hover:bg-emerald-400 hover:text-white'"
                                    >{{ $letter }}</button>
                                    <x-text-input class="rounded-r-none" id="{{ $letter }}" x-model="form.{{ $letter }}" placeholder="الخيار {{ $letter }}" />
                                </div>
                                <p x-show="errors.{{ $letter }}" x-text="errors.{{ $letter }}?.[0]" class="text-xs text-rose-600 mt-1"></p>
                            </div>
                        @endforeach
                    </div>

                    <div>
                        <x-input-label for="duration" :value="'مدة السؤال (بالثواني)'" class="mb-1.5 font-bold" />
                        <x-text-input id="duration" x-model="form.duration" type="number" class="w-36" />
                        <p x-show="errors.duration" x-text="errors.duration?.[0]" class="text-xs text-rose-600 mt-1"></p>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                        <x-secondary-button @click="$dispatch('close')">إلغاء</x-secondary-button>
                        <x-primary-button type="button" @click="saveQuestion()" x-bind:disabled="savingQuestion">
                            حفظ السؤال
                        </x-primary-button>
                    </div>
                </div>
            </x-modal>
        </section>

        <!-- Questions List -->
        <div class="space-y-3">
            @forelse ($questions as $index => $question)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-4 {{ $question->status == 'close' ? 'opacity-65' : '' }}">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="shrink-0 w-8 h-8 rounded-xl bg-indigo-50 text-indigo-700 font-extrabold text-xs flex items-center justify-center">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <div class="text-sm sm:text-base font-bold text-slate-900 leading-relaxed">{{ $question->content }}</div>
                                <div class="flex items-center gap-2 mt-1.5">
                                    @if($question->status == 'ready')
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700">جاهز</span>
                                    @elseif($question->status == 'open')
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">مفتوح الآن</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">مغلق</span>
                                    @endif
                                    <span class="text-[11px] text-slate-400">المدة: {{ $question->duration }} ثانية</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition" href="{{ route('admin.attendance.question.edit', $question->id) }}">
                                تحديث
                            </a>
                            <div x-data="{ show: false }">
                                <x-danger-button type="button" x-cloak x-show="!show" @click="show = true" class="!py-2 !px-3 !text-xs">
                                    أرشفة
                                </x-danger-button>
                                <form x-cloak x-show="show" action="{{ route('admin.attendance.question.archive', $question->id) }}" method="post">
                                    @csrf
                                    <x-danger-button type="submit" class="!py-2 !px-3 !text-xs">
                                        تأكيد الأرشفة
                                    </x-danger-button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm">
                        @foreach(['A', 'B', 'C', 'D'] as $letter)
                            <div class="flex items-center gap-2 px-3 py-2 rounded-xl border {{ $letter == $question->ans ? 'bg-emerald-50 border-emerald-300 text-emerald-900 font-bold' : 'bg-slate-50 border-slate-200 text-slate-700' }}">
                                <span class="w-6 h-6 rounded-lg text-xs font-black flex items-center justify-center {{ $letter == $question->ans ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }}">{{ $letter }}</span>
                                <span>{{ $question->$letter }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-3xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                    لا توجد أسئلة في هذا التصنيف بعد — اضغط «+ سؤال جديد» للبدء.
                </div>
            @endforelse
        </div>
    </div>

    <script>
        function questionCategoryPage(config) {
            return {
                cateTitle: config.cateTitle,
                editTitle: config.cateTitle,
                cateStatus: config.cateStatus,
                loadingCate: false,
                savingTitle: false,
                savingQuestion: false,
                errors: {},
                form: {
                    content: '',
                    A: '',
                    B: '',
                    C: '',
                    D: '',
                    ans: '',
                    duration: 30
                },
                csrf() {
                    return document.querySelector('meta[name="csrf-token"]').content;
                },
                async toggleCateStatus() {
                    this.loadingCate = true;
                    try {
                        const res = await fetch(config.toggleCateUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf()
                            }
                        });
                        const data = await res.json();
                        if (res.ok && data.status) {
                            this.cateStatus = data.cate_status;
                        }
                    } finally {
                        this.loadingCate = false;
                    }
                },
                async updateCateTitle() {
                    this.savingTitle = true;
                    try {
                        const res = await fetch(config.updateCateUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf()
                            },
                            body: JSON.stringify({ title: this.editTitle })
                        });
                        const data = await res.json();
                        if (res.ok && data.status) {
                            this.cateTitle = data.title;
                        }
                    } finally {
                        this.savingTitle = false;
                    }
                },
                async saveQuestion() {
                    this.savingQuestion = true;
                    this.errors = {};
                    try {
                        const res = await fetch(config.storeQuestionUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf()
                            },
                            body: JSON.stringify(this.form)
                        });
                        const data = await res.json();
                        if (res.status === 422 && data.errors) {
                            this.errors = data.errors;
                            return;
                        }
                        if (res.ok && data.status) {
                            location.reload();
                        }
                    } finally {
                        this.savingQuestion = false;
                    }
                }
            };
        }
    </script>
</x-admin-layout>
