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
                <button class="button button-primary" onclick="openModal()">Tambah Tugas</button>
                <!-- Tombol buka modal tambah tugas -->
            </div>
        </div>

        <!-- Ambil session success & error dari Laravel ke JS -->
        @if(session('success'))
            <script>
                window.todoSuccess = @json(session('success'));
            </script>
        @else
            <script>
                window.todoSuccess = null;
            </script>
        @endif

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

                <form id="todo-form" action="{{ route('todos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" id="form-method" value="POST">
                    <!-- Digunakan untuk spoofing method (POST/PUT) -->

                    <input type="hidden" name="todo_id" id="todo-id">

                    <!-- INPUT DATA -->
                    <input id="title" type="text" name="title" required>
                    <textarea id="description" name="description"></textarea>

                    <input id="due_date" type="datetime-local" name="due_date">

                    <select id="status" name="status" required>
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="done">Done</option>
                    </select>

                    <input id="attachment" type="file" name="attachment">

                    <button type="submit">Simpan</button>
                </form>
            </div>
        </div>

        <!-- KOLOM TASK -->
        <div class="todo-columns">

            <!-- Pending + Expired -->
            <div class="todo-column">
                <h3>Pending</h3>

                @php
                    $pendingAndExpired = $todos->filter(function($todo) {
                        return $todo->status === 'pending' || $todo->status === 'expired';
                    });
                @endphp
                <!-- Menggabungkan pending + expired -->

                @foreach($pendingAndExpired as $todo)
                    @include('user.todo-item', ['todo' => $todo])
                @endforeach
            </div>

            <!-- In Progress -->
            <div class="todo-column">
                <h3>In Progress</h3>

                @foreach($todos->where('status', 'in_progress') as $todo)
                    @include('user.todo-item', ['todo' => $todo])
                @endforeach
            </div>

            <!-- Done -->
            <div class="todo-column">
                <h3>Done</h3>

                @foreach($todos->where('status', 'done') as $todo)
                    @include('user.todo-item', ['todo' => $todo])
                @endforeach
            </div>

        </div>
    </div>
</div>

<script>
// RESET & buka modal tambah
function openModal() {
    document.getElementById('modal-title').innerText = 'Tambah Tugas Baru';
    document.getElementById('todo-form').action = '{{ route("todos.store") }}';
    document.getElementById('form-method').value = 'POST';

    // Reset input
    document.getElementById('title').value = '';
    document.getElementById('description').value = '';
    document.getElementById('status').value = 'pending';

    document.getElementById('todo-modal').classList.add('active');
}

// Buka modal edit
function openEditModal(id, title, description, dueDate, status) {
    document.getElementById('modal-title').innerText = 'Edit Tugas';
    document.getElementById('todo-form').action = '/todos/' + id;
    document.getElementById('form-method').value = 'PUT';
    // Method spoofing PUT

    document.getElementById('title').value = title;
    document.getElementById('description').value = description;
    document.getElementById('due_date').value = dueDate;
    document.getElementById('status').value = status;

    document.getElementById('todo-modal').classList.add('active');
}

// Tutup modal
function closeModal() {
    document.getElementById('todo-modal').classList.remove('active');
}

// Preview lampiran
function showAttachmentPreview(todoId, ext) {
    const url = `/todos/${todoId}/attachment/preview`;

    if (['jpg','jpeg','png'].includes(ext)) {
        // Preview gambar
    } else if (ext === 'pdf') {
        // Preview PDF
    } else {
        // Download file
    }
}

// Cegah edit jika sudah DONE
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

// Konfirmasi hapus
function confirmDelete(form) {
    Swal.fire({
        title: 'Hapus tugas?',
        icon: 'warning',
        showCancelButton: true,
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}

// Notifikasi toast
function showSnackbar(message) {
    Swal.fire({
        toast: true,
        position: 'top-end',
        title: message,
        timer: 3000
    });
}

// Saat halaman load
document.addEventListener('DOMContentLoaded', function() {

    @if($errors->any())
        // Jika ada error → buka modal otomatis
        openModal();
    @endif

    @if(session('success'))
        showSnackbar(window.todoSuccess);
    @endif

});
</script>
@endsection