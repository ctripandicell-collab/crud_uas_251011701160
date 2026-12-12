@extends('layouts.admin')
@section('title', 'Tambah Hewan')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Tambah Data Hewan</h5>
        <form action="{{ route('hewan.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('hewan._form')
        </form>
    </div>
</div>
@endsection
