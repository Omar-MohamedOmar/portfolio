@extends('admin.layouts.base')
@section('content')
<form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.project.form', ['formMode' => 'create'])
</form>
@endsection
