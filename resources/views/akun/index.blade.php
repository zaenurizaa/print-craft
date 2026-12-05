@extends('layouts.app')

@section('title', 'Manajemen Akun Pengguna')
@section('content')

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Sistem</p>
        <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight">Manajemen akun</h1>
    </div>
    <button type="button" onclick="openAkunModal()"
            class="inline-flex items-center gap-1.5 h-9 px-5 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9]
                   text-white text-[13px] font-semibold shadow-md shadow-violet-500/25 transition-all shrink-0">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Tambah akun
    </button>
</div>

<div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm mb-4 px-4 py-3 animate-slide-up">
    <form action="{{ route('akun.index') }}" method="GET"
          class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-full px-4 h-9 w-full sm:w-80
                 focus-within:bg-white focus-within:border-[#7c3aed] focus-within:ring-2 focus-within:ring-violet-500/15 transition-all">
        <svg class="text-gray-400 shrink-0" width="13" height="13" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
        </svg>
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau username…"
               class="bg-transparent text-[13px] text-gray-700 placeholder-gray-400 focus:outline-none w-full">
    </form>
</div>

    <div class="bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up stagger-1">
        @if($akuns->isEmpty())
            <div class="py-16 text-center text-[13px] text-gray-400">{{ $q ? 'Akun tidak ditemukan.' : 'Belum ada data akun.' }}</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Nama</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Username &amp; email</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Peran</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Cabang</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Status</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($akuns as $a)
                            <tr class="hover:bg-gray-50/60 transition-colors group">
                                <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-900">{{ $a->nama }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="font-mono text-[12px] font-bold text-[#7c3aed]">{{ $a->username }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $a->email }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if($a->isOwner())
                                        <span class="inline-flex items-center h-6 px-2.5 rounded-full bg-violet-50 text-[#7c3aed] text-[11px] font-semibold">Owner</span>
                                    @else
                                        <span class="inline-flex items-center h-6 px-2.5 rounded-full bg-gray-100 text-gray-600 text-[11px] font-semibold">Admin</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-[12px] text-gray-500">
                                    {{ $a->cabang ? $a->cabang->nama_cabang : 'Semua cabang' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    @if($a->isAktif())
                                        <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-rose-50 text-rose-700 text-[11px] font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button type="button" onclick='editAkun(@json($a))'
                                                class="h-7 px-3 rounded-xl bg-violet-50 text-[#7c3aed] text-[12px] font-semibold hover:bg-violet-100 transition-colors">Ubah</button>
                                        <button type="button" onclick="openResetModal({{ $a->id_akun }}, '{{ $a->username }}')"
                                                class="h-7 px-3 rounded-xl border border-gray-200 text-gray-600 text-[12px] font-semibold hover:bg-gray-50 transition-colors">Reset sandi</button>
                                        <button type="button" onclick="confirmDeleteAkun({{ $a->id_akun }}, '{{ $a->nama }}')"
                                                class="h-7 px-3 rounded-xl border border-rose-200 text-rose-600 text-[12px] font-semibold hover:bg-rose-50 transition-colors">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3.5 border-t border-gray-100 text-[13px]">{{ $akuns->links() }}</div>
        @endif
    </div>

    {{-- Modal Tambah / Ubah Akun --}}
    <div id="akun-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl animate-slide-up">
            <h3 id="akun-modal-title" class="font-bold text-[16px] text-gray-900 mb-5">Tambah akun petugas</h3>
            <form id="akun-form" action="{{ route('akun.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="akun-method" name="_method" value="POST">
                <div>
                    <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Nama lengkap</label>
                    <input id="f-nama" name="nama" type="text" required
                           class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                                  focus:outline-none focus:bg-white focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-all">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Username</label>
                        <input id="f-username" name="username" type="text" required
                               class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                                      focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Email</label>
                        <input id="f-email" name="email" type="email" required
                               class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                                      focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                    </div>
                </div>
                <div id="f-password-wrap">
                    <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Kata sandi (min. 8 karakter)</label>
                    <input id="f-password" name="password" type="password"
                           class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                                  focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Peran</label>
                        <select id="f-peran" name="peran" onchange="toggleCabangSelect()"
                                class="w-full h-10 px-3 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-700
                                       focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                            <option value="Admin">Admin cabang</option>
                            <option value="Owner">Owner</option>
                        </select>
                    </div>
                    <div id="f-cabang-wrap">
                        <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Cabang penugasan</label>
                        <select id="f-cabang" name="id_cabang"
                                class="w-full h-10 px-3 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-700
                                       focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                            <option value="">Pilih cabang</option>
                            @foreach($cabangs as $c)
                                <option value="{{ $c->id_cabang }}">{{ $c->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div id="f-status-wrap" class="hidden">
                    <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Status akun</label>
                    <select id="f-status" name="status"
                            class="w-full h-10 px-3 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-700
                                   focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('akun-modal')"
                            class="h-9 px-4 rounded-full border border-gray-200 text-[13px] font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-9 px-5 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px] font-semibold
                                   shadow-sm shadow-violet-500/20 transition-all">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Reset Password --}}
    <div id="reset-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-2xl animate-slide-up">
            <h3 class="font-bold text-[16px] text-gray-900">Reset kata sandi</h3>
            <p class="mt-1.5 text-[13px] text-gray-500">Atur ulang untuk akun <span id="reset-uname" class="font-mono font-bold text-[#7c3aed]"></span>.</p>
            <form id="reset-form" method="POST" class="mt-5 space-y-4">
                @csrf @method('PATCH')
                <input name="password" type="password" required placeholder="Kata sandi baru (min. 8 huruf+angka)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal('reset-modal')"
                            class="h-9 px-4 rounded-full border border-gray-200 text-[13px] font-semibold text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
                    <button type="submit"
                            class="h-9 px-5 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px] font-semibold shadow-sm transition-all">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-2xl animate-slide-up">
            <h3 class="font-bold text-[16px] text-gray-900">Hapus akun?</h3>
            <p class="mt-1.5 text-[13px] text-gray-500">Yakin menghapus akun <span id="delete-label" class="font-semibold text-gray-900"></span> secara permanen?</p>
            <form id="delete-form" method="POST" class="mt-6 flex justify-end gap-2">
                @csrf @method('DELETE')
                <button type="button" onclick="closeModal('delete-modal')"
                        class="h-9 px-4 rounded-full border border-gray-200 text-[13px] font-semibold text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit"
                        class="h-9 px-4 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-[13px] font-semibold transition-all">Ya, hapus</button>
            </form>
        </div>
    </div>
            <h3 id="akun-modal-title" class="font-bold text-[16px] text-gray-900 mb-5">Tambah akun petugas</h3>

    @push('scripts')
    <script>
        function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.getElementById(id).classList.add('flex'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.getElementById(id).classList.remove('flex'); }
        function toggleCabangSelect() {
            const p = document.getElementById('f-peran').value;
            document.getElementById('f-cabang-wrap').style.display = p === 'Owner' ? 'none' : 'block';
        }
        function openAkunModal() {
            document.getElementById('akun-modal-title').innerText = 'Tambah akun petugas';
            document.getElementById('akun-form').action = "{{ route('akun.store') }}";
            document.getElementById('akun-method').value = 'POST';
            document.getElementById('f-nama').value = '';
            document.getElementById('f-username').value = '';
            document.getElementById('f-email').value = '';
            document.getElementById('f-password').required = true;
            document.getElementById('f-password-wrap').classList.remove('hidden');
            document.getElementById('f-status-wrap').classList.add('hidden');
            document.getElementById('f-peran').value = 'Admin';
            toggleCabangSelect();
            openModal('akun-modal');
        }
        function editAkun(a) {
            document.getElementById('akun-modal-title').innerText = 'Ubah akun petugas';
            document.getElementById('akun-form').action = `/akun/${a.id_akun}`;
            document.getElementById('akun-method').value = 'PUT';
            document.getElementById('f-nama').value = a.nama;
            document.getElementById('f-username').value = a.username;
            document.getElementById('f-email').value = a.email;
            document.getElementById('f-password').required = false;
            document.getElementById('f-password-wrap').classList.add('hidden');
            document.getElementById('f-status-wrap').classList.remove('hidden');
            document.getElementById('f-peran').value = a.peran;
            document.getElementById('f-cabang').value = a.id_cabang || '';
            document.getElementById('f-status').value = a.status;
            toggleCabangSelect();
            openModal('akun-modal');
        }
        function openResetModal(id, uname) {
            document.getElementById('reset-uname').innerText = uname;
            document.getElementById('reset-form').action = `/akun/${id}/reset-password`;
            openModal('reset-modal');
        }
        function confirmDeleteAkun(id, label) {
            document.getElementById('delete-label').innerText = label;
            document.getElementById('delete-form').action = `/akun/${id}`;
            openModal('delete-modal');
        }
    </script>
    @endpush
@endsection
