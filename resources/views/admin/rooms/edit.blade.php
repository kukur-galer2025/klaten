@extends('layouts.admin')

@section('title', 'Ubah Kamar')
@section('page-title', 'Ubah '.$room->name)
@section('breadcrumb', 'Kamar / '.$room->room_number)

@section('content')
    <form method="POST" action="{{ route('admin.rooms.update', $room) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.rooms._form')
    </form>
@endsection
