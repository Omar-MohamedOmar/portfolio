@extends('admin.layouts.base')
@section('content')
    <section class="users" id="users">
        <div class="titlebar">
            <h1>Users </h1>
            <button class="open-modal">New User</button>
        </div>
        @include('admin.users.create')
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
                        <option value="">Filter User</option>
                    </select>
                </div>
                <div class="relative">
                    <input class="search-input" type="text" name="search" placeholder="Search User...">
                </div>
            </div>

            <div class="user_table-heading">
                <p>Photo</p>
                <p>Name</p>
                <p>Email</p>
                <p>Actions</p>
            </div>
            <!-- item 1 -->
            @foreach ($users as $user)
                <div class="user_table-items">
                    <p>
                        <img src="{{ asset('images/' . $user->image) }}" alt="" class="user_img-list">
                    </p>
                    <p>{{ $user->name }}</p>
                    <p>{{ $user->email }}</p>
                    <div>
                        <button class="btn success open-modal">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn danger" onclick="return confirm(&quot;Confirm delete?&quot;)">
                                <i class="far fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @include('admin.users.edit')
            @endforeach

        </div>
    </section>
@endsection
