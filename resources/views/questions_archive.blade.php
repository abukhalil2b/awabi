<x-admin-layout>
    <div x-data="{ search: '' }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">أرشيف الأسئلة</h1>
                <p class="text-xs text-slate-500 mt-1">الأسئلة المؤرشفة ({{ $questions->count() }} سؤال) — يمكنك البحث فيها أو استعادتها إلى المسابقة</p>
            </div>

            <div class="w-full sm:w-72">
                <x-text-input x-model="search" type="search" placeholder="ابحث في نص السؤال أو التصنيف..." />
            </div>
        </div>

        @if(session('status'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-semibold">
                {{ session('status') }}
            </div>
        @endif

        @if($questions->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center">
                <div class="text-4xl mb-3">📦</div>
                <div class="text-base font-bold text-slate-800">لا توجد أسئلة في الأرشيف حالياً</div>
                <p class="text-xs text-slate-500 mt-1">عند أرشفة أي سؤال من صفحة التصنيفات سيظهر هنا ويمكنك استعادته لاحقاً.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-4">
                @foreach($questions as $question)
                    @php
                        $searchBlob = mb_strtolower(($question->content ?? '') . ' ' . ($question->cate->title ?? '') . ' ' . ($question->A ?? '') . ' ' . ($question->B ?? '') . ' ' . ($question->C ?? '') . ' ' . ($question->D ?? ''));
                    @endphp
                    <div
                        x-show="search.trim() === '' || @js($searchBlob).includes(search.trim().toLowerCase())"
                        class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-4"
                    >
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div class="space-y-1">
                                @if($question->cate)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        {{ $question->cate->title }}
                                    </span>
                                @endif
                                <h2 class="text-base font-bold text-slate-900 leading-relaxed">{{ $question->content }}</h2>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('admin.attendance.question.edit', $question->id) }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                    تعديل
                                </a>
                                <form action="{{ route('admin.attendance.question.restore', $question->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                        استعادة للمسابقة
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                            @foreach(['A', 'B', 'C', 'D'] as $letter)
                                <div class="flex items-center gap-2.5 px-3 py-2 rounded-xl border {{ $question->ans === $letter ? 'bg-emerald-50 border-emerald-300 text-emerald-900 font-bold' : 'bg-slate-50 border-slate-200 text-slate-700' }}">
                                    <span class="w-6 h-6 rounded-lg text-xs font-black flex items-center justify-center {{ $question->ans === $letter ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $letter }}
                                    </span>
                                    <span>{{ $question->$letter }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-admin-layout>
