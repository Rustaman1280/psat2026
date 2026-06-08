@extends('layouts.admin')

@section('title', 'Edit Guru')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Guru</h1>
    <a href="{{ route('guru.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-warning text-dark">
                <h6 class="m-0 font-weight-bold">Formulir Edit Data Guru</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('guru.update', $guru->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- NIP -->
                    <div class="form-group">
                        <label for="nip" class="font-weight-bold">NIP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip" value="{{ old('nip', $guru->nip) }}" placeholder="Masukkan NIP Guru..." required>
                        @error('nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Guru -->
                    <div class="form-group">
                        <label for="nama_guru" class="font-weight-bold">Nama Guru <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_guru') is-invalid @enderror" id="nama_guru" name="nama_guru" value="{{ old('nama_guru', $guru->nama_guru) }}" placeholder="Masukkan nama lengkap beserta gelar..." required>
                        @error('nama_guru')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="form-group">
                        <label class="font-weight-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                        <div class="d-flex">
                            <div class="custom-control custom-radio mr-4">
                                <input type="radio" id="pria" name="jenis_kelamin" class="custom-control-input @error('jenis_kelamin') is-invalid @enderror" value="Pria" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'Pria' ? 'checked' : '' }} required>
                                <label class="custom-control-label" for="pria">Pria</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="wanita" name="jenis_kelamin" class="custom-control-input @error('jenis_kelamin') is-invalid @enderror" value="Wanita" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'Wanita' ? 'checked' : '' }} required>
                                <label class="custom-control-label" for="wanita">Wanita</label>
                            </div>
                        </div>
                        @error('jenis_kelamin')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Hobi -->
                    <div class="form-group">
                        <label for="hobi" class="font-weight-bold">Hobi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('hobi') is-invalid @enderror" id="hobi" name="hobi" value="{{ old('hobi', $guru->hobi) }}" placeholder="Contoh: Membaca, Menulis, Sepak Bola..." required>
                        @error('hobi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('guru.index') }}" class="btn btn-secondary mr-2">Batal</a>
                        <button type="submit" class="btn btn-warning text-dark font-weight-bold">Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
