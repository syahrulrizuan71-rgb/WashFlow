<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan {{ strtoupper($type) }} - WASHFLOW</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-washflow.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; }
            .page-break { page-break-after: always; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 p-6 min-h-screen">

    <!-- Action Bar (Hidden when printing) -->
    <div class="no-print max-w-4xl mx-auto mb-6 flex items-center justify-between bg-slate-900 text-white p-4 rounded-2xl shadow-xl">
        <div>
            <h3 class="font-bold text-sm text-amber-400">Mode Pratinjau Dokumen Cetak</h3>
            <p class="text-xs text-slate-400">Klik tombol di samping untuk mencetak langsung atau simpan sebagai PDF.</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.history.back()" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold">
                Kembali
            </button>
            <button onclick="window.print()" class="px-4 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold shadow-lg shadow-amber-500/20">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- DOCUMENT SHEET -->
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-200 text-slate-900 space-y-6">

        <!-- KOP SURAT / HEADER RESMI -->
        <div class="flex items-center justify-between border-b-2 border-slate-900 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 p-1.5 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/logo-washflow.png') }}" alt="WashFlow Logo" class="w-full h-full object-contain">
                </div>
                <div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-wider font-['Outfit']">WASH<span class="text-amber-500">FLOW</span></h1>
                    <p class="text-xs text-slate-600 font-medium">Sistem Informasi Manajemen Layanan Cucian Kendaraan Motor & Mobil</p>
                    <p class="text-[11px] text-slate-500">Jl. Otista Raya No. 88, Jakarta Timur | Telp/WA: +62 812-3456-7890</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Dokumen Laporan</div>
                <div class="text-base font-black text-slate-900 uppercase mt-0.5">LAPORAN {{ strtoupper($type) }}</div>
                <div class="text-xs text-slate-600 mt-1">
                    Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</strong>
                </div>
            </div>
        </div>

        <!-- ISI LAPORAN BERDASARKAN TIPE -->
        @if($type === 'revenue' || $type === 'transaction')
            <!-- Ringkasan Finansial -->
            <div class="grid grid-cols-4 gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs">
                <div>
                    <span class="text-slate-500 block text-[10px] uppercase font-bold">Total Transaksi</span>
                    <strong class="text-sm font-bold text-slate-900">{{ $reportData['count'] }} Invoice</strong>
                </div>
                <div>
                    <span class="text-slate-500 block text-[10px] uppercase font-bold">Pembayaran Tunai</span>
                    <strong class="text-sm font-bold text-slate-900">Rp {{ number_format($reportData['total_cash'], 0, ',', '.') }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block text-[10px] uppercase font-bold">QRIS & Transfer</span>
                    <strong class="text-sm font-bold text-slate-900">Rp {{ number_format($reportData['total_qris'] + $reportData['total_transfer'], 0, ',', '.') }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block text-[10px] uppercase font-bold text-amber-600">Total Omset Bersih</span>
                    <strong class="text-base font-black text-amber-600">Rp {{ number_format($reportData['total_grand'], 0, ',', '.') }}</strong>
                </div>
            </div>

            <!-- Tabel Transaksi -->
            <table class="w-full text-left text-xs border border-slate-200">
                <thead class="bg-slate-100 text-slate-700 uppercase text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-2 px-3">No</th>
                        <th class="py-2 px-3">No. Invoice</th>
                        <th class="py-2 px-3">Tanggal</th>
                        <th class="py-2 px-3">Customer / Kendaraan</th>
                        <th class="py-2 px-3">Metode</th>
                        <th class="py-2 px-3 text-right">Total (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($reportData['transactions'] as $idx => $trx)
                        <tr>
                            <td class="py-2 px-3 text-slate-500 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-2 px-3 font-mono font-bold">{{ $trx->invoice_number }}</td>
                            <td class="py-2 px-3 text-slate-600">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-2 px-3">
                                <div class="font-semibold">{{ $trx->customer->name ?? 'Walk-In' }}</div>
                                <div class="text-[10px] text-slate-500">{{ $trx->vehicle->plate_number ?? '-' }}</div>
                            </td>
                            <td class="py-2 px-3 font-semibold text-slate-700">{{ $trx->payment_method }}</td>
                            <td class="py-2 px-3 text-right font-mono font-bold">{{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @elseif($type === 'service')
            <table class="w-full text-left text-xs border border-slate-200">
                <thead class="bg-slate-100 text-slate-700 uppercase text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-2 px-3">No</th>
                        <th class="py-2 px-3">Nama Layanan / Paket Cuci</th>
                        <th class="py-2 px-3">Tipe Item</th>
                        <th class="py-2 px-3 text-center">Volume Terjual</th>
                        <th class="py-2 px-3 text-right">Total Pendapatan (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($reportData['services'] as $idx => $svc)
                        <tr>
                            <td class="py-2 px-3 text-slate-500 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-2 px-3 font-bold">{{ $svc->item_name }}</td>
                            <td class="py-2 px-3 text-slate-600">{{ $svc->item_type }}</td>
                            <td class="py-2 px-3 text-center font-mono font-bold">{{ $svc->total_qty }}x</td>
                            <td class="py-2 px-3 text-right font-mono font-bold">{{ number_format($svc->total_revenue, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- TANDA TANGAN / OTORISASI -->
        <div class="pt-8 flex items-end justify-between text-xs text-slate-700">
            <div>
                <p class="text-[10px] text-slate-500">Dicetak otomatis oleh Sistem WASHFLOW</p>
                <p class="text-[10px] text-slate-500">Waktu cetak: {{ now()->isoFormat('D MMMM Y, HH:mm') }} WIB</p>
            </div>

            <div class="text-center w-48 space-y-12">
                <div>
                    <p class="font-medium text-slate-600">Mengetahui & Menyetujui,</p>
                    <p class="font-bold text-slate-900">Owner / Direktur Operasional</p>
                </div>
                <div class="border-t border-slate-900 pt-1">
                    <p class="font-bold text-slate-900">Bpk. Hendra Pratama</p>
                    <p class="text-[10px] text-slate-500">Owner WashFlow Indonesia</p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
