@extends('layouts.app')

@section('title', 'Buat Pesanan Baru')
@section('page_title', 'Input pesanan baru')

@section('content')
    <div class="mb-5">
        <a href="{{ route('pesanan.index') }}" class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-lg bg-white border border-[#E2E8F0] text-xs font-medium text-[#334155] hover:bg-slate-50 transition-colors">&larr; Kembali ke daftar pesanan</a>
    </div>

    <div class="rounded-xl bg-white border border-[#E2E8F0] p-6 max-w-4xl">
        <form action="{{ route('pesanan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Pelanggan</label>
                    <select name="id_customer" required class="w-full h-10 px-3 rounded-lg bg-[#F7F8FA] border border-[#CBD5E1] text-[13px] focus:outline-none focus:bg-white focus:border-[#7C3AED]">
                        <option value="">Pilih pelanggan</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id_customer }}" {{ old('id_customer') == $c->id_customer ? 'selected' : '' }}>
                                {{ $c->nama }} ({{ $c->kategori }})
                            </option>
                        @endforeach
                    </select>
                </div>

                @if($user->isOwner())
                    <div>
                        <label class="block text-xs font-medium text-[#334155] mb-1.5">Cabang workshop</label>
                        <select name="id_cabang" required class="w-full h-10 px-3 rounded-lg bg-[#F7F8FA] border border-[#CBD5E1] text-[13px] focus:outline-none focus:bg-white focus:border-[#7C3AED]">
                            @foreach($cabangs as $cb)
                                <option value="{{ $cb->id_cabang }}" {{ old('id_cabang') == $cb->id_cabang ? 'selected' : '' }}>{{ $cb->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Bahan kain</label>
                    <select name="id_bahan" required class="w-full h-10 px-3 rounded-lg bg-[#F7F8FA] border border-[#CBD5E1] text-[13px] focus:outline-none focus:bg-white focus:border-[#7C3AED]">
                        @foreach($bahans as $b)
                            <option value="{{ $b->id_bahan }}" {{ old('id_bahan', $prefill['id_bahan'] ?? '') == $b->id_bahan ? 'selected' : '' }}>{{ $b->nama_bahan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Ukuran acuan</label>
                    <select name="id_ukuran" required class="w-full h-10 px-3 rounded-lg bg-[#F7F8FA] border border-[#CBD5E1] text-[13px] focus:outline-none focus:bg-white focus:border-[#7C3AED]">
                        @foreach($ukurans as $u)
                            <option value="{{ $u->id_ukuran }}" {{ old('id_ukuran', $prefill['id_ukuran'] ?? '') == $u->id_ukuran ? 'selected' : '' }}>{{ $u->nama_ukuran }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Jenis sablon</label>
                    <select name="id_jenis_sablon" required class="w-full h-10 px-3 rounded-lg bg-[#F7F8FA] border border-[#CBD5E1] text-[13px] focus:outline-none focus:bg-white focus:border-[#7C3AED]">
                        @foreach($sablons as $s)
                            <option value="{{ $s->id_jenis_sablon }}" {{ old('id_jenis_sablon', $prefill['id_jenis_sablon'] ?? '') == $s->id_jenis_sablon ? 'selected' : '' }}>{{ $s->nama_sablon }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Jumlah (min. 12 pcs)</label>
                    <input name="jumlah" type="number" min="12" value="{{ old('jumlah', $prefill['jumlah'] ?? 100) }}" required class="w-full h-10 px-3 rounded-lg bg-[#F7F8FA] border border-[#CBD5E1] text-[13px] font-mono font-medium tabular-nums">
                    @error('jumlah') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Titik sablon</label>
                    <input name="titik_sablon" type="number" min="1" max="10" value="{{ old('titik_sablon', $prefill['titik_sablon'] ?? 2) }}" required class="w-full h-10 px-3 rounded-lg bg-[#F7F8FA] border border-[#CBD5E1] text-[13px] font-mono font-medium tabular-nums">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Margin (%)</label>
                    <input name="margin_persen" type="number" min="0" max="200"
                           value="{{ $user->isAdmin() ? 30 : old('margin_persen', $prefill['margin_persen'] ?? 30) }}"
                           {{ $user->isAdmin() ? 'readonly' : '' }}
                           class="w-full h-10 px-3 rounded-lg {{ $user->isAdmin() ? 'bg-slate-100 text-[#64748B]' : 'bg-[#F7F8FA]' }} border border-[#CBD5E1] text-[13px] font-mono font-medium tabular-nums">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Deadline (min. +3 hari)</label>
                    <input name="deadline" type="date" min="{{ now()->addDays(3)->toDateString() }}" value="{{ old('deadline', now()->addDays(7)->toDateString()) }}" required class="w-full h-10 px-3 rounded-lg bg-[#F7F8FA] border border-[#CBD5E1] text-[13px] font-mono">
                    @error('deadline') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-lg bg-[#F7F8FA] border border-[#E2E8F0]">
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Nominal uang muka / DP minimal 50% (Rp)</label>
                    <input name="nominal_dp" type="number" min="1" value="{{ old('nominal_dp', 3000000) }}" required class="w-full h-10 px-3 rounded-lg bg-white border border-[#CBD5E1] text-[13px] font-mono font-medium tabular-nums">
                    @error('nominal_dp') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Metode pembayaran</label>
                    <select name="metode_pembayaran" required class="w-full h-10 px-3 rounded-lg bg-white border border-[#CBD5E1] text-[13px]">
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="Tunai">Tunai / Cash</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Catatan desain &amp; rincian ukuran</label>
                    <textarea name="catatan_desain" rows="3" placeholder="Contoh: Hitam reaktif, dada kiri A4, punggung A3. Size S(20), M(40), L(30), XL(10)." class="w-full p-3 rounded-lg bg-[#F7F8FA] border border-[#CBD5E1] text-[13px]">{{ old('catatan_desain') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1.5">Lampiran file desain (opsional, JPG/PNG/PDF maks 5 MB)</label>
                    <input name="file_desain" type="file" accept=".jpg,.jpeg,.png,.pdf" class="w-full p-2.5 rounded-lg bg-[#F7F8FA] border border-[#CBD5E1] text-xs">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('pesanan.index') }}" class="h-9 px-4 rounded-lg bg-white border border-[#E2E8F0] text-[13px] font-medium text-[#334155] inline-flex items-center hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit" class="h-9 px-5 rounded-lg bg-[#7C3AED] hover:bg-[#6D28D9] text-white text-[13px] font-medium transition-colors">Simpan pesanan</button>
            </div>
        </form>
    </div>
@endsection
