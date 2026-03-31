<div class="modal">
    <div class="modal-content">
        <h2>{{ $formMode === 'edit' ? 'Edit Education' : 'Create Education' }}</h2>
        <span class="close-modal">×</span>
        <hr>
        <div>
            <label>Institution</label>
            <input type="text" name="institution" value="{{ $education->institution ?? '' }}"/>
            @error('institution')
                <p class="alert">{{ $message }}</p>
            @enderror
            <label>Period</label>
            <input type="text" name="period" value="{{ $education->period ?? '' }}"/>
            @error('period')
                <p class="alert">{{ $message }}</p>
            @enderror
            <label>Degree</label>
            <input type="text" name="degree" value="{{ $education->degree ?? '' }}"/>
            @error('degree')
                <p class="alert">{{ $message }}</p>
            @enderror
            <label>Department</label>
            <input type="text" name="department" value="{{ $education->department ?? '' }}"/>
            @error('department')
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
