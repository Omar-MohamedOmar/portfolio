<div class="modal">
    <div class="modal-content">
        <h2>{{ $formMode === 'edit' ? 'Edit Service' : 'Create Service' }}</h2>
        <span class="close-modal">×</span>
        <hr>
        <div>
            <label>Service Name</label>
            <input type="text" name="name" value="{{ $service->name ?? '' }}"/>
            @error('name')
                <p class="alert">{{ $message }}</p>
            @enderror

            <label>Icon Class <span style="color:#006fbb;">(Find your suitable icon: Font
                    Awesome)</span></label>

            <input type="text" name="icon" value="{{ $service->icon ?? '' }}"/>
            @error('icon')
                <p class="alert">{{ $message }}</p>
            @enderror
            <label>Description</label>
            <textarea cols="10" rows="5" name="description">{{ $service->description ?? '' }}</textarea>
            @error('description')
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
