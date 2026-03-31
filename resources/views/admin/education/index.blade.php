@extends('admin.layouts.base')
@section('content')
    <section class="educations" id="educations">
        <div class="titlebar">
            <h1>Educations </h1>
            <button class="open-modal">New Education</button>
        </div>
        @include('admin.education.create')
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
                        <option value="">Filter Education</option>
                    </select>
                </div>
                <div class="relative">
                    <input class="search-input" type="text" name="search" placeholder="Search Education...">
                </div>
            </div>

            <div class="education_table-heading">
                <p>Institution</p>
                <p>Period</p>
                <p>Degree</p>
                <p>Department</p>
                <p>Actions</p>
            </div>
            <!-- item 1 -->
            @foreach ($educations as $education)
                <div class="education_table-items">
                    <p>{{ $education->institution }}</p>
                    <p>{{ $education->period }}</p>
                    <p>{{ $education->degree }}</p>
                    <p>{{ $education->department }}</p>
                    <div>
                        <button class="btn-icon success open-modal">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <form id="{{ $education->id }}" action="{{ route('admin.educations.destroy', $education) }}"
                            method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-icon danger" type="submit"
                                onclick="return confirm(&quot;Confirm delete?&quot;)">
                                <i class="far fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @include('admin.education.edit')
            @endforeach

        </div>

    </section>
@endsection
