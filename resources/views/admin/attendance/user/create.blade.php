<x-admin-layout>
    <div
        x-data="attendanceUsers({
            users: @js($users->map(fn($u) => [
                'id' => $u->id,
                'name' => $u->name,
                'phone' => $u->phone,
                'plain_password' => $u->plain_password,
            ])->values()),
            resetPasswordUrl: '{{ route('admin.attendance.user.reset_password') }}',
            resetNameUrl: '{{ route('admin.attendance.user.reset_name') }}',
            showUrlBase: '{{ url('admin/attendance/user/show') }}'
        })"
        class="space-y-6"
    >
        <!-- Header & Actions -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 print:hidden">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">إدارة المشاركين</h1>
                <p class="text-xs text-slate-500 mt-1">عدد الحسابات: <span class="font-bold" x-text="users.length"></span></p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-text-input x-model="search" type="search" placeholder="بحث بالاسم أو الرقم..." class="w-52" />

                <x-secondary-button @click="window.print()">
                    🖨️ طباعة
                </x-secondary-button>

                <x-secondary-button @click="resetPassword()" x-bind:disabled="loading">
                    تغيير كلمات المرور للجميع
                </x-secondary-button>

                <x-secondary-button @click="resetName()" x-bind:disabled="loading">
                    تفريغ الأسماء لمشاركين جدد
                </x-secondary-button>

                <div x-show="loading" x-cloak>
                    <div class="loader w-7 h-7"></div>
                </div>
            </div>
        </div>

        <!-- Users Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 print:block print:space-y-4">
            <template x-for="user in filteredUsers()" :key="user.id">
                <a :href="showUrlBase + '/' + user.id"
                   class="group bg-white rounded-2xl border border-slate-200/80 hover:border-indigo-400 p-4 shadow-sm hover:shadow transition flex flex-col gap-2 print:flex-row print:items-center print:justify-between print:text-2xl print:border-slate-400 print:rounded-lg print:p-3 print:break-inside-avoid">
                    <div class="font-extrabold text-slate-900 group-hover:text-indigo-700 text-base print:text-2xl">
                        <span x-text="user.name || 'مقعد فارغ'"></span>
                    </div>

                    <div class="flex flex-wrap gap-3 text-xs text-slate-600 print:text-xl">
                        <div class="bg-slate-100 px-2.5 py-1 rounded-lg">
                            المستخدم: <span class="font-extrabold text-slate-900" x-text="user.phone"></span>
                        </div>
                        <div class="bg-indigo-50 text-indigo-800 px-2.5 py-1 rounded-lg">
                            كلمة المرور: <span class="font-extrabold" x-text="user.plain_password"></span>
                        </div>
                    </div>
                </a>
            </template>
        </div>
    </div>

    <script>
        function attendanceUsers(config) {
            return {
                users: config.users,
                search: '',
                loading: false,
                showUrlBase: config.showUrlBase,
                filteredUsers() {
                    const q = this.search.trim().toLowerCase();
                    if (!q) return this.users;
                    return this.users.filter(u =>
                        (u.name || '').toLowerCase().includes(q) ||
                        String(u.phone || '').toLowerCase().includes(q)
                    );
                },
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
