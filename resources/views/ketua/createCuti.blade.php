@extends('layouts.app')

@section('title', 'Ajukan Cuti')

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>Ajukan Cuti Baru</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('cuti.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="jenis_cuti" class="form-label">Jenis Cuti</label>
                    <input type="text" name="jenis_cuti" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Ajukan Cuti</button>
                <a href="{{ route('dashboard.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
