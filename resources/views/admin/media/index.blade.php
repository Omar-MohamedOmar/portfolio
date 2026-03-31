@extends('admin.layouts.base')
@section('content')
    <section class="setting" id="setting">
        <div class="setting-wrapper">
            @include('admin.layouts.nav')
            <div class="setting_content">
                <section class="about" id="about">
                    <div class="titlebar">
                        <h1>Medias</h1>
                    </div>
                    @include('includes.flash-messages')
                    <div class="card-wrappere">
                        <div class="card">
                            <h2>Social media</h2>
                            <div class="social_table-heading">
                                <p>Link</p>
                                <p>Icon</p>
                                <p></p>
                            </div>
                            <!-- item 1 -->
                            @foreach ($medias as $media)
                                <div class="social_table-items">
                                    <p>{{ $media->link }}</p>
                                    <button class="service_table-icon">
                                        <i class="{{ $media->icon }}"></i>
                                    </button>
                                    <form action="{{ route('admin.medias.destroy', $media) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                    <button type="submit" onclick="return confirm(&quot;Confirm delete?&quot;)">
                                        delete
                                    </button>
                                    </form>
                                </div>
                            @endforeach
                            <br>
                            <form action="{{ route('admin.medias.store') }}" method="POST">
                                @csrf
                                <div class="social_table-heading">
                                    <p>Link</p>
                                    <span style="color:#006fbb;">(Find your icon class: Font Awesome)</span>
                                    <p></p>
                                </div>
                                <p></p>
                                <div class="social_table-items">
                                    <input type="text" name="link" />
                                    @error('link')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror
                                    <input type="text" name="icon" />
                                    @error('icon')
                                        <p class="alert">{{ $message }}</p>
                                    @enderror
                                    <button type="submit">
                                        Add Media
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>
@endsection
