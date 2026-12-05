@extends('layouts.app')

@section('title', 'SPK Sablon — Work Order Produksi')

@section('content')
<div class="space-y-6 animate-fade-in">

    {{-- ═══ Page header ═══ --}}
    <div class="flex flex-wrap items-end justify-between gap-4 animate-slide-up">
        <div>
            <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Work Order Produksi</p>
            <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight">SPK sablon</h1>
        </div>
        <div class="text-[13px] text-gray-400 font-mono tabular-nums">
            {{ $pesananList->total() }} work order
        </div>
    </div>

    {{-- ═══ Catatan keamanan dokumen (tanpa nominal harga) ═══ --}}
    <div class="bg-violet-50/60 border border-violet-100 rounded-2xl px-4 py-3 text-[12.5px] text-violet-700 animate-slide-up stagger-1">
        <span class="font-semibold">Keamanan dokumen WOP:</span>
        Work order hanya memuat spesifikasi teknis produksi — bahan, ukuran, jenis sablon, titik sablon, dan deadline —
        <span class="font-semibold">tanpa nominal harga, HPP, atau margin</span>.
    </div>

    {{-- ═══ Filter card ═══ --}}
    <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm p-4 animate-slide-up stagger-1">
        <form method="GET" action="{{ route('wop.index') }}" class="flex flex-wrap items-center gap-3">
            {{-- Search pill --}}
            <div class="flex-1 min-w-[240px] flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-full px-4 h-10
                        focus-within:border-[#7c3aed] focus-within:ring-2 focus-within:ring-violet-500/15 transition-all">
                <svg class="text-gray-400 shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. pesanan atau pelanggan…"
                    class="bg-transparent text-[13px] text-gray-700 placeholder-gray-400 focus:outline-none w-full">
            </div>

            {{-- Filter status produksi --}}
            <select name="status"
                class="h-10 px-4 pr-8 text-[13px] rounded-full bg-gray-50 border border-gray-200 text-gray-700
                       focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 focus:outline-none cursor-pointer">
                <option value="">Semua status produksi</option>
                @foreach(['Menunggu Bahan', 'Produksi Sablon', 'Selesai Sablon', 'Siap Diambil', 'Selesai'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>

            {{-- Filter cabang --}}
            @if($isOwner)
                <select name="cabang"
                    class="h-10 px-4 pr-8 text-[13px] rounded-full bg-gray-50 border border-gray-200 text-gray-700
                           focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 focus:outline-none cursor-pointer">
                    <option value="">Semua cabang</option>
                    @foreach($cabangs as $c)
                        <option value="{{ $c->id_cabang }}" @selected(request('cabang') == $c->id_cabang)>{{ $c->nama_cabang }}</option>
                    @endforeach
                </select>
            @endif

            <button type="submit"
                class="h-10 px-5 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px] font-semibold shadow-md shadow-violet-500/25">
                Filter
            </button>
            @if(request()->hasAny(['search', 'cabang', 'status']))
                <a href="{{ route('wop.index') }}"
                    class="h-10 px-4 inline-flex items-center rounded-full border border-gray-200 text-gray-700 hover:bg-gray-50 text-[13px] font-medium">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- ═══ Tabel WOP ═══ --}}
    <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm overflow-hidden animate-slide-up stagger-2">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">No. WOP / order</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Pelanggan &amp; cabang</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Spesifikasi</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Deadline</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Status produksi</th>
                        <th class="px-5 py-3.5 text-right text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pesananList as $p)
                        @php
                            $nomorWop = str_replace('ORD-', 'WOP-', $p->nomor_pesanan);
                            $statusWarna = match($p->status_pesanan) {
                                'Menunggu Bahan'  => ['bg-amber-50', 'text-amber-700', 'bg-amber-500'],
                                'Produksi Sablon' => ['bg-violet-50', 'text-violet-700', 'bg-violet-500'],
                                'Selesai Sablon'  => ['bg-blue-50', 'text-blue-700', 'bg-blue-500'],
                                'Siap Diambil'    => ['bg-emerald-50', 'text-emerald-700', 'bg-emerald-500'],
                                'Selesai'         => ['bg-gray-100', 'text-gray-600', 'bg-gray-400'],
                                default           => ['bg-gray-100', 'text-gray-600', 'bg-gray-400'],
                            };
                            $deadlineLewat = $p->deadline->isPast() && $p->status_pesanan !== 'Selesai';
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-4">
                                <div class="font-mono font-bold tabular-nums text-[13px] text-[#7c3aed]">{{ $nomorWop }}</div>
                                <div class="font-mono text-[11px] text-gray-400 tabular-nums mt-0.5">{{ $p->nomor_pesanan }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-gray-900">{{ $p->customer->nama }}</div>
                                <div class="text-[12px] text-gray-400 mt-0.5">{{ $p->cabang->nama_cabang }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-900 text-[12.5px]">{{ $p->jumlah }} pcs &middot; {{ $p->bahan->nama_bahan }} ({{ $p->ukuran->nama_ukuran }})</div>
                                <div class="text-[12px] text-gray-400 mt-0.5">{{ $p->jenisSablon->nama_sablon }} &middot; {{ $p->titik_sablon }} titik sablon</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-mono font-bold tabular-nums text-[12.5px] {{ $deadlineLewat ? 'text-rose-600' : 'text-gray-900' }}">
                                    {{ $p->deadline->format('d M Y') }}
                                </div>
                                @if($deadlineLewat)
                                    <div class="text-[11px] font-semibold text-rose-500 mt-0.5">Terlewat</div>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full {{ $statusWarna[0] }} {{ $statusWarna[1] }} text-[11px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusWarna[2] }}"></span>{{ $p->status_pesanan }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('wop.preview', $p->id_pesanan) }}"
                                        class="inline-flex items-center h-8 px-3.5 rounded-full border border-gray-200 text-gray-700 hover:bg-gray-50 text-[12px] font-semibold">
                                        Lihat WOP
                                    </a>
                                    <a href="{{ route('wop.pdf', $p->id_pesanan) }}"
                                        class="inline-flex items-center gap-1.5 h-8 px-3.5 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[12px] font-semibold shadow-md shadow-violet-500/25">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 3v12m0 0l-4-4m4 4l4-4"/><path d="M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
                                        </svg>
                                        Unduh PDF
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <div class="text-[13px] text-gray-400">Belum ada work order produksi.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pesananList->hasPages())
            <div class="px-5 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $pesananList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
