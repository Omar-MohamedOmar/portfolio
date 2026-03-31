<form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.testimonial.form', ['formMode' => 'create'])
</form>
