<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin - roundplay - create
        </h2>
    </x-slot>

    <div
        x-data="roundplayList({
            roundplays: @js($roundplays->map(fn($r) => [
                'id' => $r->id,
                'title' => $r->title,
                'status' => $r->status,
                'status_label' => __($r->status),
                'users_count' => $r->users_count,
                'show_url' => route('admin.attendance.roundplay.show', $r->id),
                'users_url' => route('admin.attendance.user_roundplay', $r->id),
            ])->values()),
            storeUrl: '{{ route('admin.attendance.roundplay.store') }}'
        })"
        class="p-3"
    >
        <section class="space-y-6">
            <x-primary-button @click.prevent="$dispatch('open-modal', 'create-roundplay')">
                + جديد
            </x-primary-button>

            <x-modal name="create-roundplay" :show="false" focusable>
                <div class="p-6">
                    <div class="mt-6">
                        <x-input-label for="title" class="sr-only" />
                        <x-text-input
                            id="title"
                            x-model="title"
                            class="outline-0 border p-1 h-10 mt-1 block w-3/4"
                            placeholder="العنوان"
                        />
                        <p x-show="error" x-text="error" class="text-sm text-red-600 mt-2"></p>
                    </div>

                    <div class="mt-6 flex gap-1">
                        <x-secondary-button @click="$dispatch('close')">
                            إلغاء
                        </x-secondary-button>

                        <x-primary-button class="ml-3" @click="save($dispatch)" x-bind:disabled="saving">
                            حفظ
                        </x-primary-button>
                    </div>
                </div>
            </x-modal>
        </section>

        <div class="mt-2">
            <template x-for="roundplay in roundplays" :key="roundplay.id">
                <div
                    class="flex justify-between mt-1 p-1 border rounded bg-white"
                    :class="roundplay.status === 'active' ? '' : 'opacity-30'"
                >
                    <div>
                        <span x-text="roundplay.title"></span>

                        <div
                            class="text-gray-300"
                            :class="roundplay.status === 'active' ? 'text-green-300' : ''"
                            x-text="roundplay.status_label"
                        ></div>

                        <a :href="roundplay.show_url">
                            تعديل
                        </a>
                    </div>

                    <div>
                        <a :href="roundplay.users_url" class="text-xs rounded border p-1 hover:bg-gray-50">
                            المشاركين: <span x-text="roundplay.users_count"></span>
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
