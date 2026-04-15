@extends('layout.master')

@section('page-title','Daftar Tugas')

@section('content')
<link rel="stylesheet" href="{{ asset('css/user/dashboard.css') }}">
<!-- Menghubungkan CSS dashboard user -->

<div class="todo-page">
    <div class="todo-card">

        <div class="todo-card-header">
            <div>
                <h2>Todo List</h2>
                <p class="todo-subtitle">Kelola tugas harian Anda dengan mudah.</p>
            </div>
            <div class="todo-header-actions">
                <button class="button button-primary" onclick="openModal()">Tambah Tugas</button>
                <!-- Tombol untuk membuka modal tambah tugas -->
            </div>
        </div>

        @if(session('success'))
            <script>
                window.todoSuccess = @json(session('success'));
            </script>
            <!-- Mengirim pesan sukses ke JS -->
        @else
            <script>
                window.todoSuccess = null;
            </script>
        @endif

        @if ($errors->any())
            <script>
                window.todoErrors = @json($errors->all());
            </script>
            <!-- Mengirim semua error validasi ke JS -->
        @else
            <script>
                window.todoErrors = [];
            </script>
        @endif

        <!-- Form ADD/EDIT -->
        <div id="todo-modal" class="modal-overlay">
            <div class="modal-box">
                <div class="modal-header">
                    <h3 id="modal-title">Tambah Tugas Baru</h3>
                    <!-- Judul akan berubah saat edit -->
                </div>
                <div class="modal-body">
                    <form id="todo-form" action="{{ route('todos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <!-- Token keamanan Laravel -->

                        <input type="hidden" name="_method" id="form-method" value="POST">
                        <!-- Digunakan untuk method PUT saat edit -->

                        <input type="hidden" name="todo_id" id="todo-id">

                        <div class="form-group">
                            <label for="title">Judul Tugas</label>
                            <input id="title" type="text" name="title" class="form-input" placeholder="Contoh: Kerjakan PR Matematika" value="{{ old('title') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Deskripsi (opsional)</label>
                            <textarea id="description" name="description" class="form-textarea" placeholder="Misalnya: Selesaikan soal 1-10 di buku halaman 45.">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label for="due_date">Tenggat Waktu</label>
                                <input id="due_date" type="datetime-local" name="due_date" class="form-input" value="{{ old('due_date', now()->format('Y-m-d\TH:i')) }}">
                                <!-- Default waktu sekarang -->
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" class="form-input" required>
                                    <!-- Status tugas -->
                                    <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="done" {{ old('status') == 'done' ? 'selected' : '' }}>Done</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="attachment">Lampiran (opsional)</label>
                            <input id="attachment" type="file" name="attachment" class="form-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <!-- Upload file -->
                        </div>

                        <div class="modal-actions">
                            <button type="button" class="button button-secondary" onclick="closeModal()">Batal</button>
                            <button type="submit" class="button button-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Popup Lampiran -->
        <div id="attachment-modal" class="modal-overlay" onclick="closeAttachmentModal()">
            <div class="modal-box" style="max-width: 600px;" onclick="event.stopPropagation()">
                <div class="modal-header">
                    <h3>Lampiran Tugas</h3>
                </div>
                <div class="modal-body" style="text-align: center;">
                    <div id="attachment-content"></div>
                    <!-- Isi preview file -->
                    <div class="modal-actions" style="margin-top: 20px;">
                        <button type="button" class="button button-secondary" onclick="closeAttachmentModal()">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- Kolom Todo -->
        <div class="todo-columns">

            <!-- Pending + Expired -->
            <div class="todo-column">
                <h3 class="column-title">Pending</h3>
                <div class="column-content" id="pending">
                    @php
                        $pendingAndExpired = $todos->filter(function($todo) {
                            return $todo->status === 'pending' || $todo->status === 'expired';
                        });
                    @endphp
                    <!-- Menggabungkan pending dan expired -->

                    @forelse($pendingAndExpired as $todo)
                        @include('user.todo-item', ['todo' => $todo])
                        <!-- Menampilkan item -->
                    @empty
                        <p style="text-align: center; color: #888;">Belum ada tugas pending.</p>
                    @endforelse
                </div>
            </div>

            <!-- In Progress -->
            <div class="todo-column">
                <h3 class="column-title">In Progress</h3>
                <div class="column-content" id="in_progress">
                    @forelse($todos->where('status', 'in_progress') as $todo)
                        @include('user.todo-item', ['todo' => $todo])
                    @empty
                        <p style="text-align: center; color: #888;">Belum ada tugas in progress.</p>
                    @endforelse
                </div>
            </div>

            <!-- Done -->
            <div class="todo-column">
                <h3 class="column-title">Done</h3>
                <div class="column-content" id="done">
                    @forelse($todos->where('status', 'done') as $todo)
                        @include('user.todo-item', ['todo' => $todo])
                    @empty
                        <p style="text-align: center; color: #888;">Belum ada tugas selesai.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

<script>
function openModal() {
    // Reset form untuk tambah data
}

function openEditModal(id, title, description, dueDate, status) {
    // Isi form dengan data lama (edit)
}

function closeModal() {
    // Tutup modal
}

function showAttachmentPreview(todoId, ext) {
    // Preview file (gambar / pdf / download)
}

function editTodo(button) {
    // Cegah edit jika status done
}

function confirmDelete(form) {
    // Konfirmasi hapus dengan SweetAlert
}

function showSnackbar(message, icon = 'success') {
    // Notifikasi toast
}

document.addEventListener('DOMContentLoaded', function() {

    // Jika ada error → buka modal otomatis
    // Jika sukses → tampilkan notifikasi

});
</script>
@endsection