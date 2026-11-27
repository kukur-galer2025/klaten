@extends('layouts.admin')

@section('title', 'Tambah Jejaring')
@section('page-title', 'Tambah mentor, relawan, atau mitra')
@section('breadcrumb', 'Jejaring & Kemitraan')

@section('content')
    <p class="mb-6 flex items-center gap-2 text-sm text-navy-500"><x-icon name="info" class="h-4 w-4 text-navy-400" /> Profil yang ditambahkan pengurus langsung berstatus aktif.</p>
    <form method="POST" action="{{ route('admin.network.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.network._form')
    </form>
@endsection
