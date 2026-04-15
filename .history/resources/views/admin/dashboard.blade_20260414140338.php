@extends('layout.master')

@section('page-title','Dashboard Admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="page-panel">

    {{-- ── STATISTIK ── --}}
    <div class="dashboard-grid">
        <section class="hero-card">
            <span class="eyebrow">Overview Dashboard</span>
            <h1>Selamat Datang di Panel Kontrol Admin</h1>
            <div class="hero-metrics">
                <div class="hero-metric">
                    <div class="metric-label">Total Pengguna</div>
                    <div class="metric-value">{{ $userCount }}</div>
                </div>
                <div class="hero-metric">
                    <div class="metric-label">Total Tugas</div>
                    <div class="metric-value">{{ $todoCount }}</div>
                </div>
            </div>
        </section>

        <section class="stats-card">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info"><span>Tugas Selesai</span><strong>{{ $doneCount }}</strong></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                <div class="stat-info"><span>Dalam Proses</span><strong>{{ $inProgressCount }}</strong></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <span>Menunggu</span>
                    <strong>{{ $todoCount - ($doneCount + $inProgressCount) }}</strong>
                </div>
            </div>
        </section>
    </div>

    {{-- ── KANBAN TUGAS ── --}}
    <section class="table-card">
        <div class="table-header" style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <h2 class="table-title">Daftar Tugas Pengguna</h2>
                <p class="table-subtitle">Kelola semua tugas yang diberikan kepada pengguna.</p>
            </div>
            <button class="button button-primary" onclick="openAdminModal()">
                <i class="fas fa-plus"></i> Tambah Tugas
            </button>
        </div>

        {{-- Flash message --}}
        @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({ toast:true, position:'top-end', icon:'success',
                        title: @json(session('success')), showConfirmButton:false, timer:3000, timerProgressBar:true });
                });
            </script>
        @endif

        {{-- Kolom Kanban --}}
        <div class="todo-columns" style="margin-top: 24px;">

            {{-- PENDING --}}
            <div class="todo-column">
                <h3 class="column-title" id="pending">Pending</h3>
                <div class="column-content">
                    @forelse($todos->filter(fn($t) => in_array($t->status, ['pending','expired'])) as $todo)
                        @include('admin.todo-item', ['todo' => $todo])
                    @empty
                        <p style="text-align:center;color:#888;">Belum ada tugas pending.</p>
                    @endforelse
                </div>
            </div>

            {{-- IN PROGRESS --}}
            <div class="todo-column">
                <h3 class="column-title" id="in_progress">In Progress</h3>
                <div class="column-content">
                    @forelse($todos->where('status','in_progress') as $todo)
                        @include('admin.todo-item', ['todo' => $todo])
                    @empty
                        <p style="text-align:center;color:#888;">Belum ada tugas in progress.</p>
                    @endforelse
                </div>
            </div>

            {{-- DONE --}}
            <div class="todo-column">
                <h3 class="column-title" id="done">Done</h3>
                <div class="column-content">
                    @forelse($todos->where('status','done') as $todo)
                        @include('admin.todo-item', ['todo' => $todo])
                    @empty
                        <p style="text-align:center;color:#888;">Belum ada tugas selesai.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </section>
</div>

