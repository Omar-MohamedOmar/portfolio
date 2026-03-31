<div class="setting_nav">
    <div class="setting-titlebar">
        <img src="{{ asset('assets/img/avatar.jpg') }}" alt="" class="setting-avatar">
        <p>Natalia Brakux</p>
    </div>
    <nav class="nav">
        <div class="nav-setting-wrapper">
            <div class="nav-list">
                <ul class="nav-list-item-setting">
                    <li>
                        <a href="{{ route('admin.about.edit') }}"
                            class="{{ request()->is('admin/about') ? 'nav-active' : '' }}">
                            <span><i class="fas fa-cog"></i></span>
                            <span>About Me</span>
                        </a>
                    </li>
                </ul>
                <ul class="nav-list-item-setting">
                    <li>
                        <a href="{{ route('admin.medias.index') }}"
                            class="{{ request()->is('admin/medias') ? 'nav-active' : '' }}">
                            <span><i class="fas fa-cog"></i></span>
                            <span>My social Media</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>
