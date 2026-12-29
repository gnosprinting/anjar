<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
            'website' => ['nullable', 'size:0'],
        ], [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please write a short message.',
            'message.min' => 'Your message must be at least :min characters.',
        ]);

        if ($validator->fails()) {
            return redirect()->to('/#kontak')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        unset($data['website']);
        ContactMessage::create($data);

        return redirect()->to('/#kontak')->with('success', 'Thank you! Your message has been sent.');
    }
}
