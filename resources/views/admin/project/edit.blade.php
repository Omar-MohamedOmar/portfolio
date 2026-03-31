@extends('admin.layouts.base')
@section('content')
<form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.project.form', ['formMode' => 'edit'])
</form>
@endsection
