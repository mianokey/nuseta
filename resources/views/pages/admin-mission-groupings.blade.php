@extends('layouts.app')

@section('title', 'Mission Groupings | NUSETA')

@section('content')
<section class="member-dashboard-page admin-groupings-page">
    <div class="container member-dashboard-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Admin Tools', 'url' => route('dashboard')],
            ['label' => 'Mission Management', 'url' => route('admin.missions.index')],
            ['label' => 'Mission Groupings']
        ]" />

        <div class="member-dashboard-layout">

            <x-portal-sidebar active="admin-missions" />

            <main class="member-dashboard-main">

                <style>
                    .admin-groupings-page .grouping-card-actions {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.admin-groupings-page .grouping-delete-btn {
    border: 1px solid #fee2e2;
    background: #fff;
    color: #dc2626;
    border-radius: 7px;
    padding: 7px 11px;
    font-size: .8rem;
    font-weight: 750;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
}

.admin-groupings-page .grouping-delete-btn:hover {
    background: #dc2626;
    color: #fff;
}

@media (max-width: 575.98px) {
    .admin-groupings-page .grouping-card-actions {
        width: 100%;
        justify-content: space-between;
    }
}

                    .admin-groupings-page {
                        --grouping-blue: #00096A;
                        --grouping-orange: #EF4700;
                        --grouping-muted: #64748b;
                        padding-bottom: 35px;
                    }

                    .admin-groupings-page .grouping-header {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        gap: 18px;
                        flex-wrap: wrap;
                        margin-bottom: 25px;
                    }

                    .admin-groupings-page .grouping-heading h2 {
                        font-size: 1.5rem;
                        font-weight: 800;
                        margin: 0 0 6px;
                        color: #111827;
                    }

                    .admin-groupings-page .grouping-heading p {
                        color: var(--grouping-muted);
                        margin: 0;
                        font-size: .9rem;
                    }

                    .admin-groupings-page .grouping-primary-btn {
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 8px;
                        background: var(--grouping-blue);
                        color: #fff !important;
                        padding: 11px 17px;
                        border-radius: 9px;
                        text-decoration: none;
                        font-weight: 700;
                        font-size: .87rem;
                        transition: .2s ease;
                        border: 1px solid var(--grouping-blue);
                        white-space: nowrap;
                    }

                    .admin-groupings-page .grouping-primary-btn:hover {
                        background: var(--grouping-orange);
                        border-color: var(--grouping-orange);
                        transform: translateY(-2px);
                    }

                    .admin-groupings-page .grouping-card {
                        background: #fff;
                        border: 1px solid #edf0f5;
                        border-radius: 13px;
                        padding: 19px;
                        margin-bottom: 14px;
                        transition: .2s ease;
                    }

                    .admin-groupings-page .grouping-card:hover {
                        border-color: #cbd5e1;
                        box-shadow: 0 7px 22px rgba(15, 23, 42, .05);
                    }

                    .admin-groupings-page .grouping-card-top {
                        display: flex;
                        justify-content: space-between;
                        align-items: flex-start;
                        gap: 15px;
                    }

                    .admin-groupings-page .grouping-card h5 {
                        font-size: 1rem;
                        font-weight: 800;
                        color: #111827;
                        margin: 0 0 9px;
                    }

                    .admin-groupings-page .grouping-meta {
                        display: flex;
                        gap: 10px 16px;
                        flex-wrap: wrap;
                        color: var(--grouping-muted);
                        font-size: .81rem;
                    }

                    .admin-groupings-page .grouping-meta span {
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                    }

                    .admin-groupings-page .grouping-meta i {
                        color: #94a3b8;
                    }

                    .admin-groupings-page .grouping-status {
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        padding: 5px 10px;
                        border-radius: 20px;
                        font-size: .69rem;
                        font-weight: 800;
                        text-transform: uppercase;
                        letter-spacing: .3px;
                        white-space: nowrap;
                    }

                    .admin-groupings-page .grouping-status.draft {
                        background: #fff7ed;
                        color: #c2410c;
                    }

                    .admin-groupings-page .grouping-status.published {
                        background: #ecfdf5;
                        color: #047857;
                    }

                    .admin-groupings-page .grouping-status.other {
                        background: #f1f5f9;
                        color: #475569;
                    }

                    .admin-groupings-page .grouping-stats {
                        display: flex;
                        gap: 8px;
                        flex-wrap: wrap;
                        margin-top: 16px;
                    }

                    .admin-groupings-page .grouping-stat {
                        background: #f8fafc;
                        border: 1px solid #f1f5f9;
                        padding: 8px 11px;
                        border-radius: 8px;
                        font-size: .78rem;
                        color: #64748b;
                    }

                    .admin-groupings-page .grouping-stat strong {
                        color: #1e293b;
                        font-weight: 700;
                    }

                    .admin-groupings-page .grouping-card-footer {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        gap: 12px;
                        flex-wrap: wrap;
                        border-top: 1px solid #f1f5f9;
                        margin-top: 15px;
                        padding-top: 13px;
                    }

                    .admin-groupings-page .grouping-created {
                        color: #94a3b8;
                        font-size: .76rem;
                    }

                    .admin-groupings-page .grouping-view {
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        color: var(--grouping-blue);
                        font-weight: 800;
                        text-decoration: none;
                        font-size: .82rem;
                    }

                    .admin-groupings-page .grouping-view:hover {
                        color: var(--grouping-orange);
                    }

                    .admin-groupings-page .grouping-empty {
                        text-align: center;
                        padding: 55px 20px;
                        background: #fff;
                        border: 1px dashed #cbd5e1;
                        border-radius: 14px;
                    }

                    .admin-groupings-page .grouping-empty-icon {
                        width: 65px;
                        height: 65px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto 16px;
                        border-radius: 18px;
                        background: #f1f5f9;
                        color: var(--grouping-blue);
                        font-size: 1.7rem;
                    }

                    .admin-groupings-page .grouping-empty h5 {
                        font-weight: 800;
                        color: #1e293b;
                        margin-bottom: 8px;
                    }

                    .admin-groupings-page .grouping-empty p {
                        font-size: .87rem;
                    }

                    .admin-groupings-page .alert {
                        border-radius: 10px;
                        font-size: .88rem;
                    }

                    .admin-groupings-page .pagination {
                        flex-wrap: wrap;
                        gap: 4px;
                    }

                    @media (max-width: 767.98px) {
                        .admin-groupings-page .grouping-header {
                            align-items: flex-start;
                        }

                        .admin-groupings-page .grouping-heading {
                            width: 100%;
                        }

                        .admin-groupings-page .grouping-primary-btn {
                            width: 100%;
                        }

                        .admin-groupings-page .grouping-card {
                            padding: 15px;
                        }
                    }

                    @media (max-width: 575.98px) {
                        .admin-groupings-page .grouping-card-top {
                            flex-direction: column;
                            gap: 12px;
                        }

                        .admin-groupings-page .grouping-status {
                            align-self: flex-start;
                        }

                        .admin-groupings-page .grouping-meta {
                            flex-direction: column;
                            gap: 7px;
                        }

                        .admin-groupings-page .grouping-stats {
                            display: grid;
                            grid-template-columns: 1fr 1fr;
                        }

                        .admin-groupings-page .grouping-stat {
                            padding: 9px;
                        }

                        .admin-groupings-page .grouping-card-footer {
                            align-items: flex-start;
                            flex-direction: column;
                        }

                        .admin-groupings-page .grouping-empty {
                            padding: 40px 16px;
                        }
                    }
                </style>

                <div class="grouping-header">
                    <div class="grouping-heading">
                        <h2>Mission Groupings</h2>
                        <p>
                            Generate, review and manage daily door-to-door ministry groups.
                        </p>
                    </div>

                    <a href="{{ route('admin.mission-groupings.create') }}"
                       class="grouping-primary-btn">
                        <i class="fas fa-plus"></i>
                        Create Grouping
                    </a>
                </div>

                @if(session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('status') }}
                        <button type="button" class="btn-close"
                                data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ $errors->first() }}
                        <button type="button" class="btn-close"
                                data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($rounds->count())

                    @foreach($rounds as $round)
                        <article class="grouping-card">

                            <div class="grouping-card-top">
                                <div>
                                    <h5>{{ $round->mission->name ?? 'Mission' }}</h5>

                                    <div class="grouping-meta">
                                        <span>
                                            <i class="far fa-calendar"></i>
                                            {{ $round->mission_date->format('d M Y') }}
                                        </span>

                                        <span>
                                            <i class="fas fa-users"></i>
                                            {{ $round->members_count }} members
                                        </span>

                                        <span>
                                            <i class="fas fa-layer-group"></i>
                                            {{ $round->groups_count }} groups
                                        </span>
                                    </div>
                                </div>

                                <span class="grouping-status {{ in_array($round->status, ['draft', 'published']) ? $round->status : 'other' }}">
                                    {{ $round->status }}
                                </span>
                            </div>

                            <div class="grouping-stats">
                                <div class="grouping-stat">
                                    Group size:
                                    <strong>{{ $round->group_size }}</strong>
                                </div>

                                <div class="grouping-stat">
                                    Method:
                                    <strong>{{ str_replace('_', ' + ', ucfirst($round->mode)) }}</strong>
                                </div>

                                <div class="grouping-stat">
                                    Created by:
                                    <strong>{{ $round->creator->name ?? 'Unknown' }}</strong>
                                </div>
                            </div>

