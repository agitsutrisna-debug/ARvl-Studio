<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TodoController extends Controller
{
    public function index()
    {
        Todo::markExpiredTasks();

        // User hanya melihat tugas yang di-assign ke dia
        $todos = Todo::where('user_id', Auth::id())->latest()->get();

        return view('user.dashboard', [
            'todos'    => $todos,
            'editTodo' => null,
        ]);
    }

    // ── UPDATE (status + lampiran saja) ─────────────────────
    public function update(Request $request, Todo $todo)
    {
        $this->authorizeTodo($todo);

        // Pastikan tugas masih bisa diubah
        if (!$todo->isEditable()) {
            return redirect()->route('dashboard')
                ->with('error', 'Tugas ini tidak bisa diubah.');
        }

        $data = $request->validate([
            'status'     => 'required|in:pending,in_progress,done',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            // Hapus lampiran lama
            if ($todo->attachment) {
                Storage::disk('private')->delete($todo->attachment);
            }

            $file       = $request->file('attachment');
            $hashedName = hash('sha256', Auth::id() . $file->getClientOriginalName() . time())
                        . '.' . $file->getClientOriginalExtension();

            $filePath = $file->storeAs('attachments', $hashedName, 'private');

            $data['attachment']        = $filePath;
            $data['original_filename'] = $file->getClientOriginalName();
            $data['file_mime_type']    = $file->getClientMimeType();
            $data['file_size']         = $file->getSize();
        }

        $todo->update($data);

        return redirect()->route('dashboard')->with('success', 'Status tugas berhasil diperbarui.');
    }

    // ── DOWNLOAD ────────────────────────────────────────────
    public function downloadAttachment(Todo $todo)
    {
        $this->authorizeTodo($todo);

        if ($todo->status !== 'done') {
            abort(403, 'File hanya bisa didownload ketika tugas sudah selesai.');
        }

        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        $path = Storage::disk('private')->path($todo->attachment);

        return response()->download(
            $path,
            $todo->original_filename ?? 'attachment',
            ['Content-Type' => $todo->file_mime_type ?? 'application/octet-stream']
        );
    }

    // ── PREVIEW ─────────────────────────────────────────────
    public function previewAttachment(Todo $todo)
    {
        $this->authorizeTodo($todo);

        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        $path = Storage::disk('private')->path($todo->attachment);
        $mime = $todo->file_mime_type ?? mime_content_type($path);
        $file = Storage::disk('private')->get($todo->attachment);

        return response($file, 200, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . ($todo->original_filename ?? 'file') . '"',
        ]);
    }

    // ── HELPER ──────────────────────────────────────────────
    protected function authorizeTodo(Todo $todo)
    {
        // User hanya boleh akses tugas miliknya
        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }
    }
}