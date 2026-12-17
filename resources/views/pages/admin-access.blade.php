
@extends('layouts.app')

@section('title', 'Roles | NUSETA')

@section('content')

@php
    $totalRoles = $roles->count();
@endphp

<section class="member-dashboard-page admin-management-page">
    <div class="container member-dashboard-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Admin tools', 'url' => route('dashboard')],
            ['label' => 'Roles']
        ]" />

        <div class="member-dashboard-layout">

            <x-portal-sidebar active="admin-access" />

            <main class="member-dashboard-main">

                {{-- Heading and Create Role --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">

                    <div class="permissions-heading mb-0">
                        <div>
                            <span class="permissions-kicker">
                                <i class="fas fa-shield-halved"></i>
                                ADMINISTRATION
                            </span>

                            <h1>Roles</h1>
                            <p>Manage member roles and access permissions.</p>
                        </div>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('admin.access.roles.store') }}"
                        class="d-flex align-items-center gap-2 flex-grow-1"
                        style="max-width: 460px;"
                    >
                        @csrf

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            required
                            maxlength="100"
                            value="{{ old('name') }}"
                            placeholder="New role name..."
                            aria-label="New role name"
                        >

                        <button type="submit" class="permissions-primary-btn text-nowrap">
                            <i class="fas fa-plus"></i>
                            Add role
                        </button>
                    </form>

                </div>

                {{-- Notifications --}}
                @if (session('status'))
                    <div class="permissions-alert permissions-alert-success" role="status">
                        <i class="fas fa-circle-check"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="permissions-alert permissions-alert-error" role="alert">
                        <i class="fas fa-circle-exclamation"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                {{-- Roles Listing --}}
                <div class="permissions-list-card">

                    {{-- Heading and Search --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">

                        <div class="permissions-list-heading mb-0">
                            <div>
                                <h2>All roles</h2>
                                <p>
                                    {{ $totalRoles }}
                                    {{ Str::plural('role', $totalRoles) }} registered
                                </p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-grow-1 justify-content-end">

                            <div class="permissions-search" style="max-width: 280px;">
                                <i class="fas fa-search"></i>

                                <input
                                    type="search"
                                    id="roleSearch"
                                    placeholder="Search roles..."
                                    aria-label="Search roles"
                                >
                            </div>

                            <span class="permissions-total-badge">
                                {{ $totalRoles }}
                            </span>

                        </div>

                    </div>

                    {{-- Roles Table --}}
                    <div class="table-responsive permissions-table-wrapper">

                        <table class="permissions-table">

                            <thead>
                                <tr>
                                    <th>ROLE</th>
                                    <th>MEMBERS</th>
                                    <th>STATUS</th>
                                    <th class="text-end">ACTIONS</th>
                                </tr>
                            </thead>

                            <tbody id="rolesTableBody">

                                @forelse ($roles as $role)

                                    <tr class="role-row">

                                        {{-- Role Name --}}
                                        <td>
                                            <form
                                                method="POST"
                                                action="{{ route('admin.access.roles.update', $role) }}"
                                                class="permission-rename-form"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <div class="permission-name-wrapper">

                                                    <div class="permission-name-icon">
                                                        <i class="fas fa-user-shield"></i>
                                                    </div>

                                                    <input
                                                        type="text"
                                                        name="name"
                                                        value="{{ $role->name }}"
                                                        maxlength="100"
                                                        required
                                                        aria-label="Role name"
                                                        class="permission-name-input"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="permission-save-btn"
                                                        title="Save role name"
                                                        aria-label="Save role name"
                                                    >
                                                        <i class="fas fa-floppy-disk"></i>
                                                    </button>

                                                </div>
                                            </form>
                                        </td>

                                        {{-- Members --}}
                                        <td>
                                            <div class="permission-role-count">
                                                <i class="fas fa-users"></i>
                                                <strong>{{ $role->users_count }}</strong>
                                                <span>{{ Str::plural('member', $role->users_count) }}</span>
                                            </div>
                                        </td>

                                        {{-- Status --}}
                                        <td>
                                            @if ((int) $role->users_count > 0)
                                                <span class="permission-status assigned">
                                                    <span></span>
                                                    In use
                                                </span>
                                            @else
                                                <span class="permission-status unused">
                                                    <span></span>
                                                    Unassigned
                                                </span>
                                            @endif
                                        </td>


{{-- Actions --}}
<td>
    <div class="permission-actions">

        <a
            href="{{ route('admin.access.roles.permissions.edit', $role) }}"
            class="role-action-btn role-action-permissions"
            title="Manage permissions"
            aria-label="Manage permissions"
        >
            <i class="fas fa-key"></i>
        </a>

        @if ((int) $role->users_count === 0)

            <form
                method="POST"
                action="{{ route('admin.access.roles.destroy', $role) }}"
                class="permission-delete-form"
                onsubmit="return confirm('Are you sure you want to delete this role? This action cannot be undone.');"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="role-action-btn role-action-delete"
                    title="Delete role"
                    aria-label="Delete role"
                >
                    <i class="fas fa-trash-can"></i>
                </button>
            </form>

        @else

            <span class="role-action-locked" title="Role is assigned to members">
                <i class="fas fa-lock"></i>
                Assigned
            </span>

        @endif

    </div>
</td>



                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            No roles registered yet.
                                        </td>
                                    </tr>

                                @endforelse

                                <tr id="rolesNoSearchResults" style="display:none;">
                                    <td colspan="4" class="text-center py-4">
                                        No matching roles found.
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                    </div>

                </div>

            </main>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('roleSearch');
    const tableBody = document.getElementById('rolesTableBody');
    const noResults = document.getElementById('rolesNoSearchResults');

    if (!searchInput || !tableBody) return;

    const rows = Array.from(
        tableBody.querySelectorAll('tr.role-row')
    );

    function filterRoles() {

        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        rows.forEach(function (row) {

            const matches = row.textContent.toLowerCase().includes(query);

            row.style.display = matches ? '' : 'none';

            if (matches) visibleCount++;
        });

        if (noResults) {
            noResults.style.display =
                rows.length > 0 && visibleCount === 0 ? '' : 'none';
        }
    }

    searchInput.addEventListener('input', filterRoles);

});
</script>

@endsection