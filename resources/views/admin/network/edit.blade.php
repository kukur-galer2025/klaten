@extends('layouts.admin')

@section('title', 'Ubah '.$profile->name)
@section('page-title', 'Ubah profil jejaring')
@section('breadcrumb', 'Jejaring / '.$profile->name)

@section('content')
    <form method="POST" action="{{ route('admin.network.update', $profile) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.network._form')
    </form>
@endsection
