@extends('admin.layouts.app')

@section('content')
    <h2>Tambah Slider</h2>

    <form method="POST" action="{{ route('admin.slider.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="title" class="form-control">
        </div>
        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.slider.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
