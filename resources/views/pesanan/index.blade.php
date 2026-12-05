@extends('layouts.app')
@section('title', 'Pesanan')

@section('content')

{{-- Page header --}}
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">
            {{ $user->isOwner() ? 'Semua cabang' : ($user->cabang->nama_cabang ?? 'Cabang') }}
        </p>
        <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight">Pesanan</h1>
    </div>
    <a href="{{ route('pesanan.create') }}"
       class="inline-flex items-center gap-1.5 h-9 px-5 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9]
              text-white text-[13px] font-semibold shadow-md shadow-violet-500/25 transition-all shrink-0">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Buat pesanan
    </a>
</div>

{{-- Filter bar: search + pills ala Tend --}}
<div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm mb-4 animate-slide-up">
    {{-- Search + dropdown --}}
    <div class="px-4 py-3 border-b border-gray-100 flex flex-wrap items-center gap-3">
        <form action="{{ route('pesanan.index') }}" method="GET" id="filter-form"
              class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-full px-4 h-9
                     w-full sm:w-72 focus-within:bg-white focus-within:border-[#7c3aed]
                     focus-within:ring-2 focus-within:ring-violet-500/15 transition-all">
            <svg class="text-gray-400 shrink-0" width="13" height="13" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                 stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            <input type="text" name="q" value="{{ $q }}"
                   placeholder="Cari pesanan atau pelanggan…"
                   class="bg-transparent text-[13px] text-gray-700 placeholder-gray-400 focus:outline-none w-full">
            <input type="hidden" name="status_pembayaran" value="{{ $statusBayar }}">
            @if($user->isOwner())
                <input type="hidden" name="cabang_id" id="hidden-cabang" value="{{ $cabangId }}">
            @endif
        </form>

        @if($user->isOwner())
            <select onchange="document.getElementById('hidden-cabang').value=this.value;document.getElementById('filter-form').submit()"
                    class="h-9 pl-3 pr-7 rounded-full bg-gray-50 border border-gray-200
                           text-[13px] text-gray-700 focus:outline-none focus:border-[#7c3aed] transition-all">
                <option value="">Semua cabang</option>
                @foreach($cabangs as $cb)
                    <option value="{{ $cb->id_cabang }}" {{ (string)$cabangId===(string)$cb->id_cabang?'selected':'' }}>
                        {{ $cb->nama_cabang }}
                    </option>
                @endforeach
            </select>
        @endif
    </div>

    {{-- Filter pills ala Tend --}}
    <div class="px-4 py-2.5 flex flex-wrap items-center gap-1.5">
        @php
            $pills = [
                ['val'=>'',       'label'=>'Semua'],
                ['val'=>'DP 50%', 'label'=>'DP 50%'],
                ['val'=>'Lunas',  'label'=>'Lunas'],
            ];
        @endphp
        @foreach($pills as $p)
            <a href="{{ route('pesanan.index', array_merge(request()->except('status_pembayaran','page'), ['status_pembayaran'=>$p['val']])) }}"
               class="inline-flex items-center gap-1.5 h-7 px-3 rounded-full text-[12px] font-semibold transition-all
                      {{ $statusBayar === $p['val']
                          ? 'bg-[#1e1b2e] text-white shadow-sm'
                          : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $p['label'] }}
                @if($p['val'] === '' && $pesanans->total() > 0)
                    <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] rounded-full
                                 {{ $statusBayar === '' ? 'bg-white/20' : 'bg-gray-300' }}
                                 text-[10px] font-bold tabular-nums px-1">
                        {{ $pesanans->total() }}
                    </span>
                @endif
            </a>
        @endforeach
        <a href="{{ route('pesanan.index', array_merge(request()->except('filter','page'), ['filter'=>$filter==='deadline'?'':'deadline'])) }}"
           class="inline-flex items-center gap-1.5 h-7 px-3 rounded-full text-[12px] font-semibold transition-all
                  {{ $filter==='deadline' ? 'bg-rose-600 text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $filter==='deadline' ? 'bg-white' : 'bg-rose-500' }}"></span>
            Deadline ≤ 3 hari
        </a>
    </div>
</div>

{{-- Tabel --}}
<div class="bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up">
    @if($pesanans->isEmpty())
        <div class="py-16 text-center text-[13px] text-gray-400">
            Tidak ada pesanan yang cocok dengan filter.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Nomor</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Pelanggan</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Spesifikasi</th>
                        @if($user->isOwner())
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Cabang</th>
                        @endif
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Deadline</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide text-right">Total</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($pesanans as $p)
                        @php
                            $near   = $p->deadline && $p->status_pesanan !== 'Selesai' && $p->deadline->lte(now()->addDays(3));
                            $overdue= $p->deadline && $p->sisa_piutang > 0 && $p->deadline->lt(now()->startOfDay());
                            $avColors = ['#7c3aed','#2563eb','#059669','#d97706','#dc2626','#0891b2'];
                            $avBg     = $avColors[$p->id_customer % count($avColors)];
                            $words    = explode(' ', $p->customer->nama);
                            $av       = strtoupper(substr($words[0],0,1).(isset($words[1])?substr($words[1],0,1):''));
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('pesanan.show', $p->id_pesanan) }}"
                                   class="font-mono text-[12px] font-bold text-[#7c3aed] hover:underline tabular-nums">
                                    {{ $p->nomor_pesanan }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full text-white text-[11px] font-bold
                                                flex items-center justify-center shrink-0 select-none"
                                         style="background:{{ $avBg }}">{{ $av }}</div>
                                    <div>
                                        <div class="text-[13px] font-semibold text-gray-900">{{ $p->customer->nama }}</div>
                                        @if($p->customer->kategori === 'Member')
                                            <span class="text-[10px] font-bold text-[#7c3aed]">Member</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="text-[13px]">
                                    <span class="font-mono font-bold text-gray-900 tabular-nums">{{ $p->jumlah }} pcs</span>
                                    <span class="text-gray-400"> · {{ $p->bahan->nama_bahan }}</span>
                                </div>
                                <div class="text-[11px] text-gray-400 mt-0.5">
                                    {{ $p->jenisSablon->nama_sablon }} · {{ $p->titik_sablon }} titik
                                </div>
                            </td>
                            @if($user->isOwner())
                                <td class="px-5 py-3.5 text-[12px] text-gray-500">{{ $p->cabang->nama_cabang }}</td>
                            @endif
                            <td class="px-5 py-3.5">
                                <span class="font-mono text-[12px] font-semibold tabular-nums
                                    {{ $overdue ? 'text-rose-600' : ($near ? 'text-orange-500' : 'text-gray-600') }}">
                                    {{ $p->deadline->format('d M Y') }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="font-mono text-[13px] font-bold text-gray-900 tabular-nums">
                                    Rp {{ number_format($p->total_harga,0,',','.') }}
                                </div>
                                @if($p->sisa_piutang > 0)
                                    <div class="font-mono text-[11px] text-amber-600 tabular-nums">
                                        Sisa Rp {{ number_format($p->sisa_piutang,0,',','.') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                @if($p->status_pembayaran === 'Lunas')
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Lunas
                                    </span>
                                @elseif($overdue)
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-rose-50 text-rose-700 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Jatuh tempo
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>DP 50%
                                    </span>
                                @endif
                                <div class="text-[11px] text-gray-400 mt-0.5">{{ $p->status_pesanan }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('pesanan.show', $p->id_pesanan) }}"
                                       class="h-7 px-3 rounded-xl bg-violet-50 text-[#7c3aed] text-[12px] font-semibold
                                              hover:bg-violet-100 transition-colors inline-flex items-center">
                                        Detail
                                    </a>
                                    <form action="{{ route('pesanan.destroy', $p->id_pesanan) }}" method="POST"
                                          class="inline" onsubmit="return confirm('Hapus {{ $p->nomor_pesanan }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="h-7 px-3 rounded-xl border border-rose-200 text-rose-600
                                                       text-[12px] font-semibold hover:bg-rose-50 transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3.5 border-t border-gray-100 text-[13px]">
            {{ $pesanans->links() }}
        </div>
    @endif
</div>

@endsection