<div class="grouping-card-footer">
    <span class="grouping-created">
        <i class="far fa-clock me-1"></i>
        Created {{ $round->created_at->format('d M Y, h:i A') }}
    </span>

    <div class="grouping-card-actions">
        <a href="{{ route('admin.mission-groupings.show', $round) }}"
           class="grouping-view">
            Review grouping
            <i class="fas fa-arrow-right"></i>
        </a>

        <form method="POST"
              action="{{ route('admin.mission-groupings.destroy', $round) }}"
              onsubmit="return confirm('Are you sure you want to permanently delete this {{ $round->status }} grouping? This will remove all its groups and member assignments.');">
            @csrf
            @method('DELETE')

            <button type="submit" class="grouping-delete-btn">
                <i class="fas fa-trash-alt"></i>
                Delete
            </button>
        </form>
    </div>
</div>
                        </article>
                    @endforeach

                    <div class="mt-4">
                        {{ $rounds->links() }}
                    </div>

                @else

                    <div class="grouping-empty">
                        <div class="grouping-empty-icon">
                            <i class="fas fa-people-group"></i>
                        </div>

                        <h5>No grouping rounds yet</h5>

                        <p class="text-muted mb-4">
                            Create your first grouping round using confirmed daily attendance
                            and door-to-door availability.
                        </p>

                        <a href="{{ route('admin.mission-groupings.create') }}"
                           class="grouping-primary-btn">
                            <i class="fas fa-plus"></i>
                            Generate First Groups
                        </a>
                    </div>

                @endif

            </main>
        </div>
    </div>
</section>
@endsection
