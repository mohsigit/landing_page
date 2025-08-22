@extends('admin.layouts.app')

@section('content')
    <h2>Edit Slider</h2>

    <form method="POST" action="{{ route('admin.slider.update', $slider->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="title" class="form-control" value="{{ $slider->title }}">
        </div>
        <div class="mb-3">
            <label>Gambar Lama</label><br>
            <img src="{{ asset('storage/'.$slider->image) }}" width="200" class="mb-2">
            <input type="file" name="image" class="form-control">
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('admin.slider.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
