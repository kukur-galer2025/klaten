@extends('layouts.admin')

@section('title', 'Ubah Transaksi')
@section('page-title', 'Ubah transaksi')
@section('breadcrumb', 'Buku Kas / '.$record->record_code)

@section('content')
    <form method="POST" action="{{ route('admin.financial.update', $record) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.financial._form')
    </form>
@endsection
