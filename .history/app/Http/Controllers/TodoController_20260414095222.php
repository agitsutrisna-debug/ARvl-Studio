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
        // Update status expired di database terlebih dahulu
        Todo::markExpiredTasks();
        
        // Ambil semua tugas tanpa filter status
        $todos = Todo::where('user_id', Auth::id())->latest()->get();

        // Kelompokkan tugas berdasarkan status asli (sebelum expired)
        // tapi tetap tampilkan status expired di tampilan
        $groupedTodos = [
            'pending' => collect(),
            'in_progress' => collect(),
            'done' => collect()
        ];

        foreach ($todos as $todo) {
            // Tentukan status tampilan
            if ($todo->status !== 'done' && $todo->due_date && $todo->due_date->isPast()) {
                $todo->display_status = 'expired';
            } else {
                $todo->display_status = $todo->status;
            }
            
            // Tentukan kolom berdasarkan status asli (bukan display_status)
            $originalStatus = $todo->status;
            if ($originalStatus === 'expired') {
                // Jika di database sudah expired, cek apakah sebelumnya pending atau in_progress
                // Untuk kasus ini, kita asumsikan expired berasal dari pending/in_progress
                // Tapi lebih baik simpan status asli di field terpisah
                $originalStatus = 'pending'; // default ke pending jika tidak ada info lain
            }
            
            // Masukkan ke kolom yang sesuai
            if ($originalStatus === 'pending' || $originalStatus === 'expired') {
                $groupedTodos['pending']->push($todo);
            } elseif ($originalStatus === 'in_progress') {
                $groupedTodos['in_progress']->push($todo);
            } elseif ($originalStatus === 'done') {
                $groupedTodos['done']->push($todo);
            }
        }

        return view('user.dashboard', [
            'todos' => $todos,
            'groupedTodos' => $groupedTodos,
            'editTodo' => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'due_date' => 'nullable|date_format:Y-m-d\TH:i',
            'status' => 'required|in:pending,in_progress,done,expired',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getClientMimeType();
            $fileSize = $file->getSize();
            
            $hashedName = hash('sha256', Auth::id() . $originalName . time()) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('attachments', $hashedName, 'private');
            
            $data['attachment'] = $filePath;
            $data['original_filename'] = $originalName;
            $data['file_mime_type'] = $mimeType;
            $data['file_size'] = $fileSize;
        }

        Todo::create(array_merge($data, [
            'user_id' => Auth::id(),
        ]));

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Todo $todo)
    {
        $this->authorizeTodo($todo);

        $todos = Todo::where('user_id', Auth::id())->latest()->get();

        return view('user.dashboard', [
            'todos' => $todos,
            'editTodo' => $todo,
        ]);
    }

    public function update(Request $request, Todo $todo)
    {
        $this->authorizeTodo($todo);

        $data = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'due_date' => 'nullable|date_format:Y-m-d\TH:i',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
            'status' => 'required|in:pending,in_progress,done,expired',
        ]);

        if ($request->hasFile('attachment')) {
            if ($todo->attachment) {
                Storage::disk('private')->delete($todo->attachment);
            }
            
            $file = $request->file('attachment');
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getClientMimeType();
            $fileSize = $file->getSize();
            
            $hashedName = hash('sha256', Auth::id() . $originalName . time()) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('attachments', $hashedName, 'private');
            
            $data['attachment'] = $filePath;
            $data['original_filename'] = $originalName;
            $data['file_mime_type'] = $mimeType;
            $data['file_size'] = $fileSize;
        }

        $todo->update($data);

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Todo $todo)
    {
        $this->authorizeTodo($todo);

        if ($todo->attachment) {
            Storage::disk('private')->delete($todo->attachment);
        }

        $todo->delete();

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil dihapus.');
    }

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
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . ($todo->original_filename ?? 'file') . '"',
        ]);
    }

    protected function authorizeTodo(Todo $todo)
    {
        if (Auth::user()->role === 'admin') {
            return;
        }

        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
