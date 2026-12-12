<x-admin-layout>
    <div
        x-data="userRoundplayToggle({
            toggleUrl: '{{ route('admin.attendance.user_roundplay.toggle', $roundplay->id) }}'
        })"
        class="p-3"
    >
        @foreach ($users as $user)
            <label class="block w-72 border rounded p-1 mt-4 bg-white hover:cursor-pointer">
                <input
                    class="text-red-900 rounded-full focus:ring-0"
                    type="checkbox"
                    @checked(in_array($user->id, $assignedIds))
                    value="{{ $user->id }}"
                    @change="toggle({{ $user->id }}, $event.target)"
                />
                <span class="text-xs text-red-800">{{ $user->phone }}</span>
                {{ $user->name }}
            </label>
        @endforeach
    </div>

    <script>
        function userRoundplayToggle(config) {
            return {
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
                        if (!res.ok) {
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
