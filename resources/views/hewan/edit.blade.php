@extends('layouts.admin')
@section('title', 'Edit Hewan')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Edit Data Hewan #{{ $hewan->id_hewan }}</h5>
        <form action="{{ route('hewan.update', $hewan) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf @method('PUT')
            @include('hewan._form')
        </form>
    </div>
</div>
@endsection
