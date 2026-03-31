<form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.users.form', ['formMode' => 'edit'])
</form>
