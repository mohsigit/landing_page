@extends('admin.layouts.app')

@section('content')
    <h2>Kelola Slider</h2>

    <a href="{{ route('admin.slider.create') }}" class="btn btn-primary mb-3">Tambah Slider</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sliders as $slider)
                <tr>
                    <td><img src="{{ asset('storage/'.$slider->image) }}" width="150"></td>
                    <td>{{ $slider->title }}</td>
                    <td>
                        <a href="{{ route('admin.slider.edit', $slider->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.slider.destroy', $slider->id) }}" method="POST" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus slider ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center">Belum ada slider</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
