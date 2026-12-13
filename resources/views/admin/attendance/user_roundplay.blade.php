<x-admin-layout>
    <div
        x-data="userRoundplayToggle({
            toggleUrl: '{{ route('admin.attendance.user_roundplay.toggle', $roundplay->id) }}',
            selectedCount: {{ count($assignedIds) }}
        })"
        class="space-y-6"
    >
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">مشاركو الجولة: {{ $roundplay->title }}</h1>
                <p class="text-xs text-slate-500 mt-1">المشاركون المحددون حالياً: <span class="font-bold text-indigo-700" x-text="selectedCount"></span></p>
            </div>

            <div class="flex items-center gap-2">
                <x-text-input x-model="search" type="search" placeholder="ابحث بالاسم أو الرقم..." class="w-56" />
                <a href="{{ route('admin.attendance.roundplay.create') }}" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 shrink-0">
                    ← الجولات
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach ($users as $user)
                @php
                    $isAssigned = in_array($user->id, $assignedIds);
                    $searchText = mb_strtolower(($user->name ?? '') . ' ' . ($user->phone ?? ''));
                @endphp
                <label
                    x-show="search.trim() === '' || @js($searchText).includes(search.trim().toLowerCase())"
                    class="flex items-center gap-3 p-4 rounded-2xl border bg-white hover:border-indigo-400 cursor-pointer shadow-sm transition"
                >
                    <input
                        class="w-5 h-5 text-indigo-600 rounded-md border-slate-300 focus:ring-indigo-500"
                        type="checkbox"
                        @checked($isAssigned)
                        value="{{ $user->id }}"
                        @change="toggle({{ $user->id }}, $event.target)"
                    />
                    <div class="min-w-0">
                        <div class="font-bold text-slate-900 text-sm truncate">{{ $user->name ?: 'مقعد فارغ' }}</div>
                        <div class="text-xs font-semibold text-indigo-600">{{ $user->phone }}</div>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    <script>
        function userRoundplayToggle(config) {
            return {
                search: '',
                selectedCount: config.selectedCount,
                async toggle(userId, checkbox) {
                    checkbox.disabled = true;
                    try {
                        const res = await fetch(config.toggleUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({ user_id: userId })
                        });
                        const data = await res.json();
                        if (res.ok && data.status) {
                            this.selectedCount += data.attached ? 1 : -1;
                        } else {
                            checkbox.checked = !checkbox.checked;
                        }
                    } catch (e) {
                        checkbox.checked = !checkbox.checked;
                    } finally {
                        checkbox.disabled = false;
                    }
                }
            };
        }
    </script>
</x-admin-layout>
