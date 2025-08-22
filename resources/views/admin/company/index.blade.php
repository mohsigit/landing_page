@extends('admin.layouts.app')

@section('content')
    <h2>Informasi Perusahaan</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.company.store') }}">
        @csrf
        <div class="mb-3">
            <label>Nama Perusahaan</label>
            <input type="text" name="company_name" class="form-control" value="{{ $info->company_name ?? '' }}">
        </div>
        <div class="mb-3">
            <label>Tentang Perusahaan</label>
            <textarea name="about" class="form-control" rows="3">{{ $info->about ?? '' }}</textarea>
        </div>
        <div class="mb-3">
            <label>Visi</label>
            <textarea name="vision" class="form-control" rows="2">{{ $info->vision ?? '' }}</textarea>
        </div>
        <div class="mb-3">
            <label>Misi</label>
            <textarea name="mission" class="form-control" rows="2">{{ $info->mission ?? '' }}</textarea>
        </div>
        <div class="mb-3">
            <label>No. Telepon</label>
            <input type="text" name="phone" class="form-control" value="{{ $info->phone ?? '' }}">
        </div>
        <div class="mb-3">
            <label>No. WhatsApp</label>
            <input type="text" name="whatsapp" class="form-control" value="{{ $info->whatsapp ?? '' }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $info->email ?? '' }}">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="address" class="form-control" value="{{ $info->address ?? '' }}">
        </div>
        <div class="mb-3">
            <label>Google Maps Embed Link</label>
            <input type="text" name="google_maps" class="form-control" value="{{ $info->google_maps ?? '' }}">
            <small class="text-muted">Masukkan URL embed dari Google Maps</small>
        </div>
        <button class="btn btn-success">Simpan</button>
    </form>
@endsection
