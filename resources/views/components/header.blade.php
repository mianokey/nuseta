<header class="site-header {{ Auth::check() ? 'portal-header' : '' }}" id="siteHeader">
    <div class="container-fluid site-header-inner">
        <a href="{{ route('home') }}" class="site-brand" aria-label="NUSETA Home">
            <img src="{{ asset('assets/images/nuseta-logo.png') }}" alt="NUSETA — Noble Use Servants Evangelism Team and Associates" class="site-brand-logo">
        </a>
        <button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="mainNavigation">
            <span></span><span></span><span></span>
        </button>
        <nav class="main-navigation" id="mainNavigation" aria-label="Main navigation">
            <a href="{{ route('home') }}" class="nav-link active">Home</a>
            <a href="#about" class="nav-link">About <i class="fas fa-angle-down"></i></a>
            <a href="#missions" class="nav-link">Missions <i class="fas fa-angle-down"></i></a>
            <a href="#our-work" class="nav-link">Our Work <i class="fas fa-angle-down"></i></a>
            <a href="#stories" class="nav-link">Stories <i class="fas fa-angle-down"></i></a>
            <a href="#gallery" class="nav-link">Resources <i class="fas fa-angle-down"></i></a>
            <a href="#contact" class="nav-link">Contact</a>
            @guest
                <a href="{{ route('login') }}" class="nav-link nav-account-link">Sign in</a>
                <a href="{{ route('register') }}" class="nav-link nav-account-link">Join NUSETA</a>
            @else
                <div class="dropdown nav-user-dropdown">
                    <button class="nav-member-name dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open account menu">
                        <i class="fas fa-circle-user" aria-hidden="true"></i>
                        <span>{{ str(Auth::user()->name)->before(' ') }} - {{ Auth::user()->nuseta_id ?: 'ID pending' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end nav-user-menu">
                        <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-gauge-high"></i> Dashboard</a></li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user-pen"></i> My profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item nav-signout-item"><i class="fas fa-right-from-bracket"></i> Sign out</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endguest
            <a href="#get-involved" class="nav-cta">Donate <i class="fas fa-heart"></i></a>
        </nav>
    </div>
</header>
