<section class="about" id="project">
    <div class="titlebar">
        <h1>{{ $formMode === 'edit' ? 'Edit Project' : 'Create Project' }}</h1>
    </div>
    <div class="card-wrapper">
        <div class="wrapper_left">
            <div class="card">
                <label>Title</label>
                <input type="text" name="title" value="{{ $project->title ?? '' }}" />
                @error('title')
                    <p class="alert">{{ $message }}</p>
                @enderror

                <label>Description</label>
                <textarea cols="10" rows="5" name="description">{{ $project->description ?? '' }}</textarea>
                @error('description')
                    <p class="alert">{{ $message }}</p>
                @enderror
                <label>Link</label>
                <input type="text" name="link" value="{{ $project->link ?? '' }}" />
                @error('link')
                    <p class="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="wrapper_right">
            <div class="card">
                <img src="{{ asset('images/' . $project->image) }}" alt="" class="project_img"
                    id="file-preview-image">
                <input type="file" name="image" accept="image/*" onchange="showImageFile(event)">
                @error('image')
                    <p class="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

    </div>
    <div class="titlebar">
        <h1></h1>
        <button>{{ $formMode === 'edit' ? 'Update Project' : 'Save Project' }}</button>
    </div>
</section>

<script>
    function showImageFile(event) {
        var input = event.target;
        var reader = new FileReader();
        reader.onload = function() {
            var dataURL = reader.result;
            var output = document.getElementById('file-preview-image');
            output.src = dataURL;
        };
        reader.readAsDataURL(input.files[0]);
    }
</script>
