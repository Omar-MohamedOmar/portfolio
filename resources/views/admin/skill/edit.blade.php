<form action="{{ route('admin.skills.update', $skill) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin.skill.form', ['formMode' => 'edit'])
</form>
