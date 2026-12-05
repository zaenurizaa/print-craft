@extends('layouts.app')
@section('title', 'Master Komponen')

@section('content')

<div class="mb-6 animate-fade-in">
    <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Sistem</p>
    <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight mb-5">Master komponen</h1>

    {{-- Tab pills ala Tend --}}
    <div class="flex flex-wrap gap-2">
        @foreach(['bahan' => 'Bahan & HPP kaos', 'ukuran' => 'Ukuran & surcharge', 'sablon' => 'Jenis & tarif sablon', 'potongan' => 'Potongan member'] as $key => $label)
            <a href="{{ route('master.index', ['tab' => $key]) }}"
               class="h-8 px-4 inline-flex items-center rounded-full text-[13px] font-semibold transition-all
                      {{ $tab === $key
                          ? 'bg-[#1e1b2e] text-white shadow-sm'
                          : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

@if($tab === 'bahan')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-bold text-[14px] text-gray-900">Bahan kain &amp; harga modal aktif</h2>
            </div>
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Nama bahan</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Gramasi</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide text-right">HPP kaos</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($bahans as $b)
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-900">{{ $b->nama_bahan }}</td>
                            <td class="px-5 py-3.5 text-[12px] text-gray-500">{{ $b->gramasi ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-right font-mono font-bold text-[13px] text-gray-900 tabular-nums">
                                Rp {{ number_format($b->hargaAktif->nilai_harga ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('master.bahan.destroy', $b->id_bahan) }}" method="POST"
                                      onsubmit="return confirm('Hapus bahan ini?')" class="opacity-0 group-hover:opacity-100 transition-opacity">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="h-7 px-3 rounded-xl border border-rose-200 text-rose-600 text-[12px] font-semibold hover:bg-rose-50 transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{-- Riwayat harga --}}
            <div class="px-5 py-3 bg-gray-50 border-t border-b border-gray-100">
                <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Riwayat perubahan harga beli</span>
            </div>
            <table class="w-full text-left">
                <tbody class="divide-y divide-gray-50">
                    @foreach($riwayatHarga as $rh)
                        <tr class="hover:bg-gray-50/60">
                            <td class="px-5 py-2.5 text-[13px] font-semibold text-gray-900">{{ $rh->bahan->nama_bahan ?? '—' }}</td>
                            <td class="px-5 py-2.5 font-mono font-bold text-[13px] text-gray-900 tabular-nums">Rp {{ number_format($rh->nilai_harga, 0, ',', '.') }}</td>
                            <td class="px-5 py-2.5 font-mono text-[11px] text-gray-400 tabular-nums">
                                {{ $rh->tanggal_mulai->format('d-m-Y') }} s/d {{ $rh->tanggal_akhir ? $rh->tanggal_akhir->format('d-m-Y') : 'Sekarang' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm p-5 h-fit animate-slide-up stagger-1">
            <h3 class="font-bold text-[14px] text-gray-900 mb-4">Tambah bahan &amp; HPP</h3>
            <form action="{{ route('master.bahan.store') }}" method="POST" class="space-y-3">
                @csrf
                <input name="nama_bahan" type="text" required placeholder="Cotton Combed 20s"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                <input name="gramasi" type="text" placeholder="190-200 gsm"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                <input name="nilai_harga" type="number" min="1000" required placeholder="HPP (Rp)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                <button type="submit"
                        class="w-full h-10 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px] font-semibold
                               shadow-md shadow-violet-500/25 transition-all">
                    Simpan bahan
                </button>
            </form>
        </div>
    </div>

@elseif($tab === 'ukuran')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Ukuran</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide text-right">Biaya tambahan</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($ukurans as $u)
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-900">{{ $u->nama_ukuran }}</td>
                            <td class="px-5 py-3.5 text-right font-mono font-bold text-[13px] text-gray-900 tabular-nums">Rp {{ number_format($u->biaya_tambahan, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('master.ukuran.destroy', $u->id_ukuran) }}" method="POST"
                                      onsubmit="return confirm('Hapus ukuran ini?')" class="opacity-0 group-hover:opacity-100 transition-opacity">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="h-7 px-3 rounded-xl border border-rose-200 text-rose-600 text-[12px] font-semibold hover:bg-rose-50 transition-colors">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm p-5 h-fit animate-slide-up stagger-1">
            <h3 class="font-bold text-[14px] text-gray-900 mb-4">Tambah ukuran</h3>
            <form action="{{ route('master.ukuran.store') }}" method="POST" class="space-y-3">
                @csrf
                <input name="nama_ukuran" type="text" required placeholder="Nama ukuran (mis. 4XL)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                <input name="biaya_tambahan" type="number" min="0" value="0" required placeholder="Biaya tambahan (Rp)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                <button type="submit"
                        class="w-full h-10 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px] font-semibold
                               shadow-md shadow-violet-500/25 transition-all">
                    Simpan ukuran
                </button>
            </form>
        </div>
    </div>

@elseif($tab === 'sablon')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Jenis sablon</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Area cetak</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide text-right">Tarif / titik</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($sablons as $s)
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-900">{{ $s->nama_sablon }}</td>
                            <td class="px-5 py-3.5 text-[12px] text-gray-500">{{ $s->area_cetak ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-right font-mono font-bold text-[13px] text-gray-900 tabular-nums">Rp {{ number_format($s->tarif, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('master.sablon.destroy', $s->id_jenis_sablon) }}" method="POST"
                                      onsubmit="return confirm('Hapus jenis sablon?')" class="opacity-0 group-hover:opacity-100 transition-opacity">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="h-7 px-3 rounded-xl border border-rose-200 text-rose-600 text-[12px] font-semibold hover:bg-rose-50 transition-colors">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm p-5 h-fit animate-slide-up stagger-1">
            <h3 class="font-bold text-[14px] text-gray-900 mb-4">Tambah jenis sablon</h3>
            <form action="{{ route('master.sablon.store') }}" method="POST" class="space-y-3">
                @csrf
                <input name="nama_sablon" type="text" required placeholder="Nama teknik sablon"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                <input name="area_cetak" type="text" placeholder="Area cetak (A3 / A4 / Logo)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                <input name="tarif" type="number" min="1000" required placeholder="Tarif (Rp)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                <button type="submit"
                        class="w-full h-10 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px] font-semibold
                               shadow-md shadow-violet-500/25 transition-all">
                    Simpan sablon
                </button>
            </form>
        </div>
    </div>

@else {{-- potongan --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Min. nilai pesanan</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Potongan</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Masa berlaku</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($potongans as $pt)
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5 font-mono font-bold text-[13px] text-gray-900 tabular-nums">Rp {{ number_format($pt->batas_min_nilai_pesanan, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 font-mono font-bold text-[13px] text-[#7c3aed] tabular-nums">{{ $pt->persentase_potongan }}%</td>
                            <td class="px-5 py-3.5 font-mono text-[12px] text-gray-500 tabular-nums">
                                {{ $pt->tanggal_mulai->format('d-m-Y') }} s/d {{ $pt->tanggal_akhir ? $pt->tanggal_akhir->format('d-m-Y') : 'Aktif terus' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('master.potongan.destroy', $pt->id_potongan) }}" method="POST"
                                      onsubmit="return confirm('Hapus aturan potongan?')" class="opacity-0 group-hover:opacity-100 transition-opacity">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="h-7 px-3 rounded-xl border border-rose-200 text-rose-600 text-[12px] font-semibold hover:bg-rose-50 transition-colors">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm p-5 h-fit animate-slide-up stagger-1">
            <h3 class="font-bold text-[14px] text-gray-900 mb-4">Tambah aturan potongan</h3>
            <form action="{{ route('master.potongan.store') }}" method="POST" class="space-y-3">
                @csrf
                <input name="batas_min_nilai_pesanan" type="number" min="0" required placeholder="Batas minimal nilai (Rp)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                <input name="persentase_potongan" type="number" min="1" max="50" required placeholder="Diskon (%)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-600 mb-1">Mulai</label>
                        <input name="tanggal_mulai" type="date" value="{{ date('Y-m-d') }}" required
                               class="w-full h-9 px-2.5 rounded-xl bg-gray-50 border border-gray-200 text-[12px]
                                      focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-600 mb-1">Akhir (opsional)</label>
                        <input name="tanggal_akhir" type="date"
                               class="w-full h-9 px-2.5 rounded-xl bg-gray-50 border border-gray-200 text-[12px]
                                      focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                    </div>
                </div>
                <button type="submit"
                        class="w-full h-10 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px] font-semibold
                               shadow-md shadow-violet-500/25 transition-all">
                    Simpan aturan
                </button>
            </form>
        </div>
    </div>
@endif

@endsection
