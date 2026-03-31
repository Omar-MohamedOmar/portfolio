<div class="modal ">
    <div class="modal-content">
        <h2>{{ $formMode === 'edit' ? 'Edit User' : 'Create User' }}</h2>
        <span class="close-modal">×</span>
        <hr>
        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{ $user->name ?? '' }}"/>
            @error('name')
                <p class="alert">{{ $message }}</p>
            @enderror
            <label>Email</label>
            <input type="text" name="email" value="{{ $user->email ?? '' }}"/>
            @error('email')
                <p class="alert">{{ $message }}</p>
            @enderror
            <label>Bio</label>
            <textarea cols="20" rows="3" name="bio">{{ $user->bio ?? ''}}</textarea>

            <label>Password (Please leave this input empty, if you don't need to change password)</label>
            <input type="password" id="password" name="password">
            @error('password')
                <p class="alert">{{ $message }}</p>
            @enderror
        </div>
        <hr>
        <div class="modal-footer">
            <button class="close-modal">
                Cancel
            </button>
            <button class="secondary close-modal">
                <span><i class="fa fa-spinner fa-spin"></i></span>
                {{ $formMode === 'edit' ? 'Update' : 'Save' }}
            </button>
        </div>
    </div>
</div>
