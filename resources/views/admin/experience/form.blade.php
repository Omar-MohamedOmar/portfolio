<div class="modal">
    <div class="modal-content">
        <h2>{{ $formMode === 'edit' ? 'Edit Experience' : 'Create Experience' }}</h2>
        <span class="close-modal">×</span>
        <hr>
        <div>
            <p>Company</p>
            <input type="text" name="company" value="{{ $experience->company ?? '' }}"/>
            @error('company')
                <p class="alert">{{ $message }}</p>
            @enderror
            <p>Period</p>
            <input type="text" name="period" value="{{ $experience->period ?? '' }}" />
            @error('period')
                <p class="alert">{{ $message }}</p>
            @enderror
            <p>Position</p>
            <input type="text" name="position" value="{{ $experience->position ?? '' }}" />
            @error('position')
                <p class="alert">{{ $message }}</p>
            @enderror
        </div>
        <hr>
        <div class="modal-footer">
            <button class="close-modal">Cancel</button>
            <button class="secondary close-modal">
                <span><i class="fa fa-spinner fa-spin"></i></span>
                {{ $formMode === 'edit' ? 'Update' : 'Save' }}
            </button>
        </div>
    </div>
</div>
