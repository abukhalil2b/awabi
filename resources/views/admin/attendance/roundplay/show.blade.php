<x-admin-layout>
    <div
        x-data="roundplayShow({
            title: @js($roundplay->title),
            status: @js($roundplay->status),
            answersCount: {{ $answersCount }},
            usersCount: {{ $usersCount }},
            users: @js($users->map(fn($u) => ['phone' => $u->phone, 'name' => $u->name])->values()),
            updateUrl: '{{ route('admin.attendance.roundplay.update', $roundplay->id) }}',
            activateUrl: '{{ route('admin.attendance.roundplay.activate', $roundplay->id) }}',
            deleteAnswersUrl: '{{ route('admin.attendance.roundplay.delete_answers', $roundplay->id) }}',
            deleteUsersUrl: '{{ route('admin.attendance.roundplay.delete_users', $roundplay->id) }}'
        })"
        class="max-w-4xl mx-auto space-y-6"
    >
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">إعدادات الجولة</h1>
                <p class="text-xs text-slate-500 mt-1">تعديل الاسم، التفعيل، أو تصفير بيانات الجولة</p>
            </div>
            <a href="{{ route('admin.attendance.roundplay.create') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">
                ← العودة للجولات
            </a>
        </div>

        <!-- Settings & Activation Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <x-input-label for="title" :value="'اسم الجولة'" class="mb-1.5 font-bold" />
                    <x-text-input x-model="title" id="title" required autofocus />
                    <p x-show="error" x-text="error" class="text-xs text-rose-600 mt-1.5"></p>
                </div>
                <div class="flex items-end">
                    <x-primary-button type="button" @click="updateTitle()" x-bind:disabled="loading" class="w-full sm:w-auto">
                        حفظ التعديل
                    </x-primary-button>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <button
                    type="button"
                    @click="activate()"
                    class="px-5 py-3 rounded-2xl border font-bold text-sm transition cursor-pointer"
                    :class="status === 'active' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-slate-50 text-slate-800 border-slate-300 hover:bg-emerald-50 hover:border-emerald-400'"
                >
                    <span x-text="status === 'active' ? '✓ هذه الجولة مفعّلة حالياً' : 'تفعيل هذه الجولة وتعطيل البقية'"></span>
                </button>

                <div class="flex items-center gap-2">
                    <div x-show="loading" x-cloak class="loader w-6 h-6"></div>
                    <span x-show="saved" x-cloak class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                        ✓ تم الحفظ
                    </span>
                </div>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-rose-50/70 border border-rose-200 rounded-2xl p-5 flex flex-col items-center text-center gap-3">
                <div class="text-sm font-bold text-rose-900">الإجابات المرسلة في هذه الجولة</div>
                <div class="text-3xl font-black text-rose-700" x-text="answersCount"></div>
                <div x-data="{ show: false }">
                    <x-danger-button type="button" @click="show = true" x-show="!show">حذف الإجابات</x-danger-button>
                    <x-danger-button type="button" x-cloak x-show="show" @click="deleteAnswers().then(() => { show = false })">تأكيد الحذف النهائي</x-danger-button>
                </div>
            </div>

            <div class="bg-rose-50/70 border border-rose-200 rounded-2xl p-5 flex flex-col items-center text-center gap-3">
                <div class="text-sm font-bold text-rose-900">المشاركون المسجلون في هذه الجولة</div>
                <div class="text-3xl font-black text-rose-700" x-text="usersCount"></div>
                <div x-data="{ show: false }">
                    <x-danger-button type="button" @click="show = true" x-show="!show">حذف المشاركين مع النتيجة</x-danger-button>
                    <x-danger-button type="button" x-cloak x-show="show" @click="deleteUsers().then(() => { show = false })">تأكيد الحذف النهائي</x-danger-button>
                </div>
            </div>
        </div>

        <!-- Enrolled Users List -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6">
            <h2 class="text-sm font-extrabold text-slate-900 mb-3">قائمة المشاركين في الجولة (<span x-text="users.length"></span>)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                <template x-for="(user, idx) in users" :key="idx">
                    <div class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">
                        <span class="font-extrabold text-indigo-700" x-text="user.phone"></span> — <span x-text="user.name || 'بدون اسم'"></span>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <script>
        function roundplayShow(config) {
            return {
                title: config.title,
                status: config.status,
                answersCount: config.answersCount,
                usersCount: config.usersCount,
                users: config.users,
                loading: false,
                saved: false,
                error: '',
                csrf() {
                    return document.querySelector('meta[name="csrf-token"]').content;
                },
                flashSaved() {
                    this.saved = true;
                    setTimeout(() => { this.saved = false; }, 1400);
                },
                async updateTitle() {
                    this.loading = true;
                    this.error = '';
                    try {
                        const res = await fetch(config.updateUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf()
                            },
                            body: JSON.stringify({ title: this.title })
                        });
                        const data = await res.json();
                        if (res.status === 422 && data.errors?.title) {
                            this.error = data.errors.title[0];
                            return;
                        }
                        if (res.ok && data.status) {
                            this.flashSaved();
                        }
                    } finally {
                        this.loading = false;
                    }
                },
                async activate() {
                    this.loading = true;
                    try {
                        const res = await fetch(config.activateUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf()
                            }
                        });
                        const data = await res.json();
                        if (res.ok && data.status) {
                            this.status = data.roundplay_status;
                            this.flashSaved();
                        }
                    } finally {
                        this.loading = false;
                    }
                },
                async deleteAnswers() {
                    this.loading = true;
                    try {
                        const res = await fetch(config.deleteAnswersUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf()
                            }
                        });
                        const data = await res.json();
                        if (res.ok && data.status) {
                            this.answersCount = data.answersCount;
                        }
                    } finally {
                        this.loading = false;
                    }
                },
                async deleteUsers() {
                    this.loading = true;
                    try {
                        const res = await fetch(config.deleteUsersUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf()
                            }
                        });
                        const data = await res.json();
                        if (res.ok && data.status) {
                            this.usersCount = data.usersCount;
                            this.users = [];
                        }
                    } finally {
                        this.loading = false;
                    }
                }
            };
        }
    </script>
</x-admin-layout>
