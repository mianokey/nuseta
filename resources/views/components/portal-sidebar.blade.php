@props(['active' => 'dashboard'])

<aside class="member-dashboard-sidebar" aria-label="Member portal navigation">

    {{-- Member Services --}}
    <details class="dashboard-nav-group" open>
        <summary>
            <i class="fas fa-user-group"></i>
            Member services
        </summary>

        <nav>
            <a class="{{ $active === 'dashboard' ? 'active' : '' }}"
               href="{{ route('dashboard') }}">
                <i class="fas fa-gauge-high"></i>
                Overview
            </a>

            <a class="{{ $active === 'profile' ? 'active' : '' }}"
               href="{{ route('profile.edit') }}">
                <i class="fas fa-user-pen"></i>
                My profile
            </a>

            <a href="{{ route('profile.password.edit') }}">
                <i class="fas fa-key"></i>
                Change password
            </a>

            <a class="{{ $active === 'missions' ? 'active' : '' }}"
               href="{{ route('member.missions.index') }}">
                <i class="fas fa-calendar-check"></i>
                Mission participation
            </a>

            <span>
                <i class="fas fa-envelope"></i>
                Communications
                <small>Coming soon</small>
            </span>

            <span>
                <i class="fas fa-hand-holding-heart"></i>
                Contributions
                <small>Coming soon</small>
            </span>

            <span>
                <i class="fas fa-people-group"></i>
                My group
                <small>Coming soon</small>
            </span>
        </nav>
    </details>


    {{-- Admin Tools --}}
    @canany(['MANAGE MISSIONS', 'MANAGE USERS'])

        <details class="dashboard-nav-group" open>

            <summary>
                <i class="fas fa-screwdriver-wrench"></i>
                Admin tools
            </summary>

            <nav>

                {{-- Mission Management --}}
                @can('MANAGE MISSIONS')
                    <a class="{{ $active === 'admin-missions' ? 'active' : '' }}"
                       href="{{ route('admin.missions.index') }}">
                        <i class="fas fa-calendar-days"></i>
                        Mission setup
                    </a>
                @endcan


                {{-- Roles and Permissions --}}
                @can('MANAGE USERS')

                    <a class="{{ $active === 'admin-access' ? 'active' : '' }}"
                       href="{{ route('admin.access.index') }}">
                        <i class="fas fa-user-shield"></i>
                        Roles & permissions
                    </a>

                    <a class="{{ $active === 'admin-members' ? 'active' : '' }}"
                       href="{{ route('admin.access.members.index') }}">
                        <i class="fas fa-users-gear"></i>
                        Members & roles
                    </a>

                    <a class="{{ $active === 'admin-permissions' ? 'active' : '' }}"
                       href="{{ route('admin.access.permissions.index') }}">
                        <i class="fas fa-key"></i>
                        Permissions
                    </a>

                    <a class="{{ $active === 'admin-create-user' ? 'active' : '' }}"
                       href="{{ route('admin.access.members.create') }}">
                        <i class="fas fa-user-plus"></i>
                        Create User account
                    </a>

                    <a class="{{ $active === 'admin-communications' ? 'active' : '' }}"
                       href="{{ route('admin.access.communications.index') }}">
                        <i class="fas fa-envelope-open-text"></i>
                        Communications
                    </a>

                @endcan

            </nav>

        </details>

    @endcanany

</aside>
