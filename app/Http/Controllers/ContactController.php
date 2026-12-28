<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
            'website' => ['nullable', 'size:0'],
        ]);

        unset($data['website']);
        ContactMessage::create($data);

        return redirect()->to('/#kontak')->with('success', 'Terima kasih, pesan Anda sudah terkirim.');
    }
}
