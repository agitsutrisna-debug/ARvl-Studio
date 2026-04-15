<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        Todo::markExpiredTasks();

        $todos = Todo::with('user')->latest()->get();

        $userCount     = User::where('role', 'user')->count();
        $todoCount     = Todo::count();
        $doneCount     = Todo::where('status', 'done')->count();
        $pendingCount  = Todo::where('status', 'pending')->count();
        $inProgressCount = Todo::where('status', 'in_progress')->count();

        // Daftar user untuk dropdown assign
        $users = User::where('role', 'user')->orderBy('name')->get();

        return view('admin.dashboard', compact(
            'todos',
            'userCount',
            'todoCount',
            'doneCount',
            'pendingCount',
            'inProgressCount',
            'users'
        ));
    }

    // ── CREATE ──────────────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'     => 'required|exists:users,id',
            'title'       => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'due_date'    => 'nullable|date_format:Y-m-d\TH:i',
            'status'      => 'required|in:pending,in_progress,done,expired',
            'attachment'  => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            $data = array_merge($data, $this->handleUpload($request));
        }

        Todo::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Tugas berhasil ditambahkan.');
    }

    // ── UPDATE ──────────────────────────────────────────────
    public function update(Request $request, Todo $todo)
    {
        $data = $request->validate([
            'user_id'     => 'required|exists:users,id',
            'title'       => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'due_date'    => 'nullable|date_format:Y-m-d\TH:i',
            'status'      => 'required|in:pending,in_progress,done,expired',
            'attachment'  => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            // Hapus file lama jika ada
            if ($todo->attachment) {
                Storage::disk('private')->delete($todo->attachment);
            }
            $data = array_merge($data, $this->handleUpload($request));
        }

        $todo->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Tugas berhasil diperbarui.');
    }

    // ── DELETE ──────────────────────────────────────────────
    public function destroy(Todo $todo)
    {
        if ($todo->attachment) {
            Storage::disk('private')->delete($todo->attachment);
        }

        $todo->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Tugas berhasil dihapus.');
    }

    // ── DOWNLOAD ────────────────────────────────────────────
    public function downloadAttachment(Todo $todo)
    {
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
        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        $ext = strtolower(pathinfo($todo->original_filename ?? $todo->attachment, PATHINFO_EXTENSION));
        $previewable = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];

        if (!in_array($ext, $previewable)) {
            return $this->downloadAttachment($todo);
        }

        $file = Storage::disk('private')->get($todo->attachment);

        return response($file, 200, [
            'Content-Type'        => $todo->file_mime_type ?? 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . ($todo->original_filename ?? 'file') . '"',
        ]);
    }

    // ── HELPER ──────────────────────────────────────────────
    private function handleUpload(Request $request): array
    {
        $file       = $request->file('attachment');
        $hashedName = hash('sha256', Auth::id() . $file->getClientOriginalName() . time())
                    . '.' . $file->getClientOriginalExtension();

        $filePath = $file->storeAs('attachments', $hashedName, 'private');

        return [
            'attachment'       => $filePath,
            'original_filename' => $file->getClientOriginalName(),
            'file_mime_type'   => $file->getClientMimeType(),
            'file_size'        => $file->getSize(),
        ];
    }
}