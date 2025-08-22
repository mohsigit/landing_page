@extends('admin.layouts.app')

@section('content')
    <h2>Edit Produk</h2>

    <form method="POST" action="{{ route('admin.product.update', $product->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control">{{ $product->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Gambar Lama</label><br>
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" width="150" class="mb-2">
            @endif
            <input type="file" name="image" class="form-control">
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
