<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $now = Carbon::now();

        // Statistik untuk menampilkan jumlah user, tugas, dan status tugas di dashboard admin
        $userCount = User::where('role', 'user')->count();
        $todoCount = Todo::count();
        $doneCount = Todo::where('status', 'done')->count();
        $pendingCount = Todo::where('status', 'pending')
            ->where(function ($query) use ($now) {
                $query->whereNull('due_date')
                    ->orWhere('due_date', '>=', $now);
            })
            ->count();
        $inProgressCount = Todo::where('status', 'in_progress')
            ->where(function ($query) use ($now) {
                $query->whereNull('due_date')
                    ->orWhere('due_date', '>=', $now);
            })
            ->count();
        $expiredCount = Todo::where('status', 'expired')
            ->orWhere(function ($query) use ($now) {
                $query->whereIn('status', ['pending', 'in_progress'])
                    ->whereNotNull('due_date')
                    ->where('due_date', '<', $now);
            })
            ->count();

        return view('admin.dashboard', compact(
            'userCount', 
            'todoCount', 
            'doneCount', 
            'pendingCount', 
            'inProgressCount',
            'expiredCount'
        ));
    }

    public function todos()
    {
        $now = Carbon::now();

        // Halaman terpisah untuk kelola semua tugas user
        $todos = Todo::with('user')->latest()->get();

        $todoCount = Todo::count();
        $doneCount = Todo::where('status', 'done')->count();
        $pendingCount = Todo::where('status', 'pending')
            ->where(function ($query) use ($now) {
                $query->whereNull('due_date')
                    ->orWhere('due_date', '>=', $now);
            })
            ->count();
        $inProgressCount = Todo::where('status', 'in_progress')
            ->where(function ($query) use ($now) {
                $query->whereNull('due_date')
                    ->orWhere('due_date', '>=', $now);
            })
            ->count();
        $expiredCount = Todo::where('status', 'expired')
            ->orWhere(function ($query) use ($now) {
                $query->whereIn('status', ['pending', 'in_progress'])
                    ->whereNotNull('due_date')
                    ->where('due_date', '<', $now);
            })
            ->count();

        return view('admin.todos', compact(
            'todos',
            'todoCount',
            'doneCount',
            'pendingCount',
            'inProgressCount',
            'expiredCount'
        ));
    }

    public function users()
    {
        $users = User::withCount('todos')->orderByDesc('id')->get();

        $totalUsers = User::count();
        $adminCount = User::where('role', 'admin')->count();
        $userRoleCount = User::where('role', 'user')->count();

        return view('admin.users', compact(
            'users',
            'totalUsers',
            'adminCount',
            'userRoleCount'
        ));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'role.required' => 'Role wajib dipilih.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        User::create($validated);

        return redirect()->route('admin.users')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => 'nullable|min:8|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'role.required' => 'Role wajib dipilih.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        if ((int) $user->id === (int) Auth::id()) {
            return redirect()->route('admin.users')->with('failed', 'Akun yang sedang dipakai tidak bisa dihapus.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'Akun berhasil dihapus.');
    }

    public function downloadAttachment(Todo $todo)
    {
        // Hanya boleh download jika status sudah selesai
        if ($todo->status !== 'done') {
            abort(403, 'File hanya bisa didownload ketika tugas sudah selesai.');
        }

        // Cek apakah file ada
        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Ambil path file dan kirim sebagai download
        $path = Storage::disk('private')->path($todo->attachment);

        return response()->download(
            $path,
            $todo->original_filename ?? 'attachment',
            ['Content-Type' => $todo->file_mime_type ?? 'application/octet-stream']
        );
    }

    protected function authorizeTodo(Todo $todo)
    {
        // Admin bebas akses semua todo
        if (Auth::user()->role === 'admin') {
            return;
        }

        // User hanya boleh akses miliknya sendiri
        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }
    }

    public function previewAttachment(Todo $todo)
    {
        // Pastikan user punya akses ke todo ini
        $this->authorizeTodo($todo);

        // Cek file tersedia
        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        $originalFilename = $todo->original_filename ?? basename($todo->attachment);
        $extension = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));

        // File yang bisa dipreview langsung di browser
        $previewableExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];

        // Jika tidak bisa preview → langsung download
        if (!in_array($extension, $previewableExtensions)) {
            return $this->downloadAttachment($todo);
        }

        // Ambil isi file dan tampilkan inline
        $file = Storage::disk('private')->get($todo->attachment);

        return response($file, 200, [
            'Content-Type' => $todo->file_mime_type ?? 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . $originalFilename . '"',
        ]);
    }
}