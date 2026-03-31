<header>
    <nav>
        <ul>
            <li><img src="../assets/img/logo.png" alt=""></li>
        </ul>
        <ul class="header-profile">

            @if (Auth::user())
                <li class="avatar-item">
                    @if (Auth::user()->image)
                        <img src="{{ asset('images/' . Auth()->user->image) }}" alt="" class="avatar-img">
                    @else
                        <img src="{{ asset('images/default.png') }}" alt="" class="avatar-img">
                    @endif
                </li>
            @endif

            <li>
                @if (Auth::user()?->email)
                    <span>{{ Auth::user()?->email }}</span>
                @else
                    <span>omar.com</span>
                @endif
            </li>
        </ul>
    </nav>
    <span class="header-profile-nav">
        <span> <i class="fa fa-sort-up"></i></span>
        <ul>
            <li><a href="profile.html">Profile</a></li>
            <hr class="hr">
            <li><a href="#">Message</a></li>
            <hr class="hr">
            <li>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); this.parentElement.submit();">
                        Logout
                    </a>
                </form>
            </li>
        </ul>
    </span>
</header>
