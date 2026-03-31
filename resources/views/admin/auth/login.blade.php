@extends('admin.layouts.auth.base')
@section('content')
    <div class="account-container">
        <div class="account-card">
            <header>
                <h1 class="">Connect to a Portfolio account</h1>
                <p>Log into your account to post skills</p>
            </header>
            <form action="{{ route('admin.authenticate') }}" method="POST">
                @csrf
                <label>Email</label>
                <input id="email" type="email" name="email" value="" />
                @error('email')
                    <p class="alert">{{ $message }}</p>
                @enderror
                <label for="password">Password</label>
                <input id="password" type="password" name="password" value="" />
                @error('password')
                    <p class="alert">{{ $message }}</p>
                @enderror
                <button type="submit">Sign In</button>

            </form>
        </div>
    </div>
@endsection
