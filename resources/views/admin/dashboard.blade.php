@extends('admin.layouts.app')

@section('content')
    <h1>Dashboard</h1>
    <p>Selamat datang, {{ session('admin_name') }}.</p>
@endsection