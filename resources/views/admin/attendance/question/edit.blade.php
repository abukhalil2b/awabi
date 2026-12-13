<x-admin-layout>
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">تعديل السؤال</h1>
                <p class="text-xs text-slate-500 mt-1">قم بتحديث نص السؤال والخيارات والإجابة الصحيحة وحالة السؤال</p>
            </div>
            @if($question->cate)
                <a href="{{ route('admin.attendance.question.create', $question->cate_id) }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">
                    ← العودة للتصنيف
                </a>
            @else
                <a href="{{ route('questions_archive') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">
                    ← أرشيف الأسئلة
                </a>
            @endif
        </div>

        <form
            x-data="{ ans: @js($question->ans), status: @js($question->status) }"
            action="{{ route('admin.attendance.question.update', $question->id) }}"
            method="post"
            class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-6"
        >
            @csrf

            <div>
                <x-input-label for="content" :value="'نص السؤال'" class="mb-2 font-bold text-slate-700" />
                <textarea
                    id="content"
                    name="content"
                    rows="3"
                    class="block w-full px-4 py-3 text-sm text-slate-800 bg-white border border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"
                >{{ old('content', $question->content) }}</textarea>
                <x-input-error :messages="$errors->get('content')" class="mt-2" />
            </div>

            <div class="space-y-3">
                <div class="text-xs font-bold text-slate-600">الخيارات — اضغط على الحرف لتحديد الإجابة الصحيحة:</div>
                @foreach(['A', 'B', 'C', 'D'] as $letter)
                    <div>
                        <div class="flex items-stretch">
                            <button
                                type="button"
                                @click="ans = '{{ $letter }}'"
                                class="w-12 rounded-r-xl font-black text-sm flex items-center justify-center transition cursor-pointer"
                                :class="ans === '{{ $letter }}' ? 'bg-emerald-500 text-white shadow-sm' : 'bg-slate-200 text-slate-600 hover:bg-emerald-400 hover:text-white'"
                            >{{ $letter }}</button>
                            <x-text-input class="rounded-r-none" id="{{ $letter }}" name="{{ $letter }}" value="{{ old($letter, $question->$letter) }}" />
                        </div>
                        <x-input-error :messages="$errors->get($letter)" class="mt-1.5" />
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-4">
                <div>
                    <x-input-label for="cate_id" :value="'التصنيف'" class="mb-1.5 font-bold text-slate-700" />
                    <select id="cate_id" name="cate_id"
                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                        <option value="">— اختر التصنيف —</option>
                        @foreach($cates as $cate)
                            <option value="{{ $cate->id }}" @selected(old('cate_id', $question->cate_id) == $cate->id)>{{ $cate->title }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('cate_id')" class="mt-1.5" />
                </div>

                <div class="space-y-2">
                    <div class="text-xs font-bold text-indigo-700">حالة السؤال في المسابقة:</div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <button type="button" @click="status = 'ready'" class="p-3.5 rounded-2xl border text-center text-xs font-bold transition cursor-pointer"
                                :class="status === 'ready' ? 'active' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                            جاهز للمتسابقين
                        </button>
                        <button type="button" @click="status = 'open'" class="p-3.5 rounded-2xl border text-center text-xs font-bold transition cursor-pointer"
                                :class="status === 'open' ? 'border-amber-500 bg-amber-50 text-amber-900 ring-2 ring-amber-200' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                            مفتوح حالياً للإجابة
                        </button>
                        <button type="button" @click="status = 'close'" class="p-3.5 rounded-2xl border text-center text-xs font-bold transition cursor-pointer"
                                :class="status === 'close' ? 'border-slate-500 bg-slate-100 text-slate-900 ring-2 ring-slate-200' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                            تم عرضه ومغلق
                        </button>
                        <button type="button" @click="status = 'archive'" class="p-3.5 rounded-2xl border text-center text-xs font-bold transition cursor-pointer"
                                :class="status === 'archive' ? 'border-purple-500 bg-purple-50 text-purple-900 ring-2 ring-purple-200' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                            في الأرشيف
                        </button>
                    </div>
                </div>
            </div>

            <input name="status" type="hidden" x-model="status">
            <input name="ans" type="hidden" x-model="ans">

            <div class="flex justify-end pt-2">
                <x-primary-button type="submit" class="px-8">
                    حفظ التحديثات
                </x-primary-button>
            </div>
        </form>
    </div>
</x-admin-layout>
