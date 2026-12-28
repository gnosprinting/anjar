<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        return view('admin.messages.index', ['messages' => ContactMessage::query()->latest()->paginate(15)]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        $contactMessage->update(['read_at' => now()]);

        return view('admin.messages.show', ['message' => $contactMessage]);
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return to_route('admin.messages.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
