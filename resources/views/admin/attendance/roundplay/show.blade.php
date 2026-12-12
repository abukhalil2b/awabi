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
    >
        <div class="flex flex-col items-center">
            <div class="flex gap-1">
                <div>
                    <x-text-input x-model="title" id="title" class="w-full" required autofocus />
                    <p x-show="error" x-text="error" class="text-sm text-red-600 mt-2"></p>
                </div>

                <x-secondary-button @click="updateTitle()" class="text-xs" x-bind:disabled="loading">
                    حفظ التعديل
                </x-secondary-button>
            </div>

            <div class="mt-3 w-64">
                <div class="text-center flex gap-2">
                    <div
                        @click="activate()"
                        class="bg-gray-50 hover:cursor-pointer hover:opacity-50 rounded p-1 border w-full"
                        :class="status === 'active' ? 'bg-green-50 border-green-800 text-green-800' : ''"
                    >
                        تفعيل هذه الجولة وتعطيل البقية
                    </div>
                </div>
            </div>

            <div class="w-20 mt-2 flex justify-center" x-show="loading" x-cloak>
                <div class="loader w-4 h-4"></div>
            </div>

            <div x-show="saved" x-cloak class="mt-3 w-64 text-center text-green-500 p-1">
                تم الحفظ
            </div>
        </div>

        <div class="mt-5 w-full p-1 rounded text-red-800 flex flex-col items-center">
            الاجابات التي تم ارسالها في هذه الجولة
            ( <span x-text="answersCount"></span> )

            <div x-data="{ show: false }">
                <x-danger-button @click="show = true" x-show="!show" class="mt-1 w-44">
                    حذف الاجابات
                </x-danger-button>
                <x-danger-button x-cloak x-show="show" @click="deleteAnswers().then(() => { show = false })" class="mt-1 w-44">
                    تأكيد الحذف
                </x-danger-button>
            </div>
        </div>

        <div class="mt-5 w-full p-1 rounded text-red-800 flex flex-col items-center">
            المشاركين في هذه الجولة
            ( <span x-text="usersCount"></span> )

            <div x-data="{ show: false }">
                <x-danger-button @click="show = true" x-show="!show" class="mt-1 w-44">
                    حذف المشاركين مع النتيجة
                </x-danger-button>
                <x-danger-button x-cloak x-show="show" @click="deleteUsers().then(() => { show = false })" class="mt-1 w-44">
                    تأكيد الحذف
                </x-danger-button>
            </div>
        </div>

        <div class="mt-4 flex justify-center">
            <div>
                <template x-for="(user, idx) in users" :key="idx">
                    <div><span x-text="user.phone"></span> - <span x-text="user.name ?? ''"></span></div>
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
                    setTimeout(() => { this.saved = false; }, 1200);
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
