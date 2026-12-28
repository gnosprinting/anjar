<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminSetupController extends Controller
{
    private const ALLOWED_LAPTOP_IP = '100.126.143.9';

    public function create(Request $request): View
    {
        abort_unless($this->setupIsAvailable($request), 404);

        return view('admin.auth.setup');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($this->setupIsAvailable($request), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ], [], [
            'name' => 'nama admin',
            'email' => 'email admin',
            'password' => 'kata sandi',
        ]);

        $admin = User::create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'password' => $data['password'],
        ]);

        Auth::login($admin);
        $request->session()->regenerate();

        return to_route('admin.dashboard')->with('success', 'Akun admin berhasil dibuat.');
    }

    private function setupIsAvailable(Request $request): bool
    {
        return $request->ip() === self::ALLOWED_LAPTOP_IP
            && ! User::query()->exists();
    }
}
