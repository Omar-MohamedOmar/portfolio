<form action="{{ route('admin.skills.store') }}" method="POST">
    @csrf
    @include('admin.skill.form', ['formMode' => 'create'])
</form>
