@extends('layouts.app')

@section('title', 'Role Permissions | NUSETA')

@section('content')
<section class="member-dashboard-page"><div class="container member-dashboard-container">
    <x-portal-breadcrumbs :items="[['label' => 'Roles & permissions', 'url' => route('admin.access.index')], ['label' => 'Assign permissions']]" />
    <div class="member-dashboard-layout"><x-portal-sidebar active="admin-access" /><main class="member-dashboard-main">
        <div class="portal-page-heading"><span class="section-kicker">ACCESS CONTROL</span><h1>Manage role permissions</h1><p>Select a role, then grant or revoke its permissions.</p></div>
        <section class="admin-access-panel">
            <div class="member-access-status"><strong>Role being updated:</strong> {{ $role->name }}</div>
            <form method="POST" action="{{ route('admin.access.roles.permissions.update', $role) }}">@csrf @method('PATCH')
                <fieldset class="admin-permission-list">
                    <legend>Choose permissions</legend>
                    @forelse ($permissions as $permission)
                        <label><input type="checkbox" name="permissions[]" value="{{ $permission->id }}" @checked($role->permissions->contains('id', $permission->id))> {{ $permission->name }}</label>
                    @empty
                        <p>No permissions have been created yet.</p>
                    @endforelse
                </fieldset>
                <div class="admin-form-actions"><a href="{{ route('admin.access.index') }}" class="btn btn-outline-secondary">Back</a><button type="submit" class="btn btn-nuseta">Save permissions</button></div>
            </form>
        </section>
    </main></div>
</div></section>
@endsection
