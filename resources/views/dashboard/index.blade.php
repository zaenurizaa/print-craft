@extends('layouts.app')
@section('title', 'Ringkasan')

@section('content')

{{-- Breadcrumb + heading — Tend style --}}
<div class="mb-6">
    <p class="text-[12px] mb-1" style="color:var(--color-text-secondary)">
        {{ now()->translatedFormat('l, d F Y') }}
        @if($user->isOwner())
            @if($cabangId)
                · {{ $cabangs->firstWhere('id_cabang', $cabangId)?->nama_cabang }}
            @else
                · Semua cabang
            @endif
        @else
            · {{ $user->cabang->nama_cabang ?? '' }}
        @endif
    </p>
    <div class="flex items-end justify-between gap-4">
        <h1 class="font-display font-bold text-[28px] leading-tight" style="color:var(--color-text-primary)">
            Ringkasan operasional
        </h1>
        @if($user->isOwner())
            <form method="GET" action="{{ route('dashboard') }}" class="shrink-0">
                <select name="cabang_id" onchange="this.form.submit()"
                        class="h-8 pl-3 pr-7 rounded-lg border text-[13px] font-medium focus:outline-none transition-colors"
                        style="background:var(--color-surface-base); border-color:var(--color-border); color:var(--color-text-primary)">
                    <option value="">Semua cabang</option>
                    @foreach($cabangs as $c)
                        <option value="{{ $c->id_cabang }}" {{ (string)$cabangId===(string)$c->id_cabang?'selected':'' }}>{{ $c->nama_cabang }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>
</div>

{{-- 4 stat cards — Tend layout: icon top-left, big number, sub label --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    @php
        $cards = [
            ['label'=>'Total omzet',     'value'=>'Rp '.number_format($totalOmset,0,',','.'),       'sub'=>number_format($totalPesanan).' order · '.number_format($totalPcs).' pcs', 'mono'=>true,  'icon'=>'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z'],
            ['label'=>'Piutang',          'value'=>'Rp '.number_format($sisaPiutang,0,',','.'),       'sub'=>$jumlahPiutangInvoice.' belum lunas',                                        'mono'=>true,  'icon'=>'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label'=>'Deadline kritis',  'value'=>(string)$tenggatKritis,                             'sub'=>'pesanan dalam 3 hari',                                                    'mono'=>false, 'icon'=>'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label'=>'Aktif produksi',   'value'=>(string)$tahapanProduksi->except('Selesai')->sum(),'sub'=>'order di meja sablon',                                                    'mono'=>false, 'icon'=>'M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z'],
        ];
    @endphp
    @foreach($cards as $i => $c)
        <div data-motion="card"
             class="rounded-xl border px-5 py-4 stagger-{{ $i+1 }}"
             style="background:var(--color-surface-base); border-color:var(--color-border); opacity:0">
            <div class="flex items-center gap-2 mb-3">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-muted); flex-shrink:0">
                    <path d="{{ $c['icon'] }}"/>
                </svg>
                <span class="text-[12px]" style="color:var(--color-text-secondary)">{{ $c['label'] }}</span>
            </div>
            <div class="stat-value {{ $c['mono'] ? 'font-mono tabular-nums' : '' }}" style="font-size:24px">{{ $c['value'] }}</div>
            <div class="mt-1 text-[12px] {{ $c['mono'] ? 'font-mono tabular-nums' : '' }}" style="color:var(--color-text-muted)">{{ $c['sub'] }}</div>
        </div>
    @endforeach
</div>

{{-- Main grid: table + side panel --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

    {{-- Antrean pesanan --}}
    <div class="lg:col-span-8 rounded-xl border overflow-hidden"
         style="background:var(--color-surface-base); border-color:var(--color-border)">
        <div class="flex items-center justify-between px-5 py-4 border-b" style="border-color:var(--color-border)">
            <div>
                <h2 class="font-semibold text-[14px]" style="color:var(--color-text-primary)">Antrean pesanan</h2>
                <p class="text-[12px] mt-0.5" style="color:var(--color-text-muted)">Urut berdasarkan deadline terdekat</p>
            </div>
            <a href="{{ route('pesanan.index') }}" class="text-[12px] font-semibold" style="color:var(--color-brand)">Lihat semua →</a>
        </div>
        @if($pesananAktif->isEmpty())
            <div class="py-14 text-center text-[13px]" style="color:var(--color-text-muted)">Belum ada pesanan aktif.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b" style="background:var(--color-surface-subtle); border-color:var(--color-border)">
                            <th class="px-5 py-3 text-[12px] font-medium" style="color:var(--color-text-secondary)">Nomor</th>
                            <th class="px-5 py-3 text-[12px] font-medium" style="color:var(--color-text-secondary)">Pelanggan</th>
                            <th class="px-5 py-3 text-[12px] font-medium" style="color:var(--color-text-secondary)">Spesifikasi</th>
                            <th class="px-5 py-3 text-[12px] font-medium" style="color:var(--color-text-secondary)">Deadline</th>
                            <th class="px-5 py-3 text-[12px] font-medium text-right" style="color:var(--color-text-secondary)">Tagihan</th>
                            <th class="px-5 py-3 text-[12px] font-medium" style="color:var(--color-text-secondary)">Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesananAktif as $p)
                            @php
                                $near    = $p->deadline && $p->status_pesanan !== 'Selesai' && $p->deadline->lte(now()->addDays(3));
                                $overdue = $p->deadline && $p->sisa_piutang > 0 && $p->deadline->lt(now()->startOfDay());
                                $avCol   = ['#7c3aed','#2563eb','#059669','#d97706','#dc2626'][$p->id_customer % 5];
                                $words   = explode(' ', $p->customer->nama);
                                $av      = strtoupper(substr($words[0],0,1).(isset($words[1])?substr($words[1],0,1):''));
                            @endphp
                            <tr data-motion="row" class="border-b" style="border-color:var(--color-border); opacity:0">
                                <td class="px-5 py-3">
                                    <a href="{{ route('pesanan.show', $p->id_pesanan) }}"
                                       class="font-mono text-[12px] font-semibold tabular-nums" style="color:var(--color-brand)">
                                        {{ $p->nomor_pesanan }}
                                    </a>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full text-white text-[11px] font-semibold flex items-center justify-center shrink-0 select-none" style="background:{{ $avCol }}">{{ $av }}</div>
                                        <div>
                                            <div class="text-[13px] font-medium" style="color:var(--color-text-primary)">{{ $p->customer->nama }}</div>
                                            <div class="text-[11px]" style="color:var(--color-text-muted)">{{ $p->cabang->nama_cabang }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="font-mono text-[13px] font-semibold tabular-nums" style="color:var(--color-text-primary)">{{ $p->jumlah }} pcs</span>
                                    <span class="text-[12px]" style="color:var(--color-text-muted)"> · {{ $p->bahan->nama_bahan }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="font-mono text-[12px] font-semibold tabular-nums" style="color:{{ $overdue ? '#dc2626' : ($near ? '#d97706' : 'var(--color-text-secondary)') }}">
                                        {{ $p->deadline->format('d M') }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <span class="font-mono text-[13px] font-semibold tabular-nums" style="color:var(--color-text-primary)">Rp {{ number_format($p->total_harga,0,',','.') }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    @if($p->status_pembayaran === 'Lunas')
                                        <span class="badge badge-success">Lunas</span>
                                    @elseif($overdue)
                                        <span class="badge badge-danger">Jatuh tempo</span>
                                    @else
                                        <span class="badge badge-warning">DP 50%</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Side panel --}}
    <div class="lg:col-span-4 space-y-4">

        {{-- Pipeline produksi --}}
        @php
            $stageMap = [
                'Menunggu Bahan'  => ['color'=>'#d97706','label'=>'Menunggu bahan'],
                'Produksi Sablon' => ['color'=>'var(--color-brand)','label'=>'Produksi sablon'],
                'Selesai Sablon'  => ['color'=>'#2563eb','label'=>'Selesai sablon'],
                'Siap Diambil'    => ['color'=>'#059669','label'=>'Siap diambil'],
                'Selesai'         => ['color'=>'#d1d5db','label'=>'Selesai'],
            ];
            $stTotal = max(1, $tahapanProduksi->sum());
        @endphp
        <div class="rounded-xl border px-5 py-4" style="background:var(--color-surface-base); border-color:var(--color-border)">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-[13px]" style="color:var(--color-text-primary)">Alur produksi</h3>
                <span class="font-mono text-[11px] tabular-nums" style="color:var(--color-text-muted)">{{ $stTotal }} order</span>
            </div>
            {{-- Segmented progress bar --}}
            <div class="h-1.5 w-full rounded-full overflow-hidden flex gap-px mb-4" style="background:var(--color-surface-muted)">
                @foreach($tahapanProduksi as $stage => $count)
                    @if($count > 0)
                        <div data-motion="bar" class="h-full rounded-sm" style="width:{{ ($count/$stTotal)*100 }}%;background:{{ $stageMap[$stage]['color'] }};transform-origin:left;transform:scaleX(0)"></div>
                    @endif
                @endforeach
            </div>
            <div class="space-y-2">
                @foreach($tahapanProduksi as $stage => $count)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-[13px]" style="color:var(--color-text-secondary)">
                            <span class="w-2 h-2 rounded-full shrink-0" style="background:{{ $stageMap[$stage]['color'] }}"></span>
                            {{ $stageMap[$stage]['label'] }}
                        </div>
                        <span class="font-mono text-[13px] font-semibold tabular-nums" style="color:var(--color-text-primary)">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kontribusi cabang (Owner) / Prioritas tenggat (Admin) --}}
        <div class="rounded-xl border px-5 py-4" style="background:var(--color-surface-base); border-color:var(--color-border)">
            @if($user->isOwner())
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-[13px]" style="color:var(--color-text-primary)">Kontribusi cabang</h3>
                    <a href="{{ route('laporan.index') }}" class="text-[12px] font-semibold" style="color:var(--color-brand)">Laporan →</a>
                </div>
                @php $maxOmzet = max(1, $bebanCabang->max('pesanan_sum_total_harga') ?? 1); @endphp
                <div class="space-y-4">
                    @forelse($bebanCabang as $cb)
                        @php $omzet = (int)($cb->pesanan_sum_total_harga ?? 0); @endphp
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-[13px] font-medium" style="color:var(--color-text-primary)">{{ $cb->nama_cabang }}</span>
                                <span class="font-mono text-[12px] tabular-nums" style="color:var(--color-text-muted)">Rp {{ number_format($omzet,0,',','.') }}</span>
                            </div>
                            <div class="h-1.5 w-full rounded-full overflow-hidden" style="background:var(--color-surface-muted)">
                                <div data-motion="bar" class="h-full rounded-full" style="background:var(--color-brand); width:{{ ($omzet/$maxOmzet)*100 }}%; transform-origin:left; transform:scaleX(0)"></div>
                            </div>
                            <div class="mt-1 font-mono text-[11px] tabular-nums" style="color:var(--color-text-muted)">{{ $cb->pesanan_count }} pesanan</div>
                        </div>
                    @empty
                        <p class="text-[13px]" style="color:var(--color-text-muted)">Belum ada data.</p>
                    @endforelse
                </div>
            @else
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-[13px]" style="color:var(--color-text-primary)">Prioritas tenggat</h3>
                    <a href="{{ route('wop.index') }}" class="text-[12px] font-semibold" style="color:var(--color-brand)">WOP →</a>
                </div>
                <div class="space-y-2">
                    @forelse($pesananAktif->where('status_pesanan','!=','Selesai')->take(5) as $u)
                        <a href="{{ route('pesanan.show', $u->id_pesanan) }}"
                           class="block px-4 py-3 rounded-xl border transition-colors"
                           style="border-color:var(--color-border)"
                           onmouseover="this.style.borderColor='var(--color-brand-soft)'; this.style.background='var(--color-brand-soft)'"
                           onmouseout="this.style.borderColor='var(--color-border)'; this.style.background='transparent'">
                            <div class="flex items-center justify-between gap-2 mb-0.5">
                                <span class="font-mono text-[11px] font-semibold tabular-nums" style="color:var(--color-brand)">{{ $u->nomor_pesanan }}</span>
                                <span class="font-mono text-[11px] font-semibold tabular-nums" style="color:#dc2626">{{ $u->deadline->format('d M') }}</span>
                            </div>
                            <div class="text-[13px] font-medium truncate" style="color:var(--color-text-primary)">{{ $u->customer->nama }}</div>
                            <div class="text-[11px] mt-0.5" style="color:var(--color-text-muted)">{{ $u->status_pesanan }} · {{ $u->jumlah }} pcs</div>
                        </a>
                    @empty
                        <p class="text-[13px]" style="color:var(--color-text-muted)">Tidak ada antrean aktif.</p>
                    @endforelse
                </div>
            @endif
        </div>

    </div>
</div>

@endsection
