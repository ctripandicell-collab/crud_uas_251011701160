@extends('layouts.admin')
@section('title', 'Detail Hewan')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold mb-4">Detail Hewan</h5>
        <div class="row g-4">
            <div class="col-md-4">
                <img src="{{ $hewan->gambar_url }}" class="img-fluid rounded" alt="{{ $hewan->nama_hewan }}">
            </div>
            <div class="col-md-8">
                <table class="table">
                    <tr><th style="width:180px">ID Hewan</th><td>{{ $hewan->id_hewan }}</td></tr>
                    <tr><th>Nama Hewan</th><td>{{ $hewan->nama_hewan }}</td></tr>
                    <tr><th>Jenis</th><td>{{ $hewan->jenis }}</td></tr>
                    <tr><th>Usia</th><td>{{ $hewan->usia }} tahun</td></tr>
                    <tr><th>Pemilik</th><td>{{ $hewan->pemilik }}</td></tr>
                    <tr><th>Ras/Spesies</th><td>{{ $hewan->ras_spesies }}</td></tr>
                </table>
                <a href="{{ route('hewan.edit', $hewan) }}" class="btn btn-success">Edit</a>
                <a href="{{ route('hewan.index') }}" class="btn btn-light border">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
