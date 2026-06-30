<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($credentials['login']);
        $user = User::query()
            ->where('email', $login)
            ->orWhere('username', $login)
            ->first();

        if (! $user) {
            return back()->withInput()->with('ticket_error', 'Email atau username tidak ditemukan.');
        }

        $password = $credentials['password'];
        $matches = $user->verifyPassword($password);

        if (! $matches) {
            return back()->withInput()->with('ticket_error', 'Password salah.');
        }

        $request->session()->put([
            'ticket_user_id' => $user->id,
            'ticket_user_name' => $user->nama,
            'ticket_user_level' => $user->level_user,
            'ticket_user_clientid' => $user->clientid,
            'ticket_user_email' => $user->email,
            'ticket_user_phone' => $user->nohp,
            'ticket_user_avatar' => $user->avatar,
            'ticket_user_privilege' => $user->privilege,
        ]);

        return redirect()->route('dashboard')->with('ticket_success', 'Berhasil login ke CorSys Ticket.');
    }

    public function register(Request $request): RedirectResponse
    {
        $payload = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'nohp' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:4', 'same:password_confirm'],
            'password_confirm' => ['required', 'string'],
        ]);

        if (User::where('email', $payload['email'])->exists()) {
            return back()->withInput()->with('ticket_error', 'Email sudah terdaftar.');
        }

        $user = new User();
        $user->userid = $this->generatePrefixedId(User::query(), 'username', 'U', 8);
        $user->nama = $payload['nama'];
        $user->email = $payload['email'];
        $user->nohp = $payload['nohp'] ?? '';
        $user->password = Hash::make($payload['password']);
        $user->clientid = null;
        $user->avatar = '';
        $user->remember_token = Str::random(32);
        $this->applyAudit($user, null, true);
        $user->save();
        $user->syncAuthorization(User::ROLE_CLIENT);

        return redirect()->route('ticket.login')->with('ticket_success', 'Akun berhasil dibuat. Silakan login.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget([
            'ticket_user_id',
            'ticket_user_name',
            'ticket_user_level',
            'ticket_user_clientid',
            'ticket_user_email',
            'ticket_user_phone',
            'ticket_user_avatar',
            'ticket_user_privilege',
        ]);

        return redirect()->route('ticket.login')->with('ticket_success', 'Sesi berhasil ditutup.');
    }

    public function profile(Request $request): View
    {
        return view('profile.edit', [
            'ticketUser' => $this->ticketUser($request),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $this->ticketUser($request);

        $payload = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nohp' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'new_password' => ['nullable', 'string', 'min:4'],
            'password_confirmation' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'max:4096'],
            'remove_avatar' => ['nullable', 'boolean'],
        ]);

        $currentPassword = $payload['password'];
        $matches = $user->verifyPassword($currentPassword);

        if (! $matches) {
            return back()->with('ticket_error', 'Password saat ini salah.');
        }

        $user->nama = $payload['nama'];
        $user->nohp = $payload['nohp'] ?? '';
        $user->email = $payload['email'];

        if (! empty($payload['new_password'])) {
            if (($payload['password_confirmation'] ?? '') !== $payload['new_password']) {
                return back()->with('ticket_error', 'Konfirmasi password baru tidak cocok.');
            }

            $user->password = Hash::make($payload['new_password']);
        }

        if ($request->boolean('remove_avatar')) {
            $user->avatar = '';
        } elseif ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = (string) Str::uuid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('assets/images/avatars'), $filename);
            $user->avatar = asset('assets/images/avatars/'.$filename);
        }

        $this->applyAudit($user, $user);
        $user->save();

        $request->session()->put([
            'ticket_user_name' => $user->nama,
            'ticket_user_email' => $user->email,
            'ticket_user_phone' => $user->nohp,
            'ticket_user_avatar' => $user->avatar,
        ]);

        if (! empty($payload['new_password'])) {
            return redirect()->route('ticket.logout');
        }

        return back()->with('ticket_success', 'Profil berhasil diperbarui.');
    }
}
