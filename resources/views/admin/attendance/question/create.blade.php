<x-admin-layout>
    <x-slot name="header">
    </x-slot>

    <div
        x-data="questionCategoryPage({
            cateTitle: @js($cate->title),
            cateStatus: @js($cate->status),
            storeQuestionUrl: '{{ route('admin.attendance.question.store', $cate->id) }}',
            updateCateUrl: '{{ route('admin.attendance.cate.update', $cate->id) }}',
            toggleCateUrl: '{{ route('admin.attendance.cate.toggle_status', $cate->id) }}'
        })"
        class="p-3 text-xs"
    >
        <section class="rounded space-y-6 p-1" :class="cateStatus === 'disable' ? 'bg-red-200' : ''">
            <header>
                <h2 class="text-lg font-medium text-gray-900" x-text="cateTitle"></h2>
            </header>

            <div class="flex gap-1">
                <x-secondary-button @click="toggleCateStatus()" x-bind:disabled="loadingCate">
                    <span x-text="cateStatus === 'disable' ? 'تفعيل' : 'تعطيل'"></span>
                </x-secondary-button>

                <x-primary-button @click.prevent="$dispatch('open-modal', 'create-question')">
                    + سؤال جديد
                </x-primary-button>
            </div>

            <x-modal name="create-question" :show="false" focusable>
                <div class="p-6">
                    <div class="mt-6">
                        <x-input-label for="content" />
                        <x-text-input id="content" x-model="form.content" class="outline-0 border p-1 h-10 mt-1 block w-full" placeholder=" محتوى السؤال " />
                        <p x-show="errors.content" x-text="errors.content?.[0]" class="text-sm text-red-600 mt-2"></p>
                    </div>

                    <div class="mt-4">
                        حدد الإجابة الصحيحة بالضغط على رمز الخيار
                        <p x-show="errors.ans" x-text="errors.ans?.[0]" class="text-sm text-red-600 mt-2"></p>
                    </div>

                    @foreach (['A', 'B', 'C', 'D'] as $letter)
                        <div class="mt-6">
                            <x-input-label for="{{ $letter }}" />
                            <div class="flex">
                                <div
                                    @click="form.ans = '{{ $letter }}'"
                                    class="h-10 w-10 bg-gray-300 text-white flex justify-center items-center rounded-r hover:cursor-pointer hover:bg-green-600"
                                    :class="form.ans === '{{ $letter }}' ? '!bg-green-400' : ''"
                                >{{ $letter }}</div>
                                <x-text-input class="rounded-r-none" id="{{ $letter }}" x-model="form.{{ $letter }}" />
                            </div>
                            <p x-show="errors.{{ $letter }}" x-text="errors.{{ $letter }}?.[0]" class="text-sm text-red-600 mt-2"></p>
                        </div>
                    @endforeach

                    <div class="mt-6">
                        <x-input-label for="duration" />
                        <x-text-input id="duration" x-model="form.duration" class="mt-1" type="number" placeholder="duration" />
                        <p x-show="errors.duration" x-text="errors.duration?.[0]" class="text-sm text-red-600 mt-2"></p>
                    </div>

                    <div class="mt-6 flex gap-2">
                        <x-secondary-button @click="$dispatch('close')">
                            إلغاء
                        </x-secondary-button>

                        <x-primary-button class="ml-3" @click="saveQuestion()" x-bind:disabled="savingQuestion">
                            حفظ
                        </x-primary-button>
                    </div>
                </div>
            </x-modal>
        </section>

        <div x-data="{ show: false }">
            <div @click="show = true" x-cloak x-show="!show" class="mt-2 hover:cursor-pointer">تعديل</div>
            <div x-cloak x-show="show" class="mt-3 bg-white p-1 flex gap-1 justify-center items-center">
                <x-text-input x-model="editTitle" />
                <x-primary-button @click="updateCateTitle().then(() => { show = false })" x-bind:disabled="savingTitle" class="w-32">
                    حفظ التعديل
                </x-primary-button>
            </div>
        </div>

        <div class="mt-3 bg-white rounded p-1 w-full">
            الأسئلة
        </div>
        @foreach ($questions as $question)
            <div class="mt-1 flex flex-col border rounded p-1 bg-white {{ $question->status == 'close' ? 'opacity-40' : '' }}">
                {{ $question->content }}
                <div class="{{ 'A' == $question->ans ? 'bg-green-200' : '' }}">
                    {{ $question->A }}
                </div>

                <div class="{{ 'B' == $question->ans ? 'bg-green-200' : '' }}">
                    {{ $question->B }}
                </div>

                <div class="{{ 'C' == $question->ans ? 'bg-green-200' : '' }}">
                    {{ $question->C }}
                </div>

                <div class="{{ 'D' == $question->ans ? 'bg-green-200' : '' }}">
                    {{ $question->D }}
                </div>

                <div class="mt-3 flex gap-1">
                    <a class="bg-white border rounded w-16 flex justify-center items-center" href="{{ route('admin.attendance.question.edit', $question->id) }}">
                        تحديث
                    </a>
                    <div x-data="{ show: false }">
                        <x-danger-button x-cloak x-show="!show" @click="show = true">
                            أرشفة
                        </x-danger-button>
                        <form x-cloak x-show="show" action="{{ route('admin.attendance.question.archive', $question->id) }}" method="post">
                            @csrf
                            <x-danger-button type="submit">
                                تأكيد الأرشقة
                            </x-danger-button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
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
