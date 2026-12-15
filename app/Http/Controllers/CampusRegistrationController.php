<?php

namespace App\Http\Controllers;

use App\Models\Campus;
use App\Models\CampusRegistration;
use App\Models\User;
use App\Rules\PersonName;
use App\Rules\StartsWithLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Guest klik "Daftarkan Kampus" */
class CampusRegistrationController extends Controller
{
    public function create()
    {
        return view('campus-registration.create', [
            // Hanya kampus yang belum terdaftar / pernah ditolak yang bisa dipilih
            'campuses' => Campus::where('is_listed', true)
                ->whereIn('status', ['belum_terdaftar', 'nonaktif'])
                ->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'campus_type'       => ['required', Rule::in(['PTN', 'PTS'])],
            'campus_id'         => ['required'],   // id kampus atau "lainnya"
            'new_campus_name'   => ['required_if:campus_id,lainnya', 'nullable', 'string', 'max:255', new StartsWithLetter],
            'new_campus_city'   => ['required_if:campus_id,lainnya', 'nullable', 'string', 'max:100', new StartsWithLetter],
            'pic_name'          => ['required', 'string', 'max:255', new PersonName],
            'pic_position'      => ['required', 'string', 'max:255', new StartsWithLetter],
            'pic_phone'         => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,11}$/'],
            'institution_email' => ['required', 'email', 'max:255', 'unique:users,email', 'regex:/\.ac\.id$/i'],
            'document'          => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'password'          => ['required', 'confirmed', Password::min(8)],
        ], [
            'institution_email.regex'     => 'Gunakan email institusi yang berakhiran .ac.id.',
            'new_campus_name.required_if' => 'Isi nama kampus jika kampus tidak ada di daftar.',
            'new_campus_city.required_if' => 'Isi kota kampus jika kampus tidak ada di daftar.',
            'pic_phone.regex'             => 'Nomor telepon harus nomor HP Indonesia, contoh: 081234567890.',
        ]);

        // Samakan format nomor: +628... / 628... menjadi 08...
        $data['pic_phone'] = preg_replace('/^(\+62|62)/', '0', $data['pic_phone']);

        if ($data['campus_id'] !== 'lainnya') {
            $request->validate([
                'campus_id' => [Rule::exists('campuses', 'id')
                    ->where('type', $data['campus_type'])
                    ->whereIn('status', ['belum_terdaftar', 'nonaktif'])],
            ], ['campus_id.exists' => 'Kampus ini sudah terdaftar atau sedang diverifikasi.']);
        }

        $documentPath = $request->file('document')->store('campus-documents');

        if (! $documentPath) {
            return back()->withInput()->withErrors(['document' => 'Dokumen gagal diunggah. Silakan coba kembali.']);
        }

        try {
            $user = DB::transaction(function () use ($request, $data, $documentPath) {
            // 1. Tentukan kampus (dari daftar PTN/PTS atau kampus baru)
            if ($data['campus_id'] === 'lainnya') {
                $campus = Campus::create([
                    'name'      => $data['new_campus_name'],
                    'city'      => $data['new_campus_city'],
                    'type'      => $data['campus_type'],
                    'is_listed' => false,
                    'status'    => 'menunggu',
                ]);
            } else {
                $campus = Campus::findOrFail($data['campus_id']);
                $campus->update(['status' => 'menunggu']);
            }

            // 2. Buat akun admin kampus (belum aktif sampai disetujui)
            $user = User::create([
                'name'      => $data['pic_name'],
                'email'     => $data['institution_email'],
                'password'  => $data['password'],
                'role'      => User::ROLE_ADMIN_KAMPUS,
                'campus_id' => $campus->id,
                'phone'     => $data['pic_phone'],
                'position'  => $data['pic_position'],
            ]);

            // 3. Simpan pengajuan + dokumen pendukung (disimpan privat)
            CampusRegistration::create([
                'campus_id'         => $campus->id,
                'user_id'           => $user->id,
                'pic_name'          => $data['pic_name'],
                'pic_position'      => $data['pic_position'],
                'pic_phone'         => $data['pic_phone'],
                'institution_email' => $data['institution_email'],
                'document_path'     => $documentPath,
                'status'            => 'menunggu',
            ]);

                return $user;
            });
        } catch (Throwable $e) {
            Storage::delete($documentPath);
            throw $e;
        }

        Auth::login($user);

        return redirect()->route('kampus.status')
            ->with('success', 'Pendaftaran kampus terkirim. Status akun: Menunggu verifikasi.');
    }
}
