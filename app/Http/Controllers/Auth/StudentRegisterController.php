<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Campus;
use App\Models\User;
use App\Rules\PersonName;
use App\Rules\StartsWithLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Registrasi mahasiswa (gratis) */
class StudentRegisterController extends Controller
{
    public function create()
    {
        return view('auth.register', [
            // Mahasiswa hanya bisa memilih kampus yang sudah bergabung di CELS
            'campuses' => Campus::joined()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255', new PersonName],
            'nim'       => [
                'required', 'string', 'max:30', 'regex:/^[A-Za-z0-9.\-]+$/',
                Rule::unique('users', 'nim')->where(fn ($query) => $query
                    ->where('campus_id', $request->input('campus_id'))
                    ->where('role', User::ROLE_MAHASISWA)),
            ],
            'prodi'     => ['required', 'string', 'max:255', new StartsWithLetter],
            'campus_id' => ['required', 'exists:campuses,id'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email', 'regex:/\.ac\.id$/i'],
            'password'  => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.regex' => 'Gunakan email kampus yang berakhiran .ac.id.',
            'nim.regex' => 'NIM hanya boleh berisi huruf, angka, titik, dan tanda hubung.',
            'nim.unique' => 'NIM sudah terdaftar pada kampus yang dipilih.',
        ]);

        $campus = Campus::joined()->findOrFail($data['campus_id']);

        $user = User::create([
            ...$data,
            'campus_id' => $campus->id,
            'role'      => User::ROLE_MAHASISWA,
        ]);

        // Tidak ada email verifikasi: akun menunggu diverifikasi admin kampus
        Auth::login($user);

        return redirect()->route('verification.notice')
            ->with('success', 'Registrasi berhasil. Akun Anda sedang menunggu verifikasi admin kampus.');
    }
}
