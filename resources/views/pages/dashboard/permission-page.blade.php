@extends('layout.sidenav-layout')
@section('admin')
@include('components.permissions.permission-list')
    @include('components.permissions.permission-delete')
    @include('components.permissions.permission-add')
    @include('components.permissions.permission-update')
    @include('components.permissions.permission-import')
@endsection