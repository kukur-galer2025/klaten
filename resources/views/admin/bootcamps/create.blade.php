@extends('layouts.admin')

@section('title', 'Buat Bootcamp')
@section('page-title', 'Buat bootcamp')
@section('breadcrumb', 'Bootcamp')

@section('content')
    <form method="POST" action="{{ route('admin.bootcamps.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.bootcamps._form')
    </form>
@endsection
