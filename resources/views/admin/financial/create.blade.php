@extends('layouts.admin')

@section('title', 'Catat Transaksi')
@section('page-title', 'Catat transaksi')
@section('breadcrumb', 'Buku Kas')

@section('content')
    <form method="POST" action="{{ route('admin.financial.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.financial._form')
    </form>
@endsection
