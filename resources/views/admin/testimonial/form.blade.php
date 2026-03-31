<section class="about">
    <div class="titlebar">
        <h1>{{ $formMode === 'edit' ? 'Edit Testimonial' : 'Create Testimonial' }} </h1>
    </div>
    <div class="card-wrapper">
        <div class="wrapper_left">
            <div class="card">
                <label>Name</label>
                <input type="text" name="name" value="{{ $testimonial->name ?? '' }}"/>
                @error('name')
                    <p class="alert">{{ $message }}</p>
                @enderror
                <label>Function</label>
                <input type="text" name="function" value="{{ $testimonial->function ?? '' }}"/>
                @error('function')
                    <p class="alert">{{ $message }}</p>
                @enderror
                <label>Testimony</label>
                <textarea cols="10" rows="5" name="testimony">{{ $testimonial->testimony ?? '' }}</textarea>
                @error('testimony')
                    <p class="alert">{{ $message }}</p>
                @enderror

                <label>Rating</label>
                <input type="text" name="rating" value="{{ $testimonial->rating ?? '' }}"/>
                @error('rating')
                    <p class="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="wrapper_right">
            <div class="card">
                <img src="{{ isset($testimonial) ? asset('images/'.$testimonial->image) : '' }}" class="avatar_img" id="file-preview-image" alt="">
                <input type="file"name="image" accept="image/*" onchange="showImageFile(event)">
                @error('image')
                    <p class="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

    </div>
    <div class="titlebar">
        <h1></h1>
        <button>{{ $formMode === 'edit' ? 'Update Testimonial' : 'Create Testimonial' }}</button>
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
