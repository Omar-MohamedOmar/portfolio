<form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.users.form', ['formMode' => 'create'])
</form>
