<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $query = ContactMessage::latest('created_at');
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $messages = $query->paginate(12)->withQueryString();

        return view('admin.messages.index', compact('messages'));
    }

    public function updateStatus(Request $request, ContactMessage $message): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:unread,read,replied'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $message->update([
            'status' => $data['status'],
            'admin_notes' => $data['admin_notes'] ?? $message->admin_notes,
            'read_at' => $message->read_at ?? now(),
        ]);

        ActivityLogger::log('message.update', "Memperbarui status pesan dari {$message->sender_name}", $message);

        return back()->with('success', 'Status pesan kontak diperbarui.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('success', 'Pesan kontak berhasil dihapus.');
    }
}
