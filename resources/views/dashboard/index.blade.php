@extends('layouts.app')
@section('title', 'Ringkasan')

@section('content')

{{-- ══ PAGE HEADER — clone Tend "Good morning, Nadia" style ══ --}}
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">
            {{ now()->translatedFormat('l, d F Y') }}
            @if($user->isOwner()) · Semua cabang @else · {{ $user->cabang->nama_cabang ?? '' }} @endif
        </p>
        <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight">
            Halo, {{ explode(' ', $user->nama)[0] }}
        </h1>
    </div>
    @if($user->isOwner())
        <form method="GET" action="{{ route('dashboard') }}">
            <select name="cabang_id" onchange="this.form.submit()"
                    class="h-9 pl-3 pr-8 rounded-full bg-white border border-gray-200 shadow-sm
                           text-[13px] font-medium text-gray-700
                           focus:outline-none focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-all">
                <option value="">Semua cabang</option>
                @foreach($cabangs as $c)
                    <option value="{{ $c->id_cabang }}" {{ (string)$cabangId===(string)$c->id_cabang?'selected':'' }}>
                        {{ $c->nama_cabang }}
                    </option>
                @endforeach
            </select>
        </form>
    @endif
</div>

{{-- ══ 4 STAT CARDS — clone Tend persis: ikon teal kecil kiri atas, angka jumbo, sub kecil ══ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    @php
        $cards = [
            [
                'label'      => 'Total omzet',
                'value'      => 'Rp '.number_format($totalOmset,0,',','.'),
                'sub'        => number_format($totalPesanan).' order',
                'sub2'       => number_format($totalPcs).' pcs',
                'mono'       => true,
                'icon_path'  => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z',
                'icon_color' => '#7c3aed',
                'icon_bg'    => '#ede9fe',
            ],
            [
                'label'      => 'Piutang',
                'value'      => 'Rp '.number_format($sisaPiutang,0,',','.'),
                'sub'        => $jumlahPiutangInvoice.' belum lunas',
                'sub2'       => '',
                'mono'       => true,
                'icon_path'  => 'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                'icon_color' => $sisaPiutang > 0 ? '#d97706' : '#059669',
                'icon_bg'    => $sisaPiutang > 0 ? '#fef3c7' : '#d1fae5',
            ],
            [
                'label'      => 'Deadline kritis',
                'value'      => (string)$tenggatKritis,
                'sub'        => 'pesanan',
                'sub2'       => '≤ 3 hari',
                'mono'       => false,
                'icon_path'  => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
                'icon_color' => $tenggatKritis > 0 ? '#dc2626' : '#6b7280',
                'icon_bg'    => $tenggatKritis > 0 ? '#fee2e2' : '#f3f4f6',
            ],
            [
                'label'      => 'Aktif produksi',
                'value'      => (string)$tahapanProduksi->except('Selesai')->sum(),
                'sub'        => 'order di meja sablon',
                'sub2'       => '',
                'mono'       => false,
                'icon_path'  => 'M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z',
                'icon_color' => '#2563eb',
                'icon_bg'    => '#dbeafe',
            ],
        ];
    @endphp

    @foreach($cards as $i => $c)
        <div class="bg-white rounded-2xl border border-black/[0.06] px-5 py-5 shadow-sm
                    animate-slide-up stagger-{{ $i+1 }}">
            {{-- Header: label + ikon --}}
            <div class="flex items-start justify-between gap-2 mb-4">
                <span class="text-[12px] font-medium text-gray-500 leading-tight">{{ $c['label'] }}</span>
                <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"
                     style="background:{{ $c['icon_bg'] }}">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                         stroke="{{ $c['icon_color'] }}" stroke-width="1.5"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $c['icon_path'] }}"/>
                    </svg>
                </div>
            </div>
            {{-- Angka utama jumbo --}}
            <div class="font-bold text-[22px] text-gray-900 leading-none
                        {{ $c['mono'] ? 'font-mono tabular-nums' : '' }}">
                {{ $c['value'] }}
            </div>
            {{-- Sub label --}}
            <div class="mt-1.5 flex items-center gap-1.5 text-[12px] text-gray-400
                        {{ $c['mono'] ? 'font-mono tabular-nums' : '' }}">
                <span>{{ $c['sub'] }}</span>
                @if($c['sub2'])
                    <span class="text-gray-300">·</span>
                    <span>{{ $c['sub2'] }}</span>
                @endif
            </div>
        </div>
    @endforeach
