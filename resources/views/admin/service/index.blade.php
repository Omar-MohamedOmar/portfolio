@extends('admin.layouts.base')
@section('content')
    <section class="services" id="services">
        <div class="titlebar">
            <h1>Services</h1>
            <button class="open-modal">New Service</button>
        </div>
        @include('admin.service.create')
        @include('includes.flash-messages')
        <div class="table">
            <div class="table-filter">
                <div>
                    <ul class="table-filter-list">
                        <li>
                            <p class="table-filter-link link-active">All</p>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="table-search">
                <div>
                    <select class="search-select" name="" id="">
                        <option value="">Filter Service</option>
                    </select>
                </div>
                <div class="relative">
                    <input class="search-input" type="text" name="search" placeholder="Search Service...">
                </div>
            </div>
            <div class="service_table-heading">
                <p>Title</p>
                <p>Icon</p>
                <p>Description</p>
                <p>Actions</p>
            </div>
            @foreach ($services as $service)
                <div class="service_table-items">
                    <p>{{ $service->name }}</p>
                    <button class="service_table-icon">
                        <i class="{{ $service->icon }}"></i>
                    </button>
                    <p>{{ $service->description }}</p>
                    <div>
                        <button class="btn-icon success open-modal">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-icon danger" type="submit" onclick="return confirm(&quot;Confirm delete?&quot;)">
                                <i class="far fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @include('admin.service.edit')
            @endforeach


        </div>


    </section>
@endsection
