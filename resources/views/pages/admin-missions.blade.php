@extends('layouts.app')

@section('title', 'Mission Management | NUSETA')

@section('content')
<section class="member-dashboard-page">
    <div class="container member-dashboard-container">
        <x-portal-breadcrumbs :items="[['label' => 'Admin tools', 'url' => route('dashboard')], ['label' => 'Mission management']]" />
        <div class="member-dashboard-layout">
            <x-portal-sidebar active="admin-missions" />
            <main class="member-dashboard-main">
        <div class="admin-page-heading">
            <div>
                <span class="section-kicker">ADMINISTRATION</span>
                <h1>Mission management</h1>
                <p>Create national or chapter missions and open their registration dates.</p>
            </div>
            <a href="{{ route('admin.missions.create') }}" class="btn btn-nuseta"><i class="fas fa-plus"></i> Create mission</a>
        </div>

        @if (session('status'))
            <div class="member-access-status" role="status">{{ session('status') }}</div>
        @endif

        @forelse ($missions as $mission)
            <article class="admin-mission-row">
                <div>
                    <span class="admin-mission-scope">{{ $mission->scope === 'national' ? 'National mission' : $mission->chapter.' chapter' }}</span>
                    <h2>{{ $mission->name }}</h2>
                    <p>{{ $mission->theme }} · {{ $mission->location }}</p>
                    <small>{{ $mission->starts_on->format('M j, Y') }} – {{ $mission->ends_on->format('M j, Y') }}</small>
                </div>
                <div class="admin-mission-controls">
                    <span class="admin-mission-state {{ $mission->is_active ? 'is-open' : '' }}">{{ $mission->is_active ? 'Active' : 'Inactive' }}</span>
                    <span class="admin-mission-state {{ $mission->registration_open ? 'is-open' : '' }}">{{ $mission->registration_open ? 'Registration open' : 'Registration closed' }}</span>
                    <form method="POST" action="{{ route('admin.missions.activation', $mission) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn {{ $mission->is_active ? 'btn-outline-secondary' : 'btn-nuseta' }}">{{ $mission->is_active ? 'Mark inactive' : 'Mark active' }}</button>
                    </form>
                    <a href="{{ route('admin.mission-groupings.index') }}"
   class="btn btn-outline-primary">
    <i class="fas fa-people-group me-1"></i> Door-Door Groupings
</a>

                </div>
            </article>
        @empty
            <div class="admin-empty-state">
                <span><i class="fas fa-calendar-plus"></i></span>
                <h2>No missions created yet</h2>
                <p>Create the first mission to start setting up member registration.</p>
                <a href="{{ route('admin.missions.create') }}" class="btn btn-nuseta">Create a mission</a>
            </div>
        @endforelse

        {{ $missions->links() }}
            </main>
        </div>
    </div>
</section>
@endsection
