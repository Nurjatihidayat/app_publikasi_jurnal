@extends('layouts.admin')

@section('title', 'Audit Log Viewer')

@section('dashboard_content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Audit Log Viewer</h1>
        <p class="text-slate-500 mt-1 text-sm">Lihat riwayat aktivitas dan perubahan data di dalam sistem.</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-500 bg-slate-50 uppercase font-semibold border-b border-slate-100">
                <tr>
                    <th scope="col" class="px-6 py-4">Waktu</th>
                    <th scope="col" class="px-6 py-4">Aktor</th>
                    <th scope="col" class="px-6 py-4">Aktivitas</th>
                    <th scope="col" class="px-6 py-4">Modul / Data</th>
                    <th scope="col" class="px-6 py-4 text-center">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($activities as $activity)
                    <tr class="hover:bg-slate-50/50 transition-colors" x-data="{ modalOpen: false }">
                        <td class="px-6 py-4 whitespace-nowrap text-slate-600 font-medium">
                            {{ $activity->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-800">
                            {{ $activity->causer ? $activity->causer->nama : 'System' }}
                        </td>
                        <td class="px-6 py-4">
                            @if($activity->event == 'created')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold text-xs border border-emerald-100">Data Ditambahkan</span>
                            @elseif($activity->event == 'updated')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-semibold text-xs border border-blue-100">Data Diubah</span>
                            @elseif($activity->event == 'deleted')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 font-semibold text-xs border border-rose-100">Data Dihapus</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-semibold text-xs border border-slate-200">{{ ucfirst($activity->event) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ class_basename($activity->subject_type) }} #{{ $activity->subject_id }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if(count($activity->properties) > 0)
                                <button @click="modalOpen = true" class="inline-flex items-center justify-center px-3 py-1.5 bg-slate-100 text-slate-600 text-xs font-semibold rounded-lg hover:bg-slate-200 transition-colors">
                                    Lihat Detail
                                </button>
                                
                                <!-- Detail Modal -->
                                <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                                    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                                        <div x-show="modalOpen" @click="modalOpen = false" class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

                                        <div x-show="modalOpen" class="relative inline-block w-full max-w-2xl p-6 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                                            <div class="flex items-center justify-between mb-5">
                                                <h3 class="text-lg font-bold text-slate-800">Detail Perubahan</h3>
                                                <button @click="modalOpen = false" type="button" class="text-slate-400 hover:text-slate-600 transition-colors">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>

                                            <div class="text-left space-y-4">
                                                @if(isset($activity->properties['old']))
                                                    <div>
                                                        <h4 class="text-sm font-bold text-slate-700 mb-2">Data Lama:</h4>
                                                        <div class="bg-rose-50 border border-rose-100 p-4 rounded-xl overflow-x-auto text-xs text-rose-800 font-mono">
                                                            <pre>@json($activity->properties['old'], JSON_PRETTY_PRINT)</pre>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(isset($activity->properties['attributes']))
                                                    <div>
                                                        <h4 class="text-sm font-bold text-slate-700 mb-2">Data Baru:</h4>
                                                        <div class="bg-emerald-50 border border-emerald-100 p-4 rounded-xl overflow-x-auto text-xs text-emerald-800 font-mono">
                                                            <pre>@json($activity->properties['attributes'], JSON_PRETTY_PRINT)</pre>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <div class="mt-6 flex justify-end">
                                                <button type="button" @click="modalOpen = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm font-semibold rounded-xl hover:bg-slate-200 transition-colors">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <span class="text-slate-400 text-xs italic">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                            <p class="font-medium text-slate-600">Belum ada riwayat aktivitas</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($activities->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $activities->links() }}
    </div>
    @endif
</div>
@endsection
