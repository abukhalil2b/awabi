<x-admin-layout>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">التصنيفات وبنك الأسئلة</h1>
                <p class="text-xs text-slate-500 mt-1">اختر تصنيفاً لإدارة أسئلته أو أضف تصنيفاً جديداً</p>
            </div>

            <div x-data="{ show: false }">
                <x-primary-button x-cloak x-show="!show" @click="show = true">
                    + تصنيف جديد
                </x-primary-button>
                <form x-cloak x-show="show" action="{{ route('admin.attendance.cate.store') }}" method="POST" class="flex flex-wrap items-center gap-2 bg-white p-3 rounded-2xl border border-slate-200 shadow-sm">
                    @csrf
                    <x-text-input class="w-64" name="title" id="title" placeholder="عنوان التصنيف الجديد" required />
                    <x-primary-button type="submit">حفظ</x-primary-button>
                    <x-secondary-button @click="show = false">إلغاء</x-secondary-button>
                    <x-input-error :messages="$errors->get('title')" class="w-full mt-1" />
                </form>
            </div>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($cates as $cate)
                <a href="{{ route('admin.attendance.question.create', $cate->id) }}"
                   class="group bg-white rounded-2xl border p-5 shadow-sm hover:shadow-md hover:border-indigo-400 transition flex flex-col justify-between min-h-[110px] {{ $cate->status == 'active' ? 'border-slate-200/80' : 'border-rose-200 bg-rose-50/40 opacity-70' }}">
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="text-base font-extrabold text-slate-900 group-hover:text-indigo-700 transition">{{ $cate->title }}</h2>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $cate->status == 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $cate->status == 'active' ? 'مفعّل' : 'معطّل' }}
                        </span>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                        <span>عدد الأسئلة</span>
                        <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-extrabold">{{ $cate->questions->count() }}</span>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Currently Open Questions Alert -->
        @if(count($questions))
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 space-y-3">
                <div class="flex items-center gap-2 text-amber-900 font-extrabold text-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-ping"></span>
                    <span>الأسئلة المفتوحة حالياً ({{ count($questions) }})</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($questions as $question)
                        <div class="bg-white rounded-xl border border-amber-200 p-4 flex items-start justify-between gap-3">
                            <div>
                                <div class="text-sm font-bold text-slate-900">{{ $question->content }}</div>
                                <div class="text-xs text-slate-500 mt-1">{{ $question->cate->title ?? '' }}</div>
                            </div>
                            <a href="{{ route('admin.attendance.question.edit', $question->id) }}" class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shrink-0">
                                تحديث
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-admin-layout>
