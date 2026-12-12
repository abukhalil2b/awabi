<x-admin-layout>
    <div onclick="window.print()" class="flex justify-center items-center w-20 border rounded hover:cursor-pointer print:hidden">
        طباعة
    </div>

    <div
        x-data="attendanceUsers({
            users: @js($users->map(fn($u) => [
                'id' => $u->id,
                'name' => $u->name,
                'phone' => $u->phone,
                'plain_password' => $u->plain_password,
                'show_url' => route('admin.attendance.user.show', $u->id),
            ])->values()),
            resetPasswordUrl: '{{ route('admin.attendance.user.reset_password') }}',
            resetNameUrl: '{{ route('admin.attendance.user.reset_name') }}',
            showUrlBase: '{{ url('admin/attendance/user/show') }}'
        })"
        class="mt-2"
    >
        <div class="flex gap-3 items-center">
            <x-secondary-button @click="resetPassword()" x-bind:disabled="loading" class="print:hidden">
                تغير كلمة المرور للجميع
            </x-secondary-button>
            <x-secondary-button @click="resetName()" x-bind:disabled="loading" class="print:hidden">
                تفريغ حقل الاسماء لإستقبال مشاركين جدد
            </x-secondary-button>
            <div x-show="loading" x-cloak>
                <div class="loader w-8 h-8"></div>
            </div>
        </div>

        <template x-for="user in users" :key="user.id">
            <a :href="showUrlBase + '/' + user.id" class="mt-1 border rounded bg-white p-1 flex flex-col gap-1 hover:opacity-70 print:flex-row print:items-center print:text-3xl print:mt-5">
                <div>
                    <span x-text="user.name ?? ''"></span>.
                </div>

                <div class="text-xs text-gray-500">
                    المستخدم:
                    <span class="font-bold" x-text="user.phone"></span>
                </div>

                <div class="text-xs text-gray-500">
                    كلمة المرور:
                    <span class="font-bold" x-text="user.plain_password"></span>
                </div>
            </a>
        </template>
    </div>

    <script>
        function attendanceUsers(config) {
            return {
                users: config.users,
                loading: false,
                showUrlBase: config.showUrlBase,
                csrf() {
                    return document.querySelector('meta[name="csrf-token"]').content;
                },
                async resetPassword() {
                    this.loading = true;
                    try {
                        const res = await fetch(config.resetPasswordUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf()
                            }
                        });
                        const data = await res.json();
                        if (res.ok && data.users) {
                            this.users = data.users;
                        }
                    } finally {
                        this.loading = false;
                    }
                },
                async resetName() {
                    this.loading = true;
                    try {
                        const res = await fetch(config.resetNameUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf()
                            }
                        });
                        const data = await res.json();
                        if (res.ok && data.users) {
                            this.users = data.users;
                        }
                    } finally {
                        this.loading = false;
                    }
                }
            };
        }
    </script>
</x-admin-layout>