</div>

{{-- ══ BARIS 2: Tabel antrean + side panel ══ --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

    {{-- ── Tabel antrean meja sablon ── --}}
    <div class="lg:col-span-8 bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up stagger-5">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-[14px] text-gray-900">Antrean meja sablon</h2>
                <p class="text-[12px] text-gray-400 mt-0.5">Urut berdasarkan deadline terdekat</p>
            </div>
            <a href="{{ route('pesanan.index') }}"
               class="text-[12px] font-semibold text-[#7c3aed] hover:text-[#6d28d9] hover:underline">
                Lihat semua →
            </a>
        </div>

        @if($pesananAktif->isEmpty())
            <div class="py-14 text-center text-[13px] text-gray-400">
                Belum ada pesanan aktif.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Nomor</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Pelanggan</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Spesifikasi</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Deadline</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide text-right">Tagihan</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($pesananAktif as $p)
                            @php
                                $near   = $p->deadline && $p->status_pesanan !== 'Selesai' && $p->deadline->lte(now()->addDays(3));
                                $overdue= $p->deadline && $p->sisa_piutang > 0 && $p->deadline->lt(now()->startOfDay());
                                /* Avatar color --*/
                                $avColors = ['#7c3aed','#2563eb','#059669','#d97706','#dc2626','#0891b2','#7c3aed'];
                                $avBg     = $avColors[$p->id_customer % count($avColors)];
                                $words    = explode(' ', $p->customer->nama);
                                $av       = strtoupper(substr($words[0],0,1).(isset($words[1])?substr($words[1],0,1):''));
                            @endphp
                            <tr class="hover:bg-gray-50/60 transition-colors">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('pesanan.show', $p->id_pesanan) }}"
                                       class="font-mono text-[12px] font-bold text-[#7c3aed] hover:text-[#6d28d9] hover:underline tabular-nums">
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
                                            <div class="text-[11px] text-gray-400">{{ $p->cabang->nama_cabang }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-mono font-bold text-[13px] text-gray-900 tabular-nums">{{ $p->jumlah }} pcs</span>
                                    <span class="text-[12px] text-gray-400"> · {{ $p->bahan->nama_bahan }}</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-mono text-[12px] font-semibold tabular-nums
                                        {{ $overdue ? 'text-rose-600' : ($near ? 'text-orange-500' : 'text-gray-600') }}">
                                        {{ $p->deadline->format('d M Y') }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <span class="font-mono text-[13px] font-bold text-gray-900 tabular-nums">
                                        Rp {{ number_format($p->total_harga,0,',','.') }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if($p->status_pembayaran === 'Lunas')
                                        <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full
                                                     bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Lunas
                                        </span>
                                    @elseif($overdue)
                                        <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full
                                                     bg-rose-50 text-rose-700 text-[11px] font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Jatuh tempo
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full
                                                     bg-amber-50 text-amber-700 text-[11px] font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>DP 50%
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ── Side panel kanan ── --}}
    <div class="lg:col-span-4 space-y-4">

        {{-- Pipeline produksi --}}
        @php
            $stageMap = [
                'Menunggu Bahan'  => ['color'=>'#f59e0b','label'=>'Menunggu bahan'],
                'Produksi Sablon' => ['color'=>'#7c3aed','label'=>'Produksi sablon'],
                'Selesai Sablon'  => ['color'=>'#3b82f6','label'=>'Selesai sablon'],
                'Siap Diambil'    => ['color'=>'#10b981','label'=>'Siap diambil'],
                'Selesai'         => ['color'=>'#d1d5db','label'=>'Selesai'],
            ];
            $stTotal = max(1,$tahapanProduksi->sum());
        @endphp
        <div class="bg-white rounded-2xl border border-black/[0.06] px-5 py-5 shadow-sm animate-slide-up stagger-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-[13px] text-gray-900">Alur produksi</h3>
                <span class="font-mono text-[11px] text-gray-400 tabular-nums">{{ $stTotal }} order</span>
            </div>
            {{-- Progress bar segmented --}}
            <div class="h-2 w-full rounded-full bg-gray-100 overflow-hidden flex gap-0.5 mb-4">
                @foreach($tahapanProduksi as $stage => $count)
                    @if($count > 0)
                        <div class="h-full rounded-sm"
                             style="width:{{ ($count/$stTotal)*100 }}%;background:{{ $stageMap[$stage]['color'] }}"
                             title="{{ $stage }}: {{ $count }}"></div>
                    @endif
                @endforeach
            </div>
            <div class="space-y-2.5">
                @foreach($tahapanProduksi as $stage => $count)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-[13px] text-gray-500">
                            <span class="w-2 h-2 rounded-full shrink-0"
                                  style="background:{{ $stageMap[$stage]['color'] }}"></span>
                            {{ $stageMap[$stage]['label'] }}
                        </div>
                        <span class="font-mono text-[13px] font-bold text-gray-900 tabular-nums">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kontribusi cabang / prioritas tenggat --}}
        <div class="bg-white rounded-2xl border border-black/[0.06] px-5 py-5 shadow-sm animate-slide-up stagger-6">
            @if($user->isOwner())
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-[13px] text-gray-900">Kontribusi cabang</h3>
                    <a href="{{ route('laporan.index') }}"
                       class="text-[12px] font-semibold text-[#7c3aed] hover:text-[#6d28d9] hover:underline">
                        Laporan →
                    </a>
                </div>
                @php $maxOmzet = max(1,$bebanCabang->max('pesanan_sum_total_harga') ?? 1); @endphp
                <div class="space-y-4">
                    @forelse($bebanCabang as $cb)
                        @php $omzet=(int)($cb->pesanan_sum_total_harga ?? 0); @endphp
                        <div>
                            <div class="flex justify-between mb-1.5">
                                <span class="text-[13px] font-semibold text-gray-800">{{ $cb->nama_cabang }}</span>
                                <span class="font-mono text-[12px] text-gray-500 tabular-nums">
                                    Rp {{ number_format($omzet,0,',','.') }}
                                </span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-gray-100 overflow-hidden">
                                <div class="h-full rounded-full bg-[#7c3aed]"
                                     style="width:{{ ($omzet/$maxOmzet)*100 }}%"></div>
                            </div>
                            <div class="mt-1 font-mono text-[11px] text-gray-400 tabular-nums">{{ $cb->pesanan_count }} pesanan</div>
                        </div>
                    @empty
                        <p class="text-[13px] text-gray-400">Belum ada data.</p>
                    @endforelse
                </div>
            @else
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-[13px] text-gray-900">Prioritas tenggat</h3>
                    <a href="{{ route('wop.index') }}"
                       class="text-[12px] font-semibold text-[#7c3aed] hover:text-[#6d28d9] hover:underline">
                        WOP →
                    </a>
                </div>
                <div class="space-y-2">
                    @forelse($pesananAktif->where('status_pesanan','!=','Selesai')->take(5) as $u)
                        <a href="{{ route('pesanan.show', $u->id_pesanan) }}"
                           class="block p-3.5 rounded-xl border border-gray-100
                                  hover:border-violet-200 hover:bg-violet-50/50 transition-colors">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="font-mono text-[11px] font-bold text-[#7c3aed] tabular-nums">{{ $u->nomor_pesanan }}</span>
                                <span class="font-mono text-[11px] font-bold text-rose-600 tabular-nums">{{ $u->deadline->format('d M') }}</span>
                            </div>
                            <div class="text-[13px] font-semibold text-gray-900 truncate">{{ $u->customer->nama }}</div>
                            <div class="text-[11px] text-gray-400 mt-0.5">{{ $u->status_pesanan }} · {{ $u->jumlah }} pcs</div>
                        </a>
                    @empty
                        <p class="text-[13px] text-gray-400">Tidak ada antrean aktif.</p>
                    @endforelse
                </div>
            @endif
        </div>

    </div>
</div>

@endsection
