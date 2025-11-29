@extends('layout.sidenav-layout')
@section('admin')

    @include('components.roles.role-list')
    @include('components.roles.role-add')
    @include('components.roles.role-update')
    @include('components.roles.role-delete')
  
@endsection