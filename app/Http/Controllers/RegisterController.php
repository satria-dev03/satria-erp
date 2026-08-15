<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School; // Sesuaikan dengan nama Model Sekolah Anda
use App\Models\User;   // Sesuaikan dengan nama Model User Anda
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegisterSuccessMail;
use Illuminate\Support\Str;
class RegisterController extends Controller
{
    public function index()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
    'npsn'           => 'required|string|max:10',
    'nama_sekolah'   => 'required|string|max:255',
    'jenjang'        => 'required|string',
    'status_sekolah' => 'required|string',
    'provinsi'       => 'required|string',
    'kabupaten'      => 'required|string',
    'kecamatan'      => 'required|string', // Ubah dari kelurahan ke kecamatan
    'nama_lengkap'   => 'required|string|max:255',
    'jabatan'        => 'required|string',
    'email'          => 'required|email|unique:users,email',
    'no_hp'          => 'required|string|max:20',
    'kode_referral'  => 'nullable|string|max:50',
]);

        // 2. Simpan ke Database Menggunakan DB Transaction
        DB::beginTransaction();

        try {
            // A. Simpan Data Sekolah Baru (Aktifkan kembali)
            $school = School::create([
                'npsn'           => $request->npsn,
                'nama_sekolah'   => $request->nama_sekolah,
                'jenjang'        => $request->jenjang,
                'status_sekolah' => $request->status_sekolah,
                'provinsi'       => $request->provinsi,
                'kabupaten'      => $request->kabupaten,
                'kecamatan'      => $request->kecamatan, // Sesuaikan dengan form
            ]);

            // B. Simpan User Penanggung Jawab & Tautkan ke Sekolah
            $defaultPassword = $request->filled('password') ? $request->password : Str::random(10);

            $user = User::create([
                'school_id' => $school->id, // <-- TAMBAHKAN BARIS INI
                'name'      => $request->nama_lengkap,
                'email'     => $request->email,
                'password'  => Hash::make($defaultPassword),
                'role'      => 'admin_sekolah',
            ]);

        Mail::to($user->email)->send(new RegisterSuccessMail($user, $defaultPassword));

            DB::commit();

            return redirect()->back()->with('success', 'Pendaftaran sekolah berhasil! Silakan periksa email Anda untuk informasi login.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mendaftar: ' . $e->getMessage())->withInput();
        }
    }
}