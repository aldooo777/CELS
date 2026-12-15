<?php

namespace App\Http\Controllers\Kampus;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Support\SimpleXlsx;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function premiumCampus(Request $request): void
    {
        abort_unless($request->user()->campus?->hasPremiumAccess(), 403, 'Fitur rekap dan ekspor tersedia pada Paket Premium.');
    }

    public function index(Request $request)
    {
        $this->premiumCampus($request);
        $campus = $request->user()->campus;
        $base = Application::whereHas('program', fn ($q) => $q->where('campus_id', $campus->id));
        $summary = [
            'total' => (clone $base)->count(),
            'diajukan' => (clone $base)->where('status', Application::STATUS_DIAJUKAN)->count(),
            'diproses' => (clone $base)->where('status', Application::STATUS_DIPROSES)->count(),
            'disetujui' => (clone $base)->where('status', Application::STATUS_DISETUJUI)->count(),
            'ditolak' => (clone $base)->where('status', Application::STATUS_DITOLAK)->count(),
        ];
        $applications = (clone $base)->with(['student.campus', 'program'])->latest()->paginate(20);
        return view('kampus.reports.index', compact('summary', 'applications'));
    }

    public function export(Request $request): StreamedResponse
    {
        $this->premiumCampus($request);
        $campus = $request->user()->campus;
        $items = Application::whereHas('program', fn ($q) => $q->where('campus_id', $campus->id))
            ->with(['student.campus', 'program'])->latest()->get();

        $rows = [[ 'Tanggal Daftar', 'Nama Mahasiswa', 'NIM', 'Program Studi', 'Kampus Mahasiswa', 'Program PDLK', 'Jenis Program', 'Status', 'Email', 'Catatan Admin' ]];
        foreach ($items as $a) {
            $rows[] = [
                $a->created_at?->format('d-m-Y H:i') ?? '-', $a->student?->name ?? '-',
                $a->student?->nim ?? '-', $a->student?->prodi ?? '-', $a->student?->campus?->name ?? '-',
                $a->program?->title ?? '-', $a->program?->typeLabel() ?? '-', $a->statusLabel(),
                $a->student?->email ?? '-', $a->admin_note ?? '-',
            ];
        }
        $filename = 'rekap-pendaftar-cels-'.now()->format('Ymd-His');
        // XLSX tanpa library tambahan jika ekstensi ZIP tersedia; fallback CSV yang bisa dibuka Excel.
        if (class_exists(\ZipArchive::class)) {
            $binary = SimpleXlsx::write($rows, [20, 28, 18, 24, 28, 32, 20, 16, 30, 40], 'Rekap Pendaftar');
            return response()->streamDownload(function () use ($binary) { echo $binary; }, $filename.'.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // BOM agar karakter Indonesia terbaca baik oleh Microsoft Excel.
            fwrite($out, "\xEF\xBB\xBF");
            foreach ($rows as $row) fputcsv($out, $row, ';');
            fclose($out);
        }, $filename.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
