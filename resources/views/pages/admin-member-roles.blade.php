@extends('layouts.app')
@section('title', 'Members & Roles | NUSETA')
@section('content')
<section class="member-dashboard-page"><div class="container member-dashboard-container">
    <x-portal-breadcrumbs :items="[['label' => 'Admin tools', 'url' => route('dashboard')], ['label' => 'Members & roles']]" />
    <div class="member-dashboard-layout"><x-portal-sidebar active="admin-members" /><main class="member-dashboard-main">
        <div class="portal-page-heading"><span class="section-kicker">ADMINISTRATION</span><h1>Members & roles</h1><p>Find a member and assign or update their access roles.</p></div>
        @if (session('status'))<div class="member-access-status" role="status">{{ session('status') }}</div>@endif
        <form method="GET" action="{{ route('admin.access.members.index') }}" class="admin-table-create"><div class="member-field"><label for="member-search">Find a member</label><input id="member-search" name="search" value="{{ $search }}" placeholder="Name, email, mobile, or NUSETA ID"></div><button class="btn btn-nuseta" type="submit"><i class="fas fa-magnifying-glass"></i> Search</button></form>
        <div class="table-responsive"><table class="table table-hover align-middle admin-simple-table"><thead><tr><th>Member</th><th>Current roles</th><th>Assign roles</th></tr></thead><tbody>
            @forelse ($members as $member)<tr><td><strong>{{ $member->name }}</strong><small class="d-block">{{ $member->email }} · {{ $member->phone }} · {{ $member->nuseta_id }}</small></td><td>{{ $member->roles->pluck('name')->join(', ') ?: 'No role' }}</td><td><form class="admin-member-role-form" method="POST" action="{{ route('admin.access.members.roles.update', $member) }}">@csrf @method('PATCH')<div class="admin-role-checkboxes">@foreach ($roles as $role)<label><input type="checkbox" name="roles[]" value="{{ $role->id }}" @checked($member->roles->contains('id', $role->id))> {{ $role->name }}</label>@endforeach</div><button class="btn btn-nuseta btn-sm" type="submit"><i class="fas fa-floppy-disk"></i> Save roles</button></form></td></tr>
            @empty<tr><td colspan="3">No members found. Enter a search term to locate a member.</td></tr>@endforelse
        </tbody></table></div>
        {{ $members->links() }}
    </main></div>
</div></section>
@endsection
