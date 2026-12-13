@extends('layouts.attendance')

@section('content')
    <div
        x-data="roundplayTable({
            updateUrl: '{{ route('attendance.roundplay.update_mark') }}',
            roundplayId: {{ $roundplay->id }}
        })"
        class="max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6"
    >
        <div class="text-center space-y-2">
            <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-amber-400/15 border border-amber-400/30 text-amber-300 text-xs font-bold">
                لوحة الترتيب والنتائج المباشرة
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-white">{{ $roundplay->title }}</h1>
        </div>

        <div class="overflow-hidden rounded-3xl bg-white/5 backdrop-blur border border-white/15 shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-center">
                    <thead class="bg-white/10 text-amber-300 text-xs sm:text-sm font-bold">
                        <tr>
                            <th class="py-4 px-4 w-20">المركز</th>
                            <th class="py-4 px-4 text-right">الفريق / المشارك</th>
                            <th class="py-4 px-4 w-36">الدرجة</th>
                            <th class="py-4 px-4 w-28">الحالة</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/10">
                        @foreach ($roundplayUsers as $index => $user)
                            <tr class="transition hover:bg-white/5 {{ $index === 0 ? 'bg-amber-400/10' : ($index === 1 ? 'bg-slate-300/5' : ($index === 2 ? 'bg-orange-400/5' : '')) }}">
                                <td class="py-4 px-4 text-2xl sm:text-3xl font-black">
                                    <span x-text="getRank({{ $index }})"></span>
                                </td>

                                <td class="py-4 px-4 text-right text-lg sm:text-2xl font-extrabold text-white">
                                    {{ $user->name ?: $user->phone }}
                                </td>

                                <td class="py-4 px-4">
                                    <input
                                        type="number"
                                        min="0"
                                        value="{{ $user->pivot->mark }}"
                                        class="w-24 text-center text-xl font-black bg-slate-900/90 text-amber-300 border border-white/20 rounded-xl px-2 py-2 focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30"
                                        @input.debounce.600ms="updateMark({{ $user->id }}, $event.target.value)"
                                    >
                                </td>

                                <td class="py-4 px-4 text-xs font-bold">
                                    <span x-cloak x-show="loading[{{ $user->id }}]" class="text-sky-300">جاري الحفظ...</span>
                                    <span x-cloak x-show="success[{{ $user->id }}]" class="text-emerald-400 text-base">✓ تم</span>
                                    <span x-cloak x-show="error[{{ $user->id }}]" class="text-rose-400">خطأ</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function roundplayTable(config) {
            return {
                updateUrl: config.updateUrl,
                roundplayId: config.roundplayId,
                loading: {},
                success: {},
                error: {},
                async updateMark(userId, mark) {
                    this.loading[userId] = true;
                    this.success[userId] = false;
                    this.error[userId] = false;
                    try {
                        let res = await fetch(this.updateUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                roundplay_id: this.roundplayId,
                                user_id: userId,
                                mark: mark
                            })
                        });
                        let data = await res.json();
                        if (!res.ok || !data.status) throw new Error();
                        this.success[userId] = true;
                        setTimeout(() => { this.success[userId] = false; }, 1500);
                    } catch (e) {
                        this.error[userId] = true;
                    } finally {
                        this.loading[userId] = false;
                    }
                },
                getRank(index) {
                    if (index === 0) return '🥇';
                    if (index === 1) return '🥈';
                    if (index === 2) return '🥉';
                    return index + 1;
                }
            };
        }
    </script>
@endsection
