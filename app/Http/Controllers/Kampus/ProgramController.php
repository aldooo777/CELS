<?php

namespace App\Http\Controllers\Kampus;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Program;
use App\Models\User;
use App\Notifications\CelsActivityNotification;
use Illuminate\Support\Facades\Notification;
use App\Rules\MeaningfulText;
use App\Rules\ProgramTitle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Admin kampus memposting & mengelola program PDLK */
class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $posting = in_array($request->query('posting'), ['terbit', 'draf'], true) ? $request->query('posting') : '';
        $base    = $request->user()->campus->programs();

        $counts = [
            ''       => (clone $base)->count(),
            'terbit' => (clone $base)->whereNotNull('published_at')->count(),
            'draf'   => (clone $base)->whereNull('published_at')->count(),
        ];

        $programs = $base
            ->when($posting === 'terbit', fn ($q) => $q->whereNotNull('published_at'))
            ->when($posting === 'draf', fn ($q) => $q->whereNull('published_at'))
            ->withCount([
                'applications',
                'applications as pending_count'  => fn ($q) => $q->whereIn('status', [Application::STATUS_DIAJUKAN, Application::STATUS_DIPROSES]),
                'applications as approved_count' => fn ($q) => $q->where('status', Application::STATUS_DISETUJUI),
            ])
            ->latest()->paginate(10)->withQueryString();

        return view('kampus.programs.index', compact('programs', 'posting', 'counts'));
    }

    public function create()
    {
        return view('kampus.programs.create', ['program' => new Program(['is_open' => true, 'audience' => 'internal'])]);
    }

    public function store(Request $request)
    {
        $data    = $this->validated($request);
        $publish = $request->input('action') === 'publish';
        if ($publish && ! $this->canPublish($request)) {
            return back()->withInput()->withErrors(['limit' => 'Paket Gratis hanya dapat memiliki maksimal 3 lowongan aktif. Tutup salah satu lowongan atau aktifkan Premium.']);
        }

        $program = $request->user()->campus->programs()->create([
            ...$data,
            'created_by'   => $request->user()->id,
            'published_at' => $publish ? now() : null,
        ]);

        if ($publish) {
            $this->notifyEligibleStudents($program);
        }

        return redirect()->route('kampus.programs.show', $program)->with('success', $publish
            ? 'Program berhasil diposting dan sudah tampil untuk mahasiswa.'
            : 'Program disimpan sebagai draf. Mahasiswa belum bisa melihatnya.');
    }

    public function show(Request $request, Program $program)
    {
        $this->authorizeCampus($request, $program);

        $status = $request->query('status');

        return view('kampus.programs.show', [
            'program'      => $program,
            'status'       => $status,
            'applications' => $program->applications()->with('student.campus')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest()->paginate(20)->withQueryString(),
            'approvedCount' => $program->approvedCount(),
        ]);
    }

    public function edit(Request $request, Program $program)
    {
        $this->authorizeCampus($request, $program);

        return view('kampus.programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $this->authorizeCampus($request, $program);

        $data = $this->validated($request, $program);

        // Kuota tidak boleh diturunkan di bawah jumlah peserta yang sudah disetujui.
        // Pendaftar yang masih diajukan/diproses/ditolak tidak dihitung sebagai peserta diterima.
        $approvedCount = $program->approvedCount();
        if ((int) $data['quota'] < $approvedCount) {
            return back()->withInput()->withErrors([
                'quota' => "Kuota tidak boleh lebih kecil dari jumlah mahasiswa yang sudah disetujui ({$approvedCount} orang).",
            ]);
        }

        $action = $request->input('action');            // publish | draft | null (simpan saja)

        if ($action === 'publish' && ! $program->isPublished() && ! $this->canPublish($request, $program->id)) {
            return back()->withInput()->withErrors(['limit' => 'Paket Gratis hanya dapat memiliki maksimal 3 lowongan aktif. Tutup salah satu lowongan atau aktifkan Premium.']);
        }

        // Cegah bypass batas dengan membuka kembali lowongan yang sebelumnya ditutup/kedaluwarsa.
        $wasActive = $program->isPublished() && $program->is_open && $program->deadline?->endOfDay()->isFuture();
        $willBeActive = $program->isPublished() && ($data['is_open'] ?? false)
            && \Illuminate\Support\Carbon::parse($data['deadline'])->endOfDay()->isFuture();
        if (! $wasActive && $willBeActive && ! $this->canPublish($request, $program->id)) {
            return back()->withInput()->withErrors(['limit' => 'Paket Gratis hanya dapat memiliki maksimal 3 lowongan aktif. Tutup salah satu lowongan atau aktifkan Premium.']);
        }

        if ($action === 'publish' && ! $program->isPublished()) {
            $data['published_at'] = now();
        } elseif ($action === 'draft' && $program->isPublished()) {
            if ($program->applications()->exists()) {
                return back()->withInput()->withErrors(['action' => 'Program yang sudah memiliki pendaftar tidak bisa dijadikan draf. Tutup pendaftarannya saja.']);
            }
            $data['published_at'] = null;
        }

        $wasPublished = $program->isPublished();
        $program->update($data);
        if (! $wasPublished && $program->isPublished()) {
            $this->notifyEligibleStudents($program);
        }

        $message = match (true) {
            $action === 'publish' => 'Program berhasil diposting dan sudah tampil untuk mahasiswa.',
            $action === 'draft'   => 'Program dijadikan draf dan disembunyikan dari mahasiswa.',
            default               => 'Program diperbarui.',
        };

        return redirect()->route('kampus.programs.show', $program)->with('success', $message);
    }

    /** Tombol "Posting sekarang" pada halaman detail draf */
    public function publish(Request $request, Program $program)
    {
        $this->authorizeCampus($request, $program);

        if (! $program->isPublished()) {
            if (! $this->canPublish($request, $program->id)) {
                return back()->withErrors(['limit' => 'Paket Gratis hanya dapat memiliki maksimal 3 lowongan aktif. Tutup salah satu lowongan atau aktifkan Premium.']);
            }
            $program->update(['published_at' => now()]);
            $this->notifyEligibleStudents($program);
        }

        return redirect()->route('kampus.programs.show', $program)->with('success', 'Program berhasil diposting dan sudah tampil untuk mahasiswa.');
    }

    public function destroy(Request $request, Program $program)
    {
        $this->authorizeCampus($request, $program);

        if ($program->applications()->exists()) {
            // Program yang sudah punya pendaftar hanya ditutup, tidak dihapus
            $program->update(['is_open' => false]);

            return redirect()->route('kampus.programs.index')->with('success', 'Program sudah memiliki pendaftar, sehingga hanya ditutup.');
        }

        $program->delete();

        return redirect()->route('kampus.programs.index')->with('success', 'Program dihapus.');
    }



    /** Kirim informasi program baru hanya kepada mahasiswa yang memenuhi sasaran program. */
    private function notifyEligibleStudents(Program $program): void
    {
        $students = User::query()
            ->where('role', User::ROLE_MAHASISWA)
            ->whereNotNull('email_verified_at')
            ->when($program->audience !== 'semua', fn ($query) => $query->where('campus_id', $program->campus_id))
            ->get();

        Notification::send($students, new CelsActivityNotification(
            'Program baru tersedia',
            'Program '.$program->title.' dari '.$program->campus->name.' telah dipublikasikan.',
            route('mahasiswa.programs.show', $program, false),
            'bi-megaphone',
            'info',
        ));
    }

    /** Maksimal tiga lowongan yang sudah terbit, dibuka, dan belum melewati deadline. */
    private function canPublish(Request $request, ?int $exceptProgramId = null): bool
    {
        return $request->user()->campus->canPublishMorePrograms($exceptProgramId);
    }

    private function validated(Request $request, ?Program $program = null): array
    {
        $data = $request->validate([
            'title'        => ['required', 'string', 'max:255', new ProgramTitle],
            'type'         => ['required', Rule::in(array_keys(Program::TYPES))],
            'description'  => ['required', 'string', 'max:5000', new MeaningfulText(10)],
            'quota'        => ['required', 'integer', 'min:1', 'max:10000'],
            // Saat membuat program baru, deadline tidak boleh di masa lalu
            'deadline'     => array_filter(['required', 'date', $program ? null : 'after_or_equal:today']),
            'requirements' => ['required', 'string', 'max:3000', new MeaningfulText(5)],
            'partner_info' => ['nullable', 'string', 'max:2000'],
            'audience'     => ['required', Rule::in(array_keys(Program::AUDIENCES))],
            'action'       => ['nullable', Rule::in(['publish', 'draft'])],
        ]);

        unset($data['action']);

        $data['is_open'] = $request->boolean('is_open');

        return $data;
    }

    private function authorizeCampus(Request $request, Program $program): void
    {
        abort_unless($program->campus_id === $request->user()->campus_id, 403);
    }
}
