@php $editing = $question->exists; @endphp
<x-admin-layout>
    <div class="space-y-6 max-w-3xl">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-2xl font-extrabold text-slate-900">{{ $editing ? 'تعديل سؤال #' . $question->id : 'سؤال جديد — المسابقة عن بُعد' }}</h1>
            <a href="{{ route('admin.remote.questions.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">← الأسئلة</a>
        </div>

        @include('admin.remote._nav')

        <form method="POST" action="{{ $editing ? route('admin.remote.questions.update', $question) : route('admin.remote.questions.store') }}"
            class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5"
            x-data="{ ans: '{{ old('ans', $question->ans) }}' }">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div>
                <x-input-label for="content" :value="'نص السؤال'" class="mb-1.5 font-bold" />
                <textarea id="content" name="content" rows="3" required
                    class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">{{ old('content', $question->content) }}</textarea>
                <x-input-error :messages="$errors->get('content')" class="mt-1.5" />
            </div>

            <div class="space-y-3">
                <div class="text-xs font-bold text-slate-600">الخيارات — اضغط على حرف الخيار لتحديده كإجابة صحيحة (C و D اختياريان)</div>
                @foreach (['A', 'B', 'C', 'D'] as $letter)
                    <div>
                        <div class="flex items-stretch gap-2">
                            <button type="button" @click="ans = '{{ $letter }}'"
                                class="w-11 shrink-0 rounded-xl text-sm font-black border transition"
                                :class="ans === '{{ $letter }}' ? 'bg-emerald-600 border-emerald-600 text-white' : 'bg-slate-50 border-slate-300 text-slate-600 hover:border-emerald-400'">{{ $letter }}</button>
                            <x-text-input name="{{ $letter }}" :value="old($letter, $question->{$letter})" placeholder="الخيار {{ $letter }}" :required="in_array($letter, ['A', 'B'])" />
                        </div>
                        <x-input-error :messages="$errors->get($letter)" class="mt-1" />
                    </div>
                @endforeach
                <input type="hidden" name="ans" x-model="ans">
                <x-input-error :messages="$errors->get('ans')" class="mt-1" />
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <x-input-label for="points" :value="'نقاط السؤال'" class="mb-1.5 font-bold" />
                    <x-text-input id="points" name="points" type="number" min="1" max="1000" :value="old('points', $question->points ?? 10)" required />
                    <x-input-error :messages="$errors->get('points')" class="mt-1.5" />
                </div>
                <div class="sm:col-span-2">
                    <x-input-label for="explanation" :value="'معلومة إثرائية (اختياري — تظهر للمتسابقين بعد الإغلاق)'" class="mb-1.5 font-bold" />
                    <textarea id="explanation" name="explanation" rows="2"
                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">{{ old('explanation', $question->explanation) }}</textarea>
                    <x-input-error :messages="$errors->get('explanation')" class="mt-1.5" />
                </div>
            </div>

            <div class="flex flex-wrap gap-2 pt-2 border-t border-slate-100">
                <x-primary-button>{{ $editing ? 'حفظ التعديلات' : 'حفظ كمسودة' }}</x-primary-button>
                @unless ($editing)
                    <button type="submit" name="publish_now" value="1"
                        onclick="return confirm('حفظ السؤال وإرساله للمتسابقين فوراً؟')"
                        class="inline-flex items-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                        حفظ وإرسال للمتسابقين الآن
                    </button>
                @endunless
            </div>
        </form>
    </div>
</x-admin-layout>
