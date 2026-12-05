@extends('layouts.app')
@section('title', 'Cabang Workshop')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Sistem</p>
        <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight">Cabang workshop</h1>
    </div>
    <button type="button" onclick="openCabangModal()"
            class="inline-flex items-center gap-1.5 h-9 px-5 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9]
                   text-white text-[13px] font-semibold shadow-md shadow-violet-500/25 transition-all shrink-0">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Tambah cabang
    </button>
</div>

<div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm mb-4 px-4 py-3 animate-slide-up">
    <form action="{{ route('cabang.index') }}" method="GET"
          class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-full px-4 h-9 w-full sm:w-72
                 focus-within:bg-white focus-within:border-[#7c3aed] focus-within:ring-2 focus-within:ring-violet-500/15 transition-all">
        <svg class="text-gray-400 shrink-0" width="13" height="13" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
        </svg>
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama cabang…"
               class="bg-transparent text-[13px] text-gray-700 placeholder-gray-400 focus:outline-none w-full">
    </form>
</div>

<div class="bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up stagger-1">
    @if($cabangs->isEmpty())
        <div class="py-16 text-center text-[13px] text-gray-400">
            {{ $q ? 'Cabang tidak ditemukan.' : 'Belum ada data cabang.' }}
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Nama cabang</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Alamat workshop</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">No. telepon</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Statistik</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($cabangs as $c)
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-900">{{ $c->nama_cabang }}</td>
                            <td class="px-5 py-3.5 text-[12px] text-gray-500 max-w-xs">{{ $c->alamat }}</td>
                            <td class="px-5 py-3.5 font-mono text-[12px] font-semibold text-gray-700 tabular-nums">{{ $c->no_telp }}</td>
                            <td class="px-5 py-3.5 text-[12px] text-gray-500">
                                <span class="font-semibold text-gray-900">{{ $c->akun_count }}</span> staf ·
                                <span class="font-semibold text-gray-900">{{ $c->pesanan_count }}</span> pesanan
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button type="button" onclick='editCabang(@json($c))'
                                            class="h-7 px-3 rounded-xl bg-violet-50 text-[#7c3aed] text-[12px] font-semibold hover:bg-violet-100 transition-colors">Ubah</button>
                                    <button type="button" onclick="confirmDeleteCabang({{ $c->id_cabang }}, '{{ $c->nama_cabang }}')"
                                            class="h-7 px-3 rounded-xl border border-rose-200 text-rose-600 text-[12px] font-semibold hover:bg-rose-50 transition-colors">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3.5 border-t border-gray-100 text-[13px]">{{ $cabangs->links() }}</div>
    @endif
</div>

{{-- Modal Tambah/Ubah --}}
<div id="cabang-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl animate-slide-up">
        <h3 id="cabang-modal-title" class="font-bold text-[16px] text-gray-900 mb-5">Tambah cabang workshop</h3>
        <form id="cabang-form" action="{{ route('cabang.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" id="cabang-method" name="_method" value="POST">
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Nama cabang</label>
                <input id="c-nama" name="nama_cabang" type="text" required
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-all">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Alamat lengkap</label>
                <textarea id="c-alamat" name="alamat" rows="3" required
                          class="w-full px-3.5 py-2.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                                 focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all resize-none"></textarea>
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">No. telepon</label>
                <input id="c-telp" name="no_telp" type="text" required
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('cabang-modal')"
                        class="h-9 px-4 rounded-full border border-gray-200 text-[13px] font-semibold text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit"
                        class="h-9 px-5 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px] font-semibold
                               shadow-sm shadow-violet-500/20 transition-all">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Hapus --}}
<div id="delete-cabang-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-2xl animate-slide-up">
        <h3 class="font-bold text-[16px] text-gray-900">Hapus cabang?</h3>
        <p class="mt-1.5 text-[13px] text-gray-500">Yakin menghapus cabang <span id="del-cabang-label" class="font-semibold text-gray-900"></span>?</p>
        <form id="del-cabang-form" method="POST" class="mt-6 flex justify-end gap-2">
            @csrf @method('DELETE')
            <button type="button" onclick="closeModal('delete-cabang-modal')"
                    class="h-9 px-4 rounded-full border border-gray-200 text-[13px] font-semibold text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
            <button type="submit"
                    class="h-9 px-4 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-[13px] font-semibold transition-all">Ya, hapus</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.getElementById(id).classList.add('flex'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.getElementById(id).classList.remove('flex'); }
    function openCabangModal() {
        document.getElementById('cabang-modal-title').innerText = 'Tambah cabang workshop';
        document.getElementById('cabang-form').action = "{{ route('cabang.store') }}";
        document.getElementById('cabang-method').value = 'POST';
        document.getElementById('c-nama').value = '';
        document.getElementById('c-alamat').value = '';
        document.getElementById('c-telp').value = '';
        openModal('cabang-modal');
    }
    function editCabang(c) {
        document.getElementById('cabang-modal-title').innerText = 'Ubah cabang workshop';
        document.getElementById('cabang-form').action = `/cabang/${c.id_cabang}`;
        document.getElementById('cabang-method').value = 'PUT';
        document.getElementById('c-nama').value = c.nama_cabang;
        document.getElementById('c-alamat').value = c.alamat;
        document.getElementById('c-telp').value = c.no_telp;
        openModal('cabang-modal');
    }
    function confirmDeleteCabang(id, label) {
        document.getElementById('del-cabang-label').innerText = label;
        document.getElementById('del-cabang-form').action = `/cabang/${id}`;
        openModal('delete-cabang-modal');
    }
</script>
@endpush
@endsection
