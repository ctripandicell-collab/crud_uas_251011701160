@extends('layouts.admin')
@section('title', 'Data Hewan')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Data Hewan Peliharaan</h5>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('hewan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Data</a>
            <a href="{{ route('hewan.pdf') }}" class="btn btn-secondary"><i class="bi bi-file-earmark-pdf me-1"></i>Export PDF</a>
        </div>

        <div class="table-responsive">
            <table id="tabel" class="table table-striped table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>No</th><th>ID Hewan</th><th>Gambar</th><th>Nama Hewan</th><th>Jenis</th>
                        <th>Usia</th><th>Pemilik</th><th>Ras/Spesies</th><th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($hewans as $h)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $h->id_hewan }}</td>
                        <td><img src="{{ $h->gambar_url }}" class="thumb" alt="{{ $h->nama_hewan }}"></td>
                        <td>{{ $h->nama_hewan }}</td>
                        <td><span class="badge bg-primary">{{ $h->jenis }}</span></td>
                        <td>{{ $h->usia }} thn</td>
                        <td>{{ $h->pemilik }}</td>
                        <td>{{ $h->ras_spesies }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('hewan.show', $h) }}" class="btn btn-info btn-sm text-white" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('hewan.edit', $h) }}" class="btn btn-success btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('hewan.destroy', $h) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus data {{ addslashes($h->nama_hewan) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#tabel').DataTable({
        columnDefs: [{ orderable: false, targets: [2, 8] }],
        language: {
            search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data', zeroRecords: 'Data tidak ditemukan',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });
</script>
@endpush