{{-- ── MODAL TAMBAH / EDIT ── --}}
<div id="admin-todo-modal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="admin-modal-title">Tambah Tugas Baru</h3>
        </div>
        <div class="modal-body">
            <form id="admin-todo-form" action="{{ route('admin.todos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="admin-form-method" value="POST">

                {{-- Assign ke user --}}
                <div class="form-group">
                    <label for="admin-user_id">Tugaskan ke</label>
                    <select id="admin-user_id" name="user_id" class="form-input" required>
                        <option value="">-- Pilih Pengguna --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="admin-title">Judul Tugas</label>
                    <input id="admin-title" type="text" name="title" class="form-input"
                        placeholder="Contoh: Kerjakan laporan bulanan" required>
                </div>

                <div class="form-group">
                    <label for="admin-description">Deskripsi (opsional)</label>
                    <textarea id="admin-description" name="description" class="form-textarea"
                        placeholder="Detail tugas..."></textarea>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label for="admin-due_date">Tenggat Waktu</label>
                        <input id="admin-due_date" type="datetime-local" name="due_date" class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="admin-status">Status</label>
                        <select id="admin-status" name="status" class="form-input" required>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="done">Done</option>
                            <option value="expired">Expired</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="admin-attachment">Lampiran (opsional)</label>
                    <input id="admin-attachment" type="file" name="attachment" class="form-file"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                </div>

                <div class="modal-actions">
                    <button type="button" class="button button-secondary" onclick="closeAdminModal()">Batal</button>
                    <button type="submit" class="button button-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ── MODAL PREVIEW LAMPIRAN ── --}}
<div id="attachment-modal" class="modal-overlay" onclick="closeAttachmentModal()">
    <div class="modal-box" style="max-width:600px;" onclick="event.stopPropagation()">
        <div class="modal-header"><h3>Lampiran Tugas</h3></div>
        <div class="modal-body" style="text-align:center;">
            <div id="attachment-content"></div>
            <div class="modal-actions" style="margin-top:20px;">
                <button type="button" class="button button-secondary" onclick="closeAttachmentModal()">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    // ── MODAL CRUD ──
    function openAdminModal() {
        document.getElementById('admin-modal-title').innerText = 'Tambah Tugas Baru';
        document.getElementById('admin-todo-form').action = '{{ route("admin.todos.store") }}';
        document.getElementById('admin-form-method').value = 'POST';
        document.getElementById('admin-user_id').value = '';
        document.getElementById('admin-title').value = '';
        document.getElementById('admin-description').value = '';
        document.getElementById('admin-due_date').value = '';
        document.getElementById('admin-status').value = 'pending';
        document.getElementById('admin-attachment').value = '';
        document.getElementById('admin-todo-modal').classList.add('active');
    }

    function openAdminEditModal(id, userId, title, description, dueDate, status) {
        document.getElementById('admin-modal-title').innerText = 'Edit Tugas';
        document.getElementById('admin-todo-form').action = '/admin/todos/' + id;
        document.getElementById('admin-form-method').value = 'PUT';
        document.getElementById('admin-user_id').value = userId || '';
        document.getElementById('admin-title').value = title || '';
        document.getElementById('admin-description').value = description || '';
        document.getElementById('admin-due_date').value = dueDate || '';
        document.getElementById('admin-status').value = status || 'pending';
        document.getElementById('admin-attachment').value = '';
        document.getElementById('admin-todo-modal').classList.add('active');
    }

    function closeAdminModal() {
        document.getElementById('admin-todo-modal').classList.remove('active');
    }

    function confirmAdminDelete(form) {
        Swal.fire({
            title: 'Hapus tugas?',
            text: 'Tugas yang dihapus tidak bisa dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    }

    // ── MODAL PREVIEW ──
    function showAttachmentPreview(url, ext) {
        const content = document.getElementById('attachment-content');
        ext = ext.toLowerCase();

        if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
            content.innerHTML = `<img src="${url}" style="max-width:100%; border-radius:10px;">`;
        } else if (ext === 'pdf') {
            content.innerHTML = `<iframe src="${url}" width="100%" height="500px" style="border:none;"></iframe>`;
        } else {
            content.innerHTML = `
                <p>File tidak bisa ditampilkan langsung.</p>
                <a href="${url.replace('/preview','/download')}" target="_blank" class="button button-primary">
                    Download File (${ext.toUpperCase()})
                </a>`;
        }
        document.getElementById('attachment-modal').classList.add('active');
    }

    function closeAttachmentModal() {
        document.getElementById('attachment-modal').classList.remove('active');
    }

    // ── AUTO-FILL due_date ──
    document.getElementById('admin-due_date').addEventListener('focus', function() {
        if (this.value === '') {
            const now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
            this.value = now.toISOString().slice(0, 16);
        }
    });
</script>

@endsection