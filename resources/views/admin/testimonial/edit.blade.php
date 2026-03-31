@extends('admin.layouts.base')
@section('content')
<form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.testimonial.form', ['formMode' => 'edit'])
</form>
@endsection
