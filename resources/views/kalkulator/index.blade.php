@extends('layouts.app')
@section('title', 'Kalkulator Harga')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Estimasi harga</p>
        <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight">Kalkulator harga</h1>
    </div>
    <p class="text-[13px] text-gray-500 pb-0.5">Minimum 12 pcs per order</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

    {{-- Form --}}
    <div class="lg:col-span-7 bg-white rounded-2xl border border-black/[0.06] shadow-sm px-6 py-6 animate-slide-up">
        <form action="{{ route('kalkulator.hitung') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Jumlah (pcs)</label>
                    <input name="jumlah" type="number" min="12" value="{{ old('jumlah', $input['jumlah']) }}" required
                           class="w-full h-10 px-3 rounded-xl bg-gray-50 border {{ $errors->has('jumlah') ? 'border-rose-400' : 'border-gray-200' }}
                                  text-[14px] font-mono font-bold text-gray-900 tabular-nums
                                  focus:outline-none focus:bg-white focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-all">
                    @error('jumlah')<p class="mt-1 text-[12px] text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Keanggotaan</label>
                    <select name="kategori_customer"
                            class="w-full h-10 px-3 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-700
                                   focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                        <option value="Member" {{ old('kategori_customer',$input['kategori_customer'])==='Member'?'selected':'' }}>Member (diskon otomatis)</option>
                        <option value="Non-Member" {{ old('kategori_customer',$input['kategori_customer'])==='Non-Member'?'selected':'' }}>Non-Member</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-2">Bahan kain</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($bahans as $b)
                        <label class="cursor-pointer rounded-xl border p-4 flex items-start gap-3 transition-all
                            {{ (int)old('id_bahan',$input['id_bahan'])===$b->id_bahan
                                ? 'border-[#7c3aed] bg-violet-50 ring-2 ring-violet-500/15'
                                : 'border-gray-200 hover:border-gray-300 bg-white' }}">
                            <input type="radio" name="id_bahan" value="{{ $b->id_bahan }}"
                                   class="mt-0.5 text-[#7c3aed] shrink-0 accent-[#7c3aed]"
                                   {{ (int)old('id_bahan',$input['id_bahan'])===$b->id_bahan?'checked':'' }}>
                            <div>
                                <div class="text-[13px] font-semibold text-gray-900">{{ $b->nama_bahan }}</div>
                                <div class="text-[12px] text-gray-400">{{ $b->gramasi ?? '—' }}</div>
                                <div class="mt-1 font-mono text-[12px] font-bold text-[#7c3aed] tabular-nums">
                                    Rp {{ number_format($b->hargaAktif->nilai_harga??32000,0,',','.') }}/pcs
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Ukuran acuan</label>
                    <select name="id_ukuran"
                            class="w-full h-10 px-3 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-700
                                   focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                        @foreach($ukurans as $u)
                            <option value="{{ $u->id_ukuran }}" {{ (int)old('id_ukuran',$input['id_ukuran'])===$u->id_ukuran?'selected':'' }}>
                                {{ $u->nama_ukuran }}{{ $u->biaya_tambahan>0?' (+Rp '.number_format($u->biaya_tambahan,0,',','.').')':' (standar)' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Titik sablon</label>
                    <input name="titik_sablon" type="number" min="1" max="10"
                           value="{{ old('titik_sablon',$input['titik_sablon']) }}" required
                           class="w-full h-10 px-3 rounded-xl bg-gray-50 border border-gray-200
                                  text-[14px] font-mono font-bold text-gray-900 tabular-nums
                                  focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                </div>
            </div>

            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-2">Teknik sablon</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($sablons as $s)
                        <label class="cursor-pointer rounded-xl border p-4 flex items-start gap-3 transition-all
                            {{ (int)old('id_jenis_sablon',$input['id_jenis_sablon'])===$s->id_jenis_sablon
                                ? 'border-[#7c3aed] bg-violet-50 ring-2 ring-violet-500/15'
                                : 'border-gray-200 hover:border-gray-300 bg-white' }}">
                            <input type="radio" name="id_jenis_sablon" value="{{ $s->id_jenis_sablon }}"
                                   class="mt-0.5 shrink-0 accent-[#7c3aed]"
                                   {{ (int)old('id_jenis_sablon',$input['id_jenis_sablon'])===$s->id_jenis_sablon?'checked':'' }}>
                            <div>
                                <div class="text-[13px] font-semibold text-gray-900">{{ $s->nama_sablon }}</div>
                                <div class="text-[12px] text-gray-400">{{ $s->area_cetak ?? '—' }}</div>
                                <div class="mt-1 font-mono text-[12px] font-bold text-[#7c3aed] tabular-nums">
                                    Rp {{ number_format($s->tarif,0,',','.') }}/titik
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-[13px] font-semibold text-gray-700">Margin (%)</label>
                    @if($user->isAdmin())
                        <span class="text-[12px] font-semibold text-amber-600">Terkunci 30% untuk Admin</span>
                    @else
                        <span class="text-[12px] font-semibold text-[#7c3aed]">Owner: bebas atur</span>
                    @endif
                </div>
                <input name="margin_persen" type="number" min="0" max="200"
                       value="{{ $user->isAdmin()?30:old('margin_persen',$input['margin_persen']) }}"
                       {{ $user->isAdmin()?'readonly':'' }}
                       class="w-full h-10 px-3 rounded-xl border border-gray-200 text-[14px] font-mono font-bold
                              text-gray-900 tabular-nums focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all
                              {{ $user->isAdmin()?'bg-gray-100 text-gray-400 cursor-not-allowed':'bg-gray-50' }}">
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="h-10 px-7 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px] font-semibold
                               shadow-md shadow-violet-500/25 transition-all">
                    Hitung estimasi
                </button>
            </div>
        </form>
    </div>

    {{-- Hasil --}}
    <div class="lg:col-span-5 animate-slide-up stagger-1">
        <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm px-6 py-6">
            <h2 class="font-bold text-[14px] text-gray-900 mb-5">Rincian kalkulasi</h2>

            @if($estimasi)
                <div class="space-y-2.5 text-[13px] pb-4 border-b border-gray-100">
                    <div class="flex justify-between gap-4">
                        <span class="text-gray-500">Bahan kaos ({{ $estimasi['qty'] }} pcs)</span>
                        <span class="font-mono font-bold text-gray-900 tabular-nums shrink-0">Rp {{ number_format($estimasi['total_biaya_kaos'],0,',','.') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-gray-500">Jasa sablon ({{ $estimasi['titik_sablon'] }} titik)</span>
                        <span class="font-mono font-bold text-gray-900 tabular-nums shrink-0">Rp {{ number_format($estimasi['total_biaya_sablon'],0,',','.') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-gray-500">Setting film &amp; afdruk</span>
                        <span class="font-mono font-bold text-gray-900 tabular-nums shrink-0">Rp {{ number_format($estimasi['biaya_setting_afdruk'],0,',','.') }}</span>
                    </div>
                    <div class="flex justify-between gap-4 pt-2 border-t border-gray-100 font-bold">
                        <span class="text-gray-900">Total HPP</span>
                        <span class="font-mono text-gray-900 tabular-nums shrink-0">Rp {{ number_format($estimasi['total_hpp'],0,',','.') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-gray-500">Margin {{ $estimasi['margin_persen'] }}%</span>
                        <span class="font-mono font-bold text-gray-900 tabular-nums shrink-0">+ Rp {{ number_format($estimasi['nominal_margin'],0,',','.') }}</span>
                    </div>
                    @if($estimasi['nominal_diskon'] > 0)
                        <div class="flex justify-between gap-4 text-emerald-600 font-bold">
                            <span>Diskon member {{ $estimasi['persen_diskon'] }}%</span>
                            <span class="font-mono tabular-nums shrink-0">− Rp {{ number_format($estimasi['nominal_diskon'],0,',','.') }}</span>
                        </div>
                    @endif
                </div>

                {{-- Per pcs --}}
                <div class="mt-4 flex items-center justify-between bg-gray-50 rounded-xl px-4 py-3">
                    <span class="text-[13px] text-gray-500">Harga per pcs</span>
                    <span class="font-mono font-bold text-[15px] text-gray-900 tabular-nums">
                        Rp {{ number_format($estimasi['harga_per_pcs'],0,',','.') }}
                    </span>
                </div>

                {{-- Total — moment utama --}}
                <div class="mt-3 rounded-2xl bg-[#1e1b2e] px-5 py-5">
                    <div class="text-[12px] font-semibold text-[#a78bfa] mb-1">Total estimasi ({{ $estimasi['qty'] }} pcs)</div>
                    <div class="font-mono font-bold text-[28px] text-white tabular-nums leading-none">
                        Rp {{ number_format($estimasi['total_estimasi'],0,',','.') }}
                    </div>
                    <div class="mt-3 font-mono text-[12px] text-[#6b6485] tabular-nums">
                        DP min. 50%:
                        <span class="font-bold text-[#c4bfe8]">Rp {{ number_format($estimasi['dp_minimal_50'],0,',','.') }}</span>
                    </div>
                </div>

                <a href="{{ route('pesanan.create', [
                    'id_bahan'        => $input['id_bahan'],
                    'id_ukuran'       => $input['id_ukuran'],
                    'id_jenis_sablon' => $input['id_jenis_sablon'],
                    'titik_sablon'    => $input['titik_sablon'],
                    'jumlah'          => $input['jumlah'],
                    'margin_persen'   => $estimasi['margin_persen'],
                ]) }}"
                   class="mt-4 w-full h-10 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px]
                          font-semibold shadow-md shadow-violet-500/25 flex items-center justify-center transition-all">
                    Buat pesanan dengan nilai ini
                </a>
            @else
                <div class="py-12 text-center">
                    <div class="text-[13px] text-gray-400">
                        Isi spesifikasi di kiri, lalu tekan <span class="font-semibold text-gray-700">Hitung estimasi</span>.
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
