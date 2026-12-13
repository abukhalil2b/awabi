<x-admin-layout>
    <div
        x-data="roundplayList({
            roundplays: @js($roundplays->map(fn($r) => [
                'id' => $r->id,
                'title' => $r->title,
                'status' => $r->status,
                'status_label' => $r->status === 'active' ? 'مفعّلة الآن' : 'غير مفعّلة',
                'users_count' => $r->users_count,
                'show_url' => route('admin.attendance.roundplay.show', $r->id),
                'users_url' => route('admin.attendance.user_roundplay', $r->id),
            ])->values()),
            storeUrl: '{{ route('admin.attendance.roundplay.store') }}'
        })"
        class="space-y-6"
    >
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">إدارة الجولات</h1>
                <p class="text-xs text-slate-500 mt-1">أنشئ جولة جديدة أو فعّل جولة وحدّد المشاركين فيها</p>
            </div>

            <x-primary-button @click.prevent="$dispatch('open-modal', 'create-roundplay')">
                + جولة جديدة
            </x-primary-button>
        </div>

        <x-modal name="create-roundplay" :show="false" focusable>
            <div class="p-6 space-y-5">
                <h3 class="text-lg font-extrabold text-slate-900">إنشاء جولة جديدة</h3>

                <div>
                    <x-input-label for="title" :value="'اسم الجولة'" class="mb-1.5 font-bold" />
                    <x-text-input id="title" x-model="title" placeholder="مثال: الجولة النهائية" />
                    <p x-show="error" x-text="error" class="text-xs text-rose-600 mt-1.5"></p>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <x-secondary-button @click="$dispatch('close')">إلغاء</x-secondary-button>
                    <x-primary-button type="button" @click="save($dispatch)" x-bind:disabled="saving">حفظ الجولة</x-primary-button>
                </div>
            </div>
        </x-modal>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <template x-for="roundplay in roundplays" :key="roundplay.id">
                <div
                    class="rounded-2xl border p-5 shadow-sm transition flex flex-col justify-between gap-4"
                    :class="roundplay.status === 'active' ? 'bg-emerald-50/70 border-emerald-300 ring-2 ring-emerald-200/60' : 'bg-white border-slate-200/80'"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-slate-900" x-text="roundplay.title"></h2>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold mt-1.5"
                                :class="roundplay.status === 'active' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500'"
                                x-text="roundplay.status_label"
                            ></span>
                        </div>

                        <a :href="roundplay.users_url" class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition shrink-0">
                            المشاركون: <span x-text="roundplay.users_count"></span>
                        </a>
                    </div>

                    <div class="flex items-center gap-2 pt-3 border-t border-slate-200/60">
                        <a :href="roundplay.show_url" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                            إعدادات وتفعيل الجولة
                        </a>
                        <a :href="roundplay.users_url" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                            تحديد المشاركين
                        </a>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <script>
        function roundplayList(config) {
            return {
                roundplays: config.roundplays,
                title: '',
                error: '',
                saving: false,
                csrf() {
                    return document.querySelector('meta[name="csrf-token"]').content;
                },
                async save(dispatch) {
                    this.saving = true;
                    this.error = '';
                    try {
                        const res = await fetch(config.storeUrl, {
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
                            data.roundplay.status_label = data.roundplay.status === 'active' ? 'مفعّلة الآن' : 'غير مفعّلة';
                            this.roundplays.push(data.roundplay);
                            this.title = '';
                            dispatch('close');
                        }
                    } finally {
                        this.saving = false;
                    }
                }
            };
        }
    </script>
</x-admin-layout>
