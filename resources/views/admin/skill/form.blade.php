<div class="modal ">
    <div class="modal-content">
        <h2>{{ $formMode === 'edit' ? 'Edit Skill' : 'Create Skill' }}</h2>
        <span class="close-modal">×</span>
        <hr>
        <div>
            <p>Name</p>
            <input type="text" name="name" value="{{ $skill->name ?? '' }}"/>
            @error('name')
                <p class="alert">{{ $message }}</p>
            @enderror

            <p>Proficiency</p>
            <input type="text" name="proficiency" value="{{ $skill->proficiency ?? '' }}"/>
            @error('proficiency')
                <p class="alert">{{ $message }}</p>
            @enderror

            <p>Service</p>
            <select class="inputSelect" name="service_id" id="service_id">
                <option value="" style="display:none">Select Service</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}" {{ old('service_id', $skill->service_id ?? '') == $service->id ? 'selected' : '' }}>{{ $service->name }}</option>
                @endforeach
            </select>
            @error('service_id')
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
