@extends('layout.master')

@section('page-title','Daftar Tugas')

@section('content')

<link rel="stylesheet" href="{{ asset('css/user/dashboard.css') }}">

<div class="todo-page">
    <div class="todo-card">

        <!-- HEADER -->
        <div class="todo-card-header">
            <div>
                <h2>Todo List</h2>
                <p class="todo-subtitle">Kelola tugas harian Anda dengan mudah.</p>
            </div>
            <div class="todo-header-actions">
                <!-- Tombol buka modal tambah -->
                <button class="button button-primary" onclick="openModal()">Tambah Tugas</button>
            </div>
        </div>

        <!-- MENYIMPAN NOTIFIKASI SUCCESS KE JS -->
        @if(session('success'))
            <script>
                window.todoSuccess = @json(session('success'));
            </script>
        @else
            <script>
                window.todoSuccess = null;
            </script>
        @endif

        <!-- MENYIMPAN ERROR VALIDASI KE JS -->
        @if ($errors->any())
            <script>
                window.todoErrors = @json($errors->all());
            </script>
        @else
            <script>
                window.todoErrors = [];
            </script>
        @endif

        <!-- MODAL TAMBAH / EDIT -->
        <div id="todo-modal" class="modal-overlay">
            <div class="modal-box">
                <div class="modal-header">
                    <h3 id="modal-title">Tambah Tugas Baru</h3>
                </div>

                <div class="modal-body">
                    <form id="todo-form" action="{{ route('todos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- DIGUNAKAN UNTUK METHOD PUT SAAT EDIT -->
                        <input type="hidden" name="_method" id="form-method" value="POST">
                        <input type="hidden" name="todo_id" id="todo-id">

                        <!-- INPUT JUDUL -->
                        <div class="form-group">
                            <label for="title">Judul Tugas</label>
                            <input id="title" type="text" name="title" class="form-input"
                                value="{{ old('title') }}" required>
                        </div>

                        <!-- DESKRIPSI -->
                        <div class="form-group">
                            <label for="description">Deskripsi</label>
                            <textarea id="description" name="description"
                                class="form-textarea">{{ old('description') }}</textarea>
                        </div>

                        <!-- TANGGAL + STATUS -->
                        <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label for="due_date">Tenggat Waktu</label>
                                <input id="due_date" type="datetime-local" name="due_date"
                                    class="form-input"
                                    value="{{ old('due_date', now()->format('Y-m-d\TH:i')) }}">
                            </div>

                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" class="form-input" required>
                                    <option value="pending">Pending</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="done">Done</option>
                                </select>
                            </div>
                        </div>

                        <!-- FILE LAMPIRAN -->
                        <div class="form-group">
                            <label for="attachment">Lampiran</label>
                            <input id="attachment" type="file" name="attachment"
                                class="form-file">
                        </div>

                        <!-- ACTION BUTTON -->
                        <div class="modal-actions">
                            <button type="button" class="button button-secondary" onclick="closeModal()">Batal</button>
                            <button type="submit" class="button button-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL PREVIEW LAMPIRAN -->
        <div id="attachment-modal" class="modal-overlay" onclick="closeAttachmentModal()">
            <div class="modal-box" onclick="event.stopPropagation()">
                <div class="modal-header">
                    <h3>Lampiran Tugas</h3>
                </div>

                <div class="modal-body" style="text-align: center;">
                    <!-- ISI DINAMIS (IMG / PDF / LINK) -->
                    <div id="attachment-content"></div>

                    <div class="modal-actions">
                        <button type="button" class="button button-secondary" onclick="closeAttachmentModal()">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- SWEETALERT -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- KOLOM TODO -->
        <div class="todo-columns">

            <!-- PENDING + EXPIRED -->
            <div class="todo-column">
                <h3 class="column-title">Pending</h3>

                <div class="column-content">
                    @php
                        // FILTER: pending + expired digabung
                        $pendingAndExpired = $todos->filter(function($todo) {
                            return $todo->status === 'pending' || $todo->status === 'expired';
                        });
                    @endphp

                    @forelse($pendingAndExpired as $todo)
                        @include('user.todo-item', ['todo' => $todo])
                    @empty
                        <p>Belum ada tugas pending.</p>
                    @endforelse
                </div>
            </div>

            <!-- IN PROGRESS -->
            <div class="todo-column">
                <h3 class="column-title">In Progress</h3>

                <div class="column-content">
                    @forelse($todos->where('status', 'in_progress') as $todo)
                        @include('user.todo-item', ['todo' => $todo])
                    @empty
                        <p>Belum ada tugas in progress.</p>
                    @endforelse
                </div>
            </div>

            <!-- DONE -->
            <div class="todo-column">
                <h3 class="column-title">Done</h3>

                <div class="column-content">
                    @forelse($todos->where('status', 'done') as $todo)
                        @include('user.todo-item', ['todo' => $todo])
                    @empty
                        <p>Belum ada tugas selesai.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    // BUKA MODAL TAMBAH
    function openModal() {
        document.getElementById('todo-form').action = '{{ route("todos.store") }}';
        document.getElementById('form-method').value = 'POST';

        // reset form
        document.getElementById('todo-id').value = '';
        document.getElementById('title').value = '';
        document.getElementById('description').value = '';
        document.getElementById('status').value = 'pending';

        document.getElementById('todo-modal').classList.add('active');
    }

    // BUKA MODAL EDIT (ISI DATA DARI BUTTON)
    function openEditModal(id, title, description, dueDate, status) {
        document.getElementById('todo-form').action = '/todos/' + id;
        document.getElementById('form-method').value = 'PUT';

        document.getElementById('todo-id').value = id;
        document.getElementById('title').value = title;
        document.getElementById('description').value = description;
        document.getElementById('due_date').value = dueDate;
        document.getElementById('status').value = status;

        document.getElementById('todo-modal').classList.add('active');
    }

    function closeModal() {
        document.getElementById('todo-modal').classList.remove('active');
    }

    // PREVIEW LAMPIRAN (IMAGE / PDF / FILE)
    function showAttachmentPreview(todoId, ext) {
        const url = `/todos/${todoId}/attachment/preview`;
        const content = document.getElementById('attachment-content');

        if (['jpg','jpeg','png'].includes(ext)) {
            content.innerHTML = `<img src="${url}" style="max-width:100%;">`;
        } else if (ext === 'pdf') {
            content.innerHTML = `<iframe src="${url}" width="100%" height="500px"></iframe>`;
        } else {
            // fallback download
            content.innerHTML = `
                <a href="/todos/${todoId}/attachment/download" target="_blank">
                    Download File
                </a>
            `;
        }

        document.getElementById('attachment-modal').classList.add('active');
    }

    function closeAttachmentModal() {
        document.getElementById('attachment-modal').classList.remove('active');
    }

    // CEK: JIKA STATUS DONE TIDAK BOLEH EDIT
    function editTodo(button) {
        if (button.dataset.status === 'done') {
            Swal.fire('Tugas sudah selesai!', '', 'info');
            return;
        }

        openEditModal(
            button.dataset.id,
            button.dataset.title,
            button.dataset.description,
            button.dataset.dueDate,
            button.dataset.status
        );
    }

    // KONFIRMASI DELETE
    function confirmDelete(form) {
        Swal.fire({
            title: 'Hapus tugas?',
            icon: 'warning',
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    }

    // SNACKBAR SUCCESS
    function showSnackbar(message) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: message,
            showConfirmButton: false,
            timer: 3000,
        });
    }

    // HANDLE ERROR & SUCCESS SAAT LOAD
    document.addEventListener('DOMContentLoaded', function() {

        // ERROR VALIDASI
        if (window.todoErrors.length) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                html: window.todoErrors.join('<br>')
            });
        }

        // SUCCESS
        if (window.todoSuccess) {
            showSnackbar(window.todoSuccess);
        }
    });
</script>

@endsection