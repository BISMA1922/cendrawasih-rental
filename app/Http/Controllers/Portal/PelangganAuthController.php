<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PelangganAuthController extends Controller
{
    public function showLogin()
    {
        return view('portal.auth.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('pelanggan')->attempt($kredensial, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('portal.dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        return view('portal.auth.register');
    }

    /**
     * Daftar akun baru.
     * Jika NIK sudah pernah diinput petugas (pelanggan lama tanpa akun) dan nomor teleponnya cocok,
     * data tersebut diaktifkan sebagai akun — riwayat sewanya tetap tersambung.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'nik'           => ['required', 'digits:16'],
            'nama'          => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'telepon'       => ['required', 'string', 'max:20'],
            'email'         => ['required', 'email', 'max:100'],
            'alamat'        => ['required', 'string', 'max:500'],
            'no_sim'        => ['nullable', 'string', 'max:30'],
            'password'      => ['required', 'confirmed', Password::min(8)],
            'setuju'        => ['accepted'],
        ], [
            'setuju.accepted' => 'Anda harus menyetujui syarat & ketentuan sewa.',
        ], [
            'nik' => 'NIK', 'jenis_kelamin' => 'jenis kelamin', 'no_sim' => 'nomor SIM',
        ]);

        $lama = Pelanggan::where('nik', $data['nik'])->first();

        $emailDipakai = Pelanggan::where('email', $data['email'])
            ->when($lama, fn ($q) => $q->where('id', '!=', $lama->id))
            ->exists();
        if ($emailDipakai) {
            throw ValidationException::withMessages(['email' => 'Email ini sudah terdaftar. Silakan masuk.']);
        }

        if ($lama) {
            if ($lama->punya_akun) {
                throw ValidationException::withMessages(['nik' => 'NIK ini sudah memiliki akun. Silakan masuk.']);
            }

            $normal = fn ($t) => preg_replace('/\D/', '', (string) $t);
            if ($normal($lama->telepon) !== $normal($data['telepon'])) {
                throw ValidationException::withMessages([
                    'nik' => 'NIK sudah tercatat dengan nomor telepon lain. Gunakan nomor telepon yang terdaftar atau hubungi petugas kami.',
                ]);
            }

            unset($data['setuju']);
            $lama->update($data);
            $pelanggan = $lama;
        } else {
            unset($data['setuju']);
            $pelanggan = Pelanggan::create($data);
        }

        Auth::guard('pelanggan')->login($pelanggan);
        $request->session()->regenerate();

        return redirect()->intended(route('portal.dashboard'))
            ->with('success', 'Akun berhasil dibuat. Selamat datang, ' . $pelanggan->nama . '!');
    }

    public function logout(Request $request)
    {
        Auth::guard('pelanggan')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
