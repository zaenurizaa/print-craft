<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Invoice;
use App\Models\PengirimanInvoice;
use App\Models\Pesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class InvoiceWopController extends Controller
{
    public function invoiceIndex(Request $request): View
    {
        $user = $request->user();
        $isOwner = $user->isOwner();

        $query = Pesanan::with(['customer', 'cabang', 'bahan', 'ukuran', 'invoice.pengiriman']);

        if (! $isOwner) {
            $query->where('id_cabang', $user->id_cabang);
        } elseif ($request->filled('cabang')) {
            $query->where('id_cabang', $request->integer('cabang'));
        }

        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->string('status_pembayaran'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pesanan', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($cq) => $cq->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('invoice', fn ($iq) => $iq->where('nomor_invoice', 'like', "%{$search}%"));
            });
        }

        $pesananList = $query->orderByDesc('id_pesanan')->paginate(25)->withQueryString();
        $cabangs = $isOwner ? Cabang::orderBy('nama_cabang')->get() : collect();

        return view('invoice.index', compact('pesananList', 'cabangs', 'isOwner'));
    }

    public function previewInvoice(Request $request, int $idPesanan)
    {
        $resolved = $this->resolvePesananAndInvoice($request, $idPesanan);
        if ($resolved instanceof RedirectResponse) {
            return $resolved;
        }
        [$pesanan, $invoice] = $resolved;

        return view('invoice.preview', compact('pesanan', 'invoice'));
    }

    public function downloadInvoicePdf(Request $request, int $idPesanan): Response
    {
        $resolved = $this->resolvePesananAndInvoice($request, $idPesanan);
        if ($resolved instanceof RedirectResponse) {
            return $resolved;
        }
        [$pesanan, $invoice] = $resolved;

        $pdf = Pdf::loadView('invoice.pdf', compact('pesanan', 'invoice'))
            ->setPaper('a4', 'portrait');

        return $pdf->download($invoice->nomor_invoice . '.pdf');
    }

    public function kirimInvoice(Request $request, int $idInvoice): RedirectResponse
    {
        $user = $request->user();
        $invoice = Invoice::with('pesanan.customer')->findOrFail($idInvoice);

        if (! $user->isOwner() && (int) $invoice->pesanan->id_cabang !== (int) $user->id_cabang) {
            abort(403, 'Anda tidak memiliki akses ke invoice cabang lain.');
        }

        $validated = $request->validate([
            'channel' => ['required', 'in:WhatsApp,Email'],
            'tujuan' => ['required', 'string', 'max:100'],
        ]);

        $statusKirim = 'Gagal';
        $pesanHasil = '';

        // Timeout 10 detik untuk gateway eksternal + fallback PDF manual sesuai spesifikasi RPL
        try {
            $gatewayUrl = $validated['channel'] === 'WhatsApp'
                ? config('services.whatsapp.url')
                : config('services.email_api.url');

            if ($gatewayUrl) {
                $response = Http::timeout(10)->post($gatewayUrl, [
                    'tujuan' => $validated['tujuan'],
                    'nomor_invoice' => $invoice->nomor_invoice,
                    'nomor_pesanan' => $invoice->pesanan->nomor_pesanan,
                    'total_harga' => $invoice->pesanan->total_harga,
                    'sisa_piutang' => $invoice->pesanan->sisa_piutang,
                ]);

                if ($response->successful()) {
                    $statusKirim = 'Terkirim';
                    $pesanHasil = "Invoice {$invoice->nomor_invoice} berhasil dikirim via {$validated['channel']} ke {$validated['tujuan']}.";
                } else {
                    $pesanHasil = "Gateway {$validated['channel']} merespons error ({$response->status()}). Gunakan tombol Unduh PDF sebagai fallback manual.";
                }
            } else {
                $pesanHasil = "Gateway {$validated['channel']} belum dikonfigurasi (timeout batas 10 detik). Pengiriman dicatat sebagai Gagal — silakan unduh PDF untuk kirim manual.";
            }
        } catch (\Throwable $e) {
            $pesanHasil = "Koneksi {$validated['channel']} timeout/gagal (>10 detik). Silakan unduh PDF untuk kirim manual.";
        }

        PengirimanInvoice::create([
            'id_invoice' => $invoice->id_invoice,
            'channel' => $validated['channel'],
            'tujuan' => $validated['tujuan'],
            'status_kirim' => $statusKirim,
            'waktu_kirim' => now(),
        ]);

        return back()->with($statusKirim === 'Terkirim' ? 'success' : 'error', $pesanHasil);
    }

    public function wopIndex(Request $request): View
    {
        $user = $request->user();
        $isOwner = $user->isOwner();

        $query = Pesanan::with(['customer', 'cabang', 'bahan', 'ukuran', 'jenisSablon', 'pengadaanKaos']);

        if (! $isOwner) {
            $query->where('id_cabang', $user->id_cabang);
        } elseif ($request->filled('cabang')) {
            $query->where('id_cabang', $request->integer('cabang'));
        }

        if ($request->filled('status')) {
            $query->where('status_pesanan', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pesanan', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($cq) => $cq->where('nama', 'like', "%{$search}%"));
            });
        }

        $pesananList = $query->orderBy('deadline')->paginate(25)->withQueryString();
        $cabangs = $isOwner ? Cabang::orderBy('nama_cabang')->get() : collect();

        return view('wop.index', compact('pesananList', 'cabangs', 'isOwner'));
    }

    public function previewWop(Request $request, int $idPesanan): View
    {
        $pesanan = $this->resolvePesananForWop($request, $idPesanan);
        $nomorWop = str_replace('ORD-', 'WOP-', $pesanan->nomor_pesanan);

        return view('wop.preview', compact('pesanan', 'nomorWop'));
    }

    public function downloadWopPdf(Request $request, int $idPesanan): Response
    {
        $pesanan = $this->resolvePesananForWop($request, $idPesanan);
        $nomorWop = str_replace('ORD-', 'WOP-', $pesanan->nomor_pesanan);

        $pdf = Pdf::loadView('wop.pdf', compact('pesanan', 'nomorWop'))
            ->setPaper('a4', 'portrait');

        return $pdf->download($nomorWop . '.pdf');
    }

    private function resolvePesananAndInvoice(Request $request, int $idPesanan): array|RedirectResponse
    {
        $user = $request->user();
        $pesanan = Pesanan::with([
            'customer',
            'cabang',
            'bahan',
            'ukuran',
            'jenisSablon',
            'pembayaran',
            'invoice.pengiriman',
        ])->findOrFail($idPesanan);

        if (! $user->isOwner() && (int) $pesanan->id_cabang !== (int) $user->id_cabang) {
            abort(403, 'Anda tidak memiliki akses ke pesanan cabang lain.');
        }

        // SRS PC-005: invoice hanya dibuat bila data customer lengkap (nomor WhatsApp & email wajib terisi)
        if (blank($pesanan->customer->no_whatsapp) || blank($pesanan->customer->email)) {
            return redirect()
                ->route('customer.index', ['q' => $pesanan->customer->nama])
                ->with('error', 'Data customer belum lengkap (nomor WhatsApp / email kosong). Lengkapi dulu sebelum membuat invoice.');
        }

        $invoice = DB::transaction(function () use ($pesanan) {
            $existing = Invoice::where('id_pesanan', $pesanan->id_pesanan)->lockForUpdate()->first();
            if ($existing) {
                return $existing;
            }

            return Invoice::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'nomor_invoice' => Invoice::generateNomorInvoice(),
                'tanggal_invoice' => now()->toDateString(),
            ]);
        });
        $invoice->load('pengiriman');

        return [$pesanan, $invoice];
    }

    private function resolvePesananForWop(Request $request, int $idPesanan): Pesanan
    {
        $user = $request->user();
        $pesanan = Pesanan::with([
            'customer',
            'cabang',
            'bahan',
            'ukuran',
            'jenisSablon',
            'pengadaanKaos',
        ])->findOrFail($idPesanan);

        if (! $user->isOwner() && (int) $pesanan->id_cabang !== (int) $user->id_cabang) {
            abort(403, 'Anda tidak memiliki akses ke WOP cabang lain.');
        }

        return $pesanan;
    }
}
