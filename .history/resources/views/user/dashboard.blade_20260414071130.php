@extends('layout.master')

@section('page-title','Daftar Tugas')

@section('content')
<link rel="stylesheet" href="{{ asset('css/user/dashboard.css') }}">
    <div class="todo-page">
        <div class="todo-card">
            <div class="todo-card-header">
                <div>
                    <h2>Todo List</h2>
                    <p class="todo-subtitle">Kelola tugas harian Anda dengan mudah.</p>
                </div>
                <div class="todo-header-actions">
                    <button class="button button-primary" onclick="openModal()">Tambah Tugas</button>
                </div>
            </div>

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
                    window.oldDueDate = @json(old('due_date'));
                </script>
            @else
                <script>
                    window.todoErrors = [];
                    window.oldDueDate = null;
                </script>
            @endif

            <!-- Modal for Add/Edit Todo -->
            <div id="todo-modal" class="modal-overlay">
                <div class="modal-box">
                    <div class="modal-header">
                        <h3 id="modal-title">Tambah Tugas Baru</h3>
                    </div>
                    <div class="modal-body">
                        <form id="todo-form" action="{{ route('todos.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="_method" id="form-method" value="POST">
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
                                    <input id="due_date" type="datetime-local" name="due_date" class="form-input">
                                </div>
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select id="status" name="status" class="form-input" required>
                                        <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="done" {{ old('status') == 'done' ? 'selected' : '' }}>Done</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="attachment">Lampiran (opsional)</label>
                                <input id="attachment" type="file" name="attachment" class="form-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            </div>

                            <div class="modal-actions">
                                <button type="button" class="button button-secondary" onclick="closeModal()">Batal</button>
                                <button type="submit" class="button button-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal for Attachment View -->
            <div id="attachment-modal" class="modal-overlay" onclick="closeAttachmentModal()">
                <div class="modal-box" style="max-width: 600px;" onclick="event.stopPropagation()">
                    <div class="modal-header">
                        <h3>Lampiran Tugas</h3>
                    </div>
                    <div class="modal-body" style="text-align: center;">
                        <div id="attachment-content"></div>
                        <div class="modal-actions" style="margin-top: 20px;">
                            <button type="button" class="button button-secondary" onclick="closeAttachmentModal()">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SweetAlert2 -->
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <!-- Todo Columns -->
            <div class="todo-columns">
                <div class="todo-column">
                    <h3 class="column-title">Pending</h3>
                    <div class="column-content" id="pending">
                        @forelse($todos->where('status', 'pending') as $todo)
                            @include('user.todo-item', ['todo' => $todo])
                        @empty
                            <p style="text-align: center; color: #888;">Belum ada tugas pending.</p>
                        @endforelse
                    </div>
                </div>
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
                <div class="todo-column">
                    <h3 class="column-title">Expired</h3>
                    <div class="column-content">
                        @forelse($todos->where('status', 'expired') as $todo)
                            @include('user.todo-item', ['todo' => $todo])
                        @empty
                            <p style="text-align: center; color: #888;">Tidak ada tugas expired.</p>
                        @endforelse
                    </div>
                </div>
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
            document.getElementById('modal-title').innerText = 'Tambah Tugas Baru';
            document.getElementById('todo-form').action = '{{ route("todos.store") }}';
            document.getElementById('form-method').value = 'POST';
            document.getElementById('todo-id').value = '';
            document.getElementById('title').value = '';
            document.getElementById('description').value = '';
            document.getElementById('due_date').value = window.oldDueDate || '';
            document.getElementById('status').value = 'pending';
            document.getElementById('attachment').value = '';
            document.getElementById('todo-modal').classList.add('active');
        }

        function openEditModal(id, title, description, dueDate, status) {
            document.getElementById('modal-title').innerText = 'Edit Tugas';
            document.getElementById('todo-form').action = '/todos/' + id;
            document.getElementById('form-method').value = 'PUT';
            document.getElementById('todo-id').value = id;
            document.getElementById('title').value = title || '';
            document.getElementById('description').value = description || '';
            document.getElementById('due_date').value = dueDate || '';
            document.getElementById('status').value = status || 'pending';
            document.getElementById('attachment').value = '';
            document.getElementById('todo-modal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('todo-modal').classList.remove('active');
        }

        function showAttachment(url, ext) {
            const content = document.getElementById('attachment-content');
            if (['jpg', 'jpeg', 'png'].includes(ext.toLowerCase())) {
                content.innerHTML = `<img src="${url}" alt="Lampiran" style="max-width: 100%; max-height: 400px; border-radius: 8px;">`;
            } else {
                content.innerHTML = `<p>File: <a href="${url}" target="_blank" style="color: #3b82f6;">${url.split('/').pop()}</a></p><p>Klik link untuk download atau buka.</p>`;
            }
            document.getElementById('attachment-modal').classList.add('active');
        }

        function showAttachmentPreview(todoId, ext) {
            const url = `/todos/${todoId}/attachment/preview`;
            const content = document.getElementById('attachment-content');

            ext = ext.toLowerCase();

            if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
                content.innerHTML = `<img src="${url}" style="max-width:100%; border-radius:10px;">`;
            } 
            else if (ext === 'pdf') {
                content.innerHTML = `<iframe src="${url}" width="100%" height="500px" style="border:none;"></iframe>`;
            } 
            else {
                content.innerHTML = `
                    <p>File tidak bisa ditampilkan langsung.</p>
                    <p>Gunakan tombol Download Lampiran jika tersedia.</p>
                `;
            }

            document.getElementById('attachment-modal').classList.add('active');
        }

        function closeAttachmentModal() {
            document.getElementById('attachment-modal').classList.remove('active');
        }

        function editTodo(button) {
            if (button.dataset.status === 'done' || button.dataset.status === 'expired') {
                Swal.fire('Tugas sudah selesai atau kadaluarsa!', '', 'info');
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

        function confirmDelete(form) {
            Swal.fire({
                title: 'Hapus tugas?',
                text: 'Tugas yang dihapus tidak bisa dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        function showSnackbar(message, icon = 'success') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: icon,
                title: message,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            @if($errors->any())
                const oldTodoId = {{ json_encode(old('todo_id')) }};
                if (oldTodoId) {
                    openEditModal(
                        oldTodoId,
                        {{ json_encode(old('title')) }},
                        {{ json_encode(old('description')) }},
                        {{ json_encode(old('due_date')) }},
                        {{ json_encode(old('status')) }}
                    );
                } else {
                    openModal();
                }

                const errorMessage = window.todoErrors && window.todoErrors.length ? window.todoErrors.join('<br>') : 'Terjadi kesalahan.';
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    html: errorMessage,
                    confirmButtonText: 'Tutup',
                });
            @endif

            @if(session('success'))
                showSnackbar(window.todoSuccess, 'success');
            @endif
        });

        const input = document.getElementById('due_date');

        input.addEventListener('focus', function () {
            if (!this.value) {
                let now = new Date();

                let year = now.getFullYear();
                let month = String(now.getMonth() + 1).padStart(2, '0');
                let day = String(now.getDate()).padStart(2, '0');
                let hours = String(now.getHours()).padStart(2, '0');
                let minutes = String(now.getMinutes()).padStart(2, '0');

                this.value = `${year}-${month}-${day}T${hours}:${minutes}`;
            }
        });
    </script>
@endsection
       