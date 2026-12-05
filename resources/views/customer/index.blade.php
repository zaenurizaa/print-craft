@extends('layouts.app')
@section('title', 'Pelanggan')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">CRM</p>
        <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight">Pelanggan</h1>
    </div>
    <button type="button" onclick="openCustomerModal()"
            class="inline-flex items-center gap-1.5 h-9 px-5 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9]
                   text-white text-[13px] font-semibold shadow-md shadow-violet-500/25 transition-all shrink-0">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Tambah pelanggan
    </button>
</div>

{{-- Search --}}
<div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm mb-4 px-4 py-3 animate-slide-up">
    <form action="{{ route('customer.index') }}" method="GET"
          class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-full px-4 h-9 w-full sm:w-80
                 focus-within:bg-white focus-within:border-[#7c3aed] focus-within:ring-2 focus-within:ring-violet-500/15 transition-all">
        <svg class="text-gray-400 shrink-0" width="13" height="13" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
        </svg>
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau nomor WhatsApp…"
               class="bg-transparent text-[13px] text-gray-700 placeholder-gray-400 focus:outline-none w-full">
    </form>
</div>

{{-- Tabel --}}
<div class="bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up stagger-1">
    @if($customers->isEmpty())
        <div class="py-16 text-center text-[13px] text-gray-400">
            {{ $q ? 'Pelanggan tidak ditemukan.' : 'Belum ada data pelanggan.' }}
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Pelanggan</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">WhatsApp &amp; email</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Alamat</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Kategori</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Order</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($customers as $c)
                        @php
                            $avColors=['#7c3aed','#2563eb','#059669','#d97706','#dc2626','#0891b2'];
                            $avBg=$avColors[$c->id_customer%count($avColors)];
                            $words=explode(' ',$c->nama);
                            $av=strtoupper(substr($words[0],0,1).(isset($words[1])?substr($words[1],0,1):''));
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full text-white text-[11px] font-bold
                                                flex items-center justify-center shrink-0 select-none"
                                         style="background:{{ $avBg }}">{{ $av }}</div>
                                    <span class="text-[13px] font-semibold text-gray-900">{{ $c->nama }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-mono text-[12px] font-semibold text-gray-900 tabular-nums">{{ $c->no_whatsapp }}</div>
                                <div class="text-[11px] text-gray-400">{{ $c->email ?? '—' }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-[12px] text-gray-500 max-w-xs truncate">{{ $c->alamat ?? '—' }}</td>
                            <td class="px-5 py-3.5">
                                @if($c->isMember())
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-violet-50 text-[#7c3aed] text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#7c3aed]"></span>Member
                                    </span>
                                @else
                                    <span class="text-[12px] text-gray-400">Non-Member</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-mono text-[12px] font-semibold text-gray-700 tabular-nums">
                                {{ $c->pesanan_count }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button type="button" onclick='editCustomer(@json($c))'
                                            class="h-7 px-3 rounded-xl bg-violet-50 text-[#7c3aed] text-[12px] font-semibold
                                                   hover:bg-violet-100 transition-colors">
                                        Ubah
                                    </button>
                                    <form action="{{ route('customer.destroy', $c->id_customer) }}" method="POST"
                                          class="inline" onsubmit="return confirm('Hapus pelanggan ini?')">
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
        <div class="px-5 py-3.5 border-t border-gray-100 text-[13px]">{{ $customers->links() }}</div>
    @endif
</div>

{{-- Modal tambah/ubah --}}
<div id="customer-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl animate-slide-up">
        <h3 id="cust-modal-title" class="font-bold text-[16px] text-gray-900 mb-5">Tambah pelanggan</h3>
        <form id="cust-form" action="{{ route('customer.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" id="cust-method" name="_method" value="POST">
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Nama pelanggan</label>
                <input id="cu-nama" name="nama" type="text" required
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-all">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Nomor WhatsApp</label>
                <input id="cu-wa" name="no_whatsapp" type="text" required placeholder="081234567890"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-all">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Email</label>
                <input id="cu-email" name="email" type="email"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Alamat</label>
                <textarea id="cu-alamat" name="alamat" rows="2"
                          class="w-full px-3.5 py-2.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                                 focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all resize-none"></textarea>
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Kategori</label>
                <select id="cu-kat" name="kategori"
                        class="w-full h-10 px-3 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-700
                               focus:outline-none focus:bg-white focus:border-[#7c3aed] transition-all">
                    <option value="Non-Member">Non-Member</option>
                    <option value="Member">Member (diskon otomatis)</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeCustomerModal()"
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

@push('scripts')
<script>
function openCustomerModal() {
    document.getElementById('cust-modal-title').innerText = 'Tambah pelanggan';
    document.getElementById('cust-form').action = "{{ route('customer.store') }}";
    document.getElementById('cust-method').value = 'POST';
    ['cu-nama','cu-wa','cu-email','cu-alamat'].forEach(id=>document.getElementById(id).value='');
    document.getElementById('cu-kat').value = 'Non-Member';
    const m=document.getElementById('customer-modal'); m.classList.remove('hidden'); m.classList.add('flex');
}
function closeCustomerModal() {
    const m=document.getElementById('customer-modal'); m.classList.add('hidden'); m.classList.remove('flex');
}
function editCustomer(c) {
    document.getElementById('cust-modal-title').innerText = 'Ubah data pelanggan';
    document.getElementById('cust-form').action = `/customer/${c.id_customer}`;
    document.getElementById('cust-method').value = 'PUT';
    document.getElementById('cu-nama').value = c.nama;
    document.getElementById('cu-wa').value = c.no_whatsapp;
    document.getElementById('cu-email').value = c.email||'';
    document.getElementById('cu-alamat').value = c.alamat||'';
    document.getElementById('cu-kat').value = c.kategori;
    const m=document.getElementById('customer-modal'); m.classList.remove('hidden'); m.classList.add('flex');
}
</script>
@endpush
@endsection
