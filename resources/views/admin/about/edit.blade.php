@extends('admin.layouts.base')
@section('content')
    <section class="setting" id="setting">
        <div class="setting-wrapper">
            @include('admin.layouts.nav')
            <div class="setting_content">
                <section class="about" id="about">
                    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="titlebar">
                            <h1>About Me</h1>
                            <button class="secondary">
                                Update Changes
                            </button>
                        </div>
                        @include('includes.flash-messages')
                        <div class="card-wrapper">
                            <div class="wrapper_left">
                                <div class="card">
                                    <label>Full Name</label>
                                    <input type="text" name="name" value="{{ old('name', $about->name ?? '') }}" />
                                    @error('name')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror

                                    <label>Email</label>
                                    <input type="email" name="email" value="{{ old('email', $about->email ?? '') }}" />
                                    @error('email')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror

                                    <label>Phone</label>
                                    <input type="text" name="phone" value="{{ old('phone', $about->phone ?? '') }}" />
                                    @error('phone')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror

                                    <label>Address</label>
                                    <input type="text" name="address"
                                        value="{{ old('address', $about->address ?? '') }}" />
                                    @error('address')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror

                                    <label>Description</label>
                                    <textarea cols="10" rows="3" name="description">{{ old('description', $about->description ?? '') }}</textarea>
                                    @error('description')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror

                                    <label>Summary</label>
                                    <textarea cols="10" rows="2" name="summary">{{ old('summary', $about->summary ?? '') }}</textarea>
                                    @error('summary')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="card">
                                    <label>Tagline</label>
                                    <input type="text" name="tagline"
                                        value="{{ old('tagline', $about->tagline ?? '') }}" />
                                    @error('tagline')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="wrapper_right">
                                <div class="card">
                                    <label>Home Image</label>
                                    @if (!empty($about->home_image))
                                        <img src="{{ asset('images/' . $about->home_image) }}" class="avatar_img"
                                            id="homeImage-preview">
                                    @else
                                        <img src="{{ asset('images/default.png') }}" class="avatar_img"
                                            id="homeImage-preview">
                                    @endif
                                    <input accept="image/*" type="file" name="home_image"
                                        onchange="showHomeImageFile(event)">
                                    @error('home_image')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="card">
                                    <label>Banner Image</label>
                                    @if (!empty($about->banner_image))
                                        <img src="{{ asset('images/' . $about->banner_image) }}" class="avatar_img"
                                            id="bannerImage-preview">
                                    @else
                                        <img src="{{ asset('images/default.png') }}" class="avatar_img"
                                            id="bannerImage-preview">
                                    @endif
                                    <input accept="image/*" type="file" name="banner_image"
                                        onchange="showBannerImageFile(event)">
                                    @error('banner_image')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="card">
                                    <p>CV</p>
                                    <input type="file" name="cv" accept="application/pdf">
                                    @if (!empty($about->cv))
                                        <a href="{{ asset('files/' . $about->cv) }}" target="_blank">Current CV</a>
                                    @endif
                                    @error('cv')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </section>
@endsection

<script>
    function showHomeImageFile(event) {
        var input = event.target;
        var reader = new FileReader();
        reader.onload = function() {
            var dataURL = reader.result;
            var output = document.getElementById('homeImage-preview');
            output.src = dataURL;
        };
        reader.readAsDataURL(input.files[0]);
    }

    function showBannerImageFile(event) {
        var input = event.target;
        var reader = new FileReader();
        reader.onload = function() {
            var dataURL = reader.result;
            var output = document.getElementById('bannerImage-preview');
            output.src = dataURL;
        };
        reader.readAsDataURL(input.files[0]);
    }
</script>
