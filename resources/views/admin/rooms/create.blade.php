@extends('layouts.admin')

@section('title', 'Tambah Kamar')
@section('page-title', 'Tambah kamar')
@section('breadcrumb', 'Kamar')

@section('content')
    <form method="POST" action="{{ route('admin.rooms.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.rooms._form')
    </form>
@endsection
