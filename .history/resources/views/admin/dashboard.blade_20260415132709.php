@extends('layout.master')

@section('page-title','Welcome Admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">

<div class="welcome-wrap">
    <section class="welcome-hero">
        <h1 class="welcome-title">
            Halo, {{ auth()->user()->name }}
        </h1>

        <p class="welcome-description">
            Kelola tugas pengguna dengan cepat dan efisien melalui panel admin.
        </p>

        <div class="welcome-action">
            <a href="{{ route('admin.todos') }}" class="welcome-button primary">
                <i class="fas fa-list-check"></i>
                mengelola Tugas
            </a>
        </div>
    </section>

    <section class="quick-stats">
        <article class="stat-box users">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-users"></i></span>
                <small>Total Pengguna</small>
            </div>
            <strong>{{ $userCount }}</strong>
            <p>Akun user aktif terdaftar</p>
        </article>
        <article class="stat-box todos">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-list-check"></i></span>
                <small>Total Tugas</small>
            </div>
            <strong>{{ $todoCount }}</strong>
            <p>Semua tugas di sistem</p>
        </article>
        <article class="stat-box done">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-circle-check"></i></span>
                <small>Done</small>
            </div>
            <strong>{{ $doneCount }}</strong>
            <p>Tugas yang sudah selesai</p>
        </article>
        <article class="stat-box in-progress">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-spinner"></i></span>
                <small>In Progress</small>
            </div>
            <strong>{{ $inProgressCount }}</strong>
            <p>Tugas sedang dikerjakan</p>
        </article>
        <article class="stat-box pending">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-hourglass-half"></i></span>
                <small>Pending</small>
            </div>
            <strong>{{ $pendingCount }}</strong>
            <p>Tugas belum dimulai</p>
        </article>
        <article class="stat-box expired">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-triangle-exclamation"></i></span>
                <small>Expired</small>
            </div>
            <strong>{{ $expiredCount }}</strong>
            <p>Tugas melewati tenggat waktu</p>
        </article>
    </section>
</div>

@endsection