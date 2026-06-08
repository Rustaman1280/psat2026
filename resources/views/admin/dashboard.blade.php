@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<!-- Content Row -->
<div class="row">

    <!-- Total Guru Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Guru</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalGuru }} Orang</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Guru Pria Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Guru Pria</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPria }} Orang</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-mars fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Guru Wanita Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Guru Wanita</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalWanita }} Orang</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-venus fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Admin Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Admin Aktif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">1 ({{ Auth::user()->name }})</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-shield fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">

    <!-- Welcome Card -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary text-white">
                <h6 class="m-0 font-weight-bold">Selamat Datang!</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <img class="img-fluid px-3 px-sm-4 mt-3 mb-4" style="width: 25rem;" src="{{ asset('startbootstrap-sb-admin-2-gh-pages/img/undraw_posting_photo.svg') }}" alt="Welcome Image">
                </div>
                <p>Halo <strong>{{ Auth::user()->name }}</strong>, selamat datang di Admin Panel Kelola Data Guru.</p>
                <p class="mb-0">Aplikasi ini dirancang untuk mempermudah administrator dalam melakukan pengelolaan data guru, mulai dari penambahan data baru, memperbarui informasi guru, hingga menghapus data guru yang sudah tidak aktif.</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions Card -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-secondary text-white">
                <h6 class="m-0 font-weight-bold">Akses Cepat</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <a href="{{ route('guru.index') }}" class="btn btn-primary btn-block text-left shadow-sm">
                        <i class="fas fa-list mr-2"></i> Lihat Daftar Guru
                    </a>
                </div>
                <div class="mb-3">
                    <a href="{{ route('guru.create') }}" class="btn btn-info btn-block text-left shadow-sm">
                        <i class="fas fa-plus mr-2"></i> Tambah Guru Baru
                    </a>
                </div>
                <hr>
                <div>
                    <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-danger btn-block text-left shadow-sm">
                        <i class="fas fa-sign-out-alt mr-2"></i> Keluar Aplikasi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
