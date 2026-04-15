@extends('layout.master')

@section('page-title','Kelola Pengguna')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/users.css') }}">

{{-- STAT CARDS --}}
<div class="users-wrap">
    <section class="users-stats-grid">
        <article class="stat-box total">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-users"></i></span>
                <small>Total Akun</small>
            </div>
            <strong>{{ $totalUsers }}</strong>
            <p>Semua akun yang terdaftar</p>
        </article>

        <article class="stat-box admin-role">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-user-shield"></i></span>
                <small>Admin</small>
            </div>
            <strong>{{ $adminCount }}</strong>
            <p>Akun dengan akses admin</p>
        </article>

        <article class="stat-box user-role">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-user"></i></span>
                <small>User</small>
            </div>
            <strong>{{ $userRoleCount }}</strong>
            <p>Akun user biasa</p>
        </article>
    </section>
    {{-- TABLE --}}
    <section class="table-shell">
        <div class="table-shell-header">
            <div>
                <div class="table-shell-title">Daftar Pengguna</div>
                <div class="table-shell-sub">Kelola akun admin dan user dalam satu halaman.</div>
            </div>
            <button type="button" class="add-btn" onclick="openCreateUserModal()">
                <i class="fas fa-plus"></i>
                Tambah Pengguna
            </button>
        </div>

        <div class="table-scroll">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Total Tugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="user-name-cell">{{ $user->name }}</div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="role-pill role-{{ $user->role }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->todos_count }}</td>
                            <td>
                                <div class="action-wrap">
                                    <button
                                        type="button"
                                        class="action-btn edit"
                                        onclick="openEditUserModal({{ $user->id }})">
                                        <i class="fas fa-pen-to-square"></i>
                                    </button>

                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="button"
                                            class="action-btn delete"
                                            onclick="confirmDeleteUser(this.form, '{{ $user->name }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="6">
                                <div class="empty-icon"><i class="fas fa-users-slash"></i></div>
                                Belum ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- MODAL --}}
<div id="user-modal" class="modal-overlay" onclick="closeUserModal()">
    <div class="modal-box" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 id="user-modal-title">Tambah Pengguna</h3>
            <button type="button" class="modal-close" onclick="closeUserModal()">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        {{-- FORM  --}}
        <form id="user-form" method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <input type="hidden" name="_method" id="user-form-method" value="POST">
            <input type="hidden" name="form_mode" id="form-mode" value="{{ old('form_mode', 'create') }}">
            <input type="hidden" name="user_id" id="user-id" value="{{ old('user_id') }}">

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        class="form-input"
                        value="{{ old('name') }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-input"
                        value="{{ old('email') }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" class="form-input" required>
                        <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="password">Password <small id="password-note">(minimal 8 karakter)</small></label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-input"
                        autocomplete="new-password">
                </div>

                <div class="form-group full">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-input"
                        autocomplete="new-password">
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn secondary" onclick="closeUserModal()">Batal</button>
                <button type="submit" class="btn primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@php
    $usersData = $users->map(function ($user) {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];
    })->values();
@endphp

<script>
const usersData = @json($usersData);

const userModal = document.getElementById('user-modal');
const userForm = document.getElementById('user-form');
const userFormMethod = document.getElementById('user-form-method');
const userModalTitle = document.getElementById('user-modal-title');
const formMode = document.getElementById('form-mode');
const userIdInput = document.getElementById('user-id');
const nameInput = document.getElementById('name');
const emailInput = document.getElementById('email');
const roleInput = document.getElementById('role');
const passwordInput = document.getElementById('password');
const confirmInput = document.getElementById('password_confirmation');
const passwordNote = document.getElementById('password-note');

function openCreateUserModal() {
    userModalTitle.textContent = 'Tambah Pengguna';
    userForm.action = "{{ route('admin.users.store') }}";
    userFormMethod.value = 'POST';
    formMode.value = 'create';
    userIdInput.value = '';
    nameInput.value = '';
    emailInput.value = '';
    roleInput.value = 'user';
    passwordInput.value = '';
    confirmInput.value = '';
    passwordInput.required = true;
    confirmInput.required = true;
    passwordNote.textContent = '(minimal 8 karakter)';
    userModal.classList.add('active');
}

function openEditUserModal(userId) {
    const user = usersData.find(item => Number(item.id) === Number(userId));
    if (!user) return;

    userModalTitle.textContent = 'Edit Pengguna';
    userForm.action = `/admin/users/${user.id}`;
    userFormMethod.value = 'PUT';
    formMode.value = 'edit';
    userIdInput.value = user.id;
    nameInput.value = user.name;
    emailInput.value = user.email;
    roleInput.value = user.role;
    passwordInput.value = '';
    confirmInput.value = '';
    passwordInput.required = false;
    confirmInput.required = false;
    passwordNote.textContent = '(kosongkan jika tidak diubah)';
    userModal.classList.add('active');
}

function closeUserModal() {
    userModal.classList.remove('active');
}

function confirmDeleteUser(form, name) {
    window.appSwal({
        icon: 'warning',
        title: 'Hapus pengguna?',
        text: `Akun ${name} akan dihapus permanen.`,
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
    }).then(result => {
        if (result.isConfirmed) form.submit();
    });
}

@if(session('success'))
    window.appSwal({
        icon: 'success',
        title: 'Berhasil',
        text: @json(session('success')),
        confirmButtonText: 'OK',
    });
@endif

@if($errors->any())
    window.appSwal({
        icon: 'error',
        title: 'Validasi gagal',
        html: @json(implode('<br>', $errors->all())),
        confirmButtonText: 'Perbaiki',
    });

    if (@json(old('form_mode', 'create')) === 'edit' && @json(old('user_id'))) {
        openEditUserModal(@json(old('user_id')));
    } else {
        openCreateUserModal();
        nameInput.value = @json(old('name', ''));
        emailInput.value = @json(old('email', ''));
        roleInput.value = @json(old('role', 'user'));
    }
@endif
</script>
@endsection
