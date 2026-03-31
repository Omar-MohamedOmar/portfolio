<aside>
    <nav>
        <div class="nav-wrapper">
            <span class="nav__close">
                <i class="fas fa-window-close"></i>
            </span>
            <div class="nav-list">
                <ul>
                    <li>
                        <a class="{{ (request()->is('admin/dashboard')) ? 'nav-active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <span><i class="fas fa-home"> </i></span>
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ (request()->is('admin/about')) ? 'nav-active' : '' }}" href="{{ route('admin.about.edit') }}">
                            <span><i class="fas fa-home"> </i></span>
                            <span>About Me</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ (request()->is('admin/services')) ? 'nav-active' : '' }}" href="{{ route('admin.services.index') }}">
                            <span><i class="fas fa-home"> </i></span>
                            <span>Services</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ (request()->is('admin/skills')) ? 'nav-active' : '' }}" href="{{ route('admin.skills.index') }}">
                            <span><i class="fas fa-home"> </i></span>
                            <span>Skills</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ (request()->is('admin/educations')) ? 'nav-active' : '' }}" href="{{ route('admin.educations.index') }}">
                            <span><i class="fas fa-home"> </i></span>
                            <span>Educations</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ (request()->is('admin/experiences')) ? 'nav-active' : '' }}" href="{{ route('admin.experiences.index') }}">
                            <span><i class="fas fa-home"> </i></span>
                            <span>Experiences</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ (request()->is('admin/projects')) ? 'nav-active' : '' }}" href="{{ route('admin.projects.index') }}">
                            <span><i class="fas fa-home"> </i></span>
                            <span>Projects</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ (request()->is('admin/testimonials')) ? 'nav-active' : '' }}" href="{{ route('admin.testimonials.index') }}">
                            <span><i class="fas fa-home"> </i></span>
                            <span>Testimonials</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ (request()->is('admin/messages')) ? 'nav-active' : '' }}" href="{{ route('admin.messages.index') }}">
                            <span><i class="fas fa-home"> </i></span>
                            <span>Messages</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ (request()->is('admin/users')) ? 'nav-active' : '' }}" href="{{ route('admin.users.index') }}">
                            <span><i class="fas fa-home"> </i></span>
                            <span>Users</span>
                        </a>
                    </li>

                </ul>
            </div>
            <div class="nav-list">
                <ul>
                    <li>
                        <a href="setting.html">
                            <span><i class="fas fa-cog "> </i></span>
                            <span>Settings</span>
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>
</aside>
