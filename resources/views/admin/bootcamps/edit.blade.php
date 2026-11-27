@extends('layouts.admin')

@section('title', 'Ubah Bootcamp')
@section('page-title', 'Ubah bootcamp')
@section('breadcrumb', 'Bootcamp / '.$bootcamp->title)

@section('content')
    <form method="POST" action="{{ route('admin.bootcamps.update', $bootcamp) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.bootcamps._form')
    </form>
@endsection
