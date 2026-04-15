<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TodoController extends Controller
{
    public function index()
    {
        Todo::markExpiredTasks();

        $todos = Todo::where('user_id', Auth::id())->get();

        $todoCount = $todos->count();
        $pendingCount = $todos->filter(function ($todo) {
            return $todo->status === 'pending' && !$todo->isExpired();
        })->count();
        $inProgressCount = $todos->filter(function ($todo) {
            return $todo->status === 'in_progress' && !$todo->isExpired();
        })->count();
        $doneCount = $todos->where('status', 'done')->count();
        $expiredCount = $todos->filter(function ($todo) {
            return $todo->status === 'expired' || $todo->isExpired();
        })->count();

        return view('user.dashboard', compact(
            'todoCount',
            'pendingCount',
            'inProgressCount',
            'doneCount',
            'expiredCount'
        ));
    }

    public function todos()
    {
        Todo::markExpiredTasks();
        
        // Ambil todo milik user login
        $todos = Todo::where('user_id', Auth::id())->latest()->get();

        return view('user.todos', [
            'todos' => $todos,
            'editTodo' => null,
        ]);
    }

    public function store(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'due_date' => 'nullable|date_format:Y-m-d\TH:i',
            'status' => 'required|in:pending,in_progress,done,expired',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
        ]);

        // Upload file jika ada
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            // Simpan metadata file
            $hashedName = hash('sha256', Auth::id() . $file->getClientOriginalName() . time()) 
                        . '.' . $file->getClientOriginalExtension();

            $filePath = $file->storeAs('attachments', $hashedName, 'private');
            
            $data['attachment'] = $filePath;
            $data['original_filename'] = $file->getClientOriginalName();
            $data['file_mime_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        // Simpan todo
        Todo::create(array_merge($data, [
            'user_id' => Auth::id(),
        ]));

        return redirect()->route('user.todos')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Todo $todo)
    {
        // Validasi akses user
        $this->authorizeTodo($todo);

        $todos = Todo::where('user_id', Auth::id())->latest()->get();

        return view('user.todos', [
            'todos' => $todos,
            'editTodo' => $todo,
        ]);
    }

    public function update(Request $request, Todo $todo)
    {
        // Validasi akses
        $this->authorizeTodo($todo);

        // Validasi input
        $data = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'due_date' => 'nullable|date_format:Y-m-d\TH:i',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
            'status' => 'required|in:pending,in_progress,done,expired',
        ]);

        // Update file jika ada upload baru
        if ($request->hasFile('attachment')) {
            // Hapus file lama
            if ($todo->attachment) {
                Storage::disk('private')->delete($todo->attachment);
            }

            $file = $request->file('attachment');

            $hashedName = hash('sha256', Auth::id() . $file->getClientOriginalName() . time()) 
                        . '.' . $file->getClientOriginalExtension();

            $filePath = $file->storeAs('attachments', $hashedName, 'private');

            $data['attachment'] = $filePath;
            $data['original_filename'] = $file->getClientOriginalName();
            $data['file_mime_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        // Update todo
        $todo->update($data);

        return redirect()->route('user.todos')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Todo $todo)
    {
        // Validasi akses
        $this->authorizeTodo($todo);

        // Hapus file jika ada
        if ($todo->attachment) {
            Storage::disk('private')->delete($todo->attachment);
        }

        // Hapus todo
        $todo->delete();

        return redirect()->route('user.todos')->with('success', 'Tugas berhasil dihapus.');
    }

    public function downloadAttachment(Todo $todo)
    {
        $this->authorizeTodo($todo);

        // Hanya boleh download jika status done
        if ($todo->status !== 'done') {
            abort(403, 'File hanya bisa didownload ketika tugas sudah selesai.');
        }

        // Cek file ada
        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Download file
        $path = Storage::disk('private')->path($todo->attachment);

        return response()->download(
            $path,
            $todo->original_filename ?? 'attachment',
            ['Content-Type' => $todo->file_mime_type ?? 'application/octet-stream']
        );
    }

    public function previewAttachment(Todo $todo)
    {
        $this->authorizeTodo($todo);

        // Cek file ada
        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Ambil file & tampilkan di browser
        $path = Storage::disk('private')->path($todo->attachment);
        $mime = $todo->file_mime_type ?? mime_content_type($path);

        $file = Storage::disk('private')->get($todo->attachment);

        return response($file, 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . ($todo->original_filename ?? 'file') . '"',
        ]);
    }

    protected function authorizeTodo(Todo $todo)
    {
        // Admin bebas akses
        if (Auth::user()->role === 'admin') {
            return;
        }

        // User hanya boleh akses miliknya
        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }
    }
}