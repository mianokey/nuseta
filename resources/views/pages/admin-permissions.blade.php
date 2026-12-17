@extends('layouts.app')

@section('title', 'Permissions | NUSETA')

@section('content')

@php
    $totalPermissions = $permissions->count();
@endphp

<section class="member-dashboard-page admin-permissions-page">
    <div class="container member-dashboard-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Admin tools', 'url' => route('dashboard')],
            ['label' => 'Permissions']
        ]" />

        <div class="member-dashboard-layout">

            <x-portal-sidebar active="admin-permissions" />

            <main class="member-dashboard-main">

                {{-- Heading and Create Form --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">

                    <div class="permissions-heading mb-0">
                        <div>
                            <span class="permissions-kicker">
                                <i class="fas fa-shield-halved"></i>
                                ADMINISTRATION
                            </span>
                            <h1>Permissions</h1>
                            <p>Manage system access controls.</p>
                        </div>
                    </div>

                    <form method="POST"
                          action="{{ route('admin.access.permissions.store') }}"
                          class="d-flex align-items-center gap-2 flex-grow-1"
                          style="max-width: 460px;">
                        @csrf

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="New permission name..."
                            value="{{ old('name') }}"
                            maxlength="100"
                            required
                        >

                        <button type="submit" class="permissions-primary-btn text-nowrap">
                            <i class="fas fa-plus"></i>
                            Add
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

                {{-- Permissions List --}}
                <div class="permissions-list-card">

                    {{-- Listing Title and Search in One Row --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">

                        <div class="permissions-list-heading mb-0">
                            <div>
                                <h2>All permissions</h2>
                                <p>
                                    {{ $totalPermissions }}
                                    {{ Str::plural('permission', $totalPermissions) }} registered
                                </p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-grow-1 justify-content-end">

                            <div class="permissions-search" style="max-width: 280px;">
                                <i class="fas fa-search"></i>
                                <input
                                    type="search"
                                    id="permissionSearch"
                                    placeholder="Search permissions..."
                                    aria-label="Search permissions"
                                >
                            </div>

                            <span class="permissions-total-badge">
                                {{ $totalPermissions }}
                            </span>

                        </div>

                    </div>

                    {{-- Table --}}
                    <div class="table-responsive permissions-table-wrapper">

                        <table class="permissions-table">

                            <thead>
                                <tr>
                                    <th>PERMISSION</th>
                                    <th>ROLE ASSIGNMENTS</th>
                                    <th>STATUS</th>
                                    <th class="text-end">ACTIONS</th>
                                </tr>
                            </thead>

                            <tbody id="permissionsTableBody">

                                @forelse ($permissions as $permission)

                                    <tr class="permission-row">

                                        <td>
                                            <form
                                                method="POST"
                                                action="{{ route('admin.access.permissions.update', $permission) }}"
                                                class="permission-rename-form"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <div class="permission-name-wrapper">
                                                    <input
                                                        type="text"
                                                        name="name"
                                                        value="{{ strtoupper($permission->name) }}"
                                                        maxlength="100"
                                                        required
                                                        aria-label="Permission name"
                                                        class="permission-name-input"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="permission-save-btn"
                                                        title="Save permission name"
                                                        aria-label="Save permission name"
                                                    >
                                                        <i class="fas fa-floppy-disk"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </td>

                                        <td>
                                            <div class="permission-role-count">
                                                <i class="fas fa-users"></i>
                                                <strong>{{ $permission->roles_count }}</strong>
                                                <span>{{ Str::plural('role', $permission->roles_count) }}</span>
                                            </div>
                                        </td>

                                        <td>
                                            @if ($permission->roles_count > 0)
                                                <span class="permission-status assigned">
                                                    <span></span>
                                                    Assigned
                                                </span>
                                            @else
                                                <span class="permission-status unused">
                                                    <span></span>
                                                    Unused
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="permission-actions">

                                                @if ($permission->roles_count === 0)

                                                    <form
                                                        method="POST"
                                                        action="{{ route('admin.access.permissions.destroy', $permission) }}"
                                                        class="permission-delete-form"
                                                        onsubmit="return confirm('Are you sure you want to delete this permission? This action cannot be undone.');"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="permission-delete-btn"
                                                            title="Delete permission"
                                                            aria-label="Delete permission"
                                                        >
                                                            <i class="fas fa-trash-can"></i>
                                                        </button>
                                                    </form>

                                                @else

                                                    <span class="permission-protected">
                                                        <i class="fas fa-lock"></i>
                                                        In use
                                                    </span>

                                                @endif

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            No permissions registered yet.
                                        </td>
                                    </tr>

                                @endforelse

                                <tr id="permissionsNoSearchResults" style="display:none;">
                                    <td colspan="4" class="text-center py-4">
                                        No matching permissions found.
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

    const searchInput = document.getElementById('permissionSearch');
    const tableBody = document.getElementById('permissionsTableBody');
    const noResults = document.getElementById('permissionsNoSearchResults');

    if (!searchInput || !tableBody) return;

    const rows = Array.from(
        tableBody.querySelectorAll('tr.permission-row')
    );

    function filterPermissions() {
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

    searchInput.addEventListener('input', filterPermissions);

});
</script>

@endsection