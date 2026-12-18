@extends('layouts.app')

@section('title', 'Mission Management | NUSETA')

@section('content')
<section class="member-dashboard-page admin-missions-page">
    <div class="container member-dashboard-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Admin tools', 'url' => route('dashboard')],
            ['label' => 'Mission management']
        ]" />

        <div class="member-dashboard-layout">

            <x-portal-sidebar active="admin-missions" />

            <main class="member-dashboard-main">

                <style>
                    .admin-missions-page {
                        --nuseta-blue: #00096A;
                        --nuseta-orange: #EF4700;
                    }

                    .admin-missions-page .admin-page-heading {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        gap: 18px;
                        flex-wrap: wrap;
                        margin-bottom: 25px;
                    }

                    .admin-missions-page .section-kicker {
                        color: var(--nuseta-orange);
                        font-size: .7rem;
                        font-weight: 800;
                        letter-spacing: 1.5px;
                    }

                    .admin-missions-page .admin-page-heading h1 {
                        font-size: 1.55rem;
                        font-weight: 800;
                        color: #111827;
                        margin: 5px 0;
                    }

                    .admin-missions-page .admin-page-heading p {
                        color: #64748b;
                        font-size: .88rem;
                        margin: 0;
                    }

                    .admin-missions-page .btn-nuseta {
                        background: var(--nuseta-blue);
                        color: #fff;
                        border: 1px solid var(--nuseta-blue);
                        border-radius: 9px;
                        padding: 10px 15px;
                        font-weight: 700;
                    }

                    .admin-missions-page .btn-nuseta:hover {
                        background: var(--nuseta-orange);
                        border-color: var(--nuseta-orange);
                        color: #fff;
                    }

                    .admin-missions-page .admin-mission-row {
                        display: flex;
                        justify-content: space-between;
                        align-items: flex-start;
                        gap: 20px;
                        background: #fff;
                        border: 1px solid #edf0f5;
                        border-radius: 13px;
                        padding: 20px;
                        margin-bottom: 14px;
                    }

                    .admin-missions-page .admin-mission-row h2 {
                        font-size: 1.05rem;
                        font-weight: 800;
                        color: #111827;
                        margin: 7px 0;
                    }

                    .admin-missions-page .admin-mission-row p {
                        color: #64748b;
                        font-size: .85rem;
                        margin: 0 0 6px;
                    }

                    .admin-missions-page .admin-mission-row small {
                        color: #94a3b8;
                        font-size: .78rem;
                    }

                    .admin-missions-page .admin-mission-scope {
                        color: var(--nuseta-orange);
                        font-size: .72rem;
                        font-weight: 800;
                        text-transform: uppercase;
                    }

                    .admin-missions-page .admin-mission-controls {
                        display: flex;
                        align-items: center;
                        justify-content: flex-end;
                        gap: 8px;
                        flex-wrap: wrap;
                        max-width: 440px;
                    }

                    .admin-missions-page .admin-mission-state {
                        background: #f1f5f9;
                        color: #64748b;
                        padding: 6px 10px;
                        border-radius: 20px;
                        font-size: .7rem;
                        font-weight: 800;
                        white-space: nowrap;
                    }

                    .admin-missions-page .admin-mission-state.is-open {
                        background: #ecfdf5;
                        color: #047857;
                    }

                    .admin-missions-page .admin-mission-controls .btn {
                        font-size: .78rem;
                        font-weight: 700;
                        border-radius: 8px;
                        padding: 8px 11px;
                    }

                    .admin-missions-page .view-registrations-btn {
                        background: #fff;
                        color: var(--nuseta-blue);
                        border: 1px solid var(--nuseta-blue);
                    }

                    .admin-missions-page .view-registrations-btn:hover {
                        background: var(--nuseta-blue);
                        color: #fff;
                    }

                    .admin-missions-page .admin-empty-state {
                        text-align: center;
                        padding: 50px 20px;
                        background: #fff;
                        border: 1px dashed #cbd5e1;
                        border-radius: 14px;
                    }

                    .admin-missions-page .admin-empty-state > span {
                        display: inline-flex;
                        width: 60px;
                        height: 60px;
                        align-items: center;
                        justify-content: center;
                        background: #f1f5f9;
                        color: var(--nuseta-blue);
                        border-radius: 16px;
                        font-size: 1.5rem;
                        margin-bottom: 15px;
                    }

                    .admin-missions-page .admin-empty-state h2 {
                        font-size: 1.1rem;
                        font-weight: 800;
                    }

                    /* Registration modal */
                    .mission-registration-modal .modal-dialog {
                        max-width: 1050px;
                    }

                    .mission-registration-modal .modal-content {
                        border: 0;
                        border-radius: 15px;
                        overflow: hidden;
                    }

                    .mission-registration-modal .modal-header {
                        background: var(--nuseta-blue);
                        color: #fff;
                        padding: 20px 24px;
                    }

                    .mission-registration-modal .modal-title {
                        font-size: 1.1rem;
                        font-weight: 800;
                    }

                    .mission-registration-modal .modal-header .btn-close {
                        filter: brightness(0) invert(1);
                    }

                    .mission-registration-modal .modal-body {
                        padding: 23px;
                        background: #f8fafc;
                        max-height: 78vh;
                        overflow-y: auto;
                    }

                    .mission-registration-modal .registration-section {
                        background: #fff;
                        border: 1px solid #edf0f5;
                        border-radius: 12px;
                        padding: 18px;
                        margin-bottom: 18px;
                    }

                    .mission-registration-modal .registration-section h5 {
                        font-size: .95rem;
                        font-weight: 800;
                        color: #111827;
                        margin-bottom: 15px;
                    }

                    .mission-registration-modal .mission-summary {
                        display: flex;
                        justify-content: space-between;
                        flex-wrap: wrap;
                        gap: 10px;
                        color: #64748b;
                        font-size: .82rem;
                        margin-bottom: 18px;
                    }

                    .mission-registration-modal .summary-total {
                        background: #f1f5f9;
                        border-radius: 9px;
                        padding: 10px 14px;
                        color: var(--nuseta-blue);
                        font-weight: 800;
                    }

                    .mission-registration-modal .table-responsive {
                        border: 1px solid #edf0f5;
                        border-radius: 9px;
                    }

                    .mission-registration-modal .table {
                        margin: 0;
                        min-width: 650px;
                        font-size: .81rem;
                    }

                    .mission-registration-modal .table thead th {
                        background: #f8fafc;
                        color: #475569;
                        font-size: .72rem;
                        text-transform: uppercase;
                        letter-spacing: .4px;
                        white-space: nowrap;
                        padding: 12px;
                    }

                    .mission-registration-modal .table tbody td {
                        padding: 12px;
                        vertical-align: middle;
                        color: #475569;
                    }

                    .mission-registration-modal .table tbody tr:last-child td {
                        border-bottom: 0;
                    }

                    .mission-registration-modal .member-name {
                        color: #111827;
                        font-weight: 700;
                    }

                    .mission-registration-modal .date-list {
                        display: flex;
                        gap: 5px;
                        flex-wrap: wrap;
                        min-width: 180px;
                    }

                    .mission-registration-modal .date-chip {
                        background: #eff6ff;
                        color: #1d4ed8;
                        padding: 4px 7px;
                        border-radius: 5px;
                        font-size: .7rem;
                        font-weight: 700;
                        white-space: nowrap;
                    }

                    .mission-registration-modal .attendance-search {
                        max-width: 350px;
                        margin-bottom: 14px;
                    }

                    .mission-registration-modal .attendance-search input {
                        border-radius: 8px;
                        font-size: .85rem;
                    }

                    .mission-registration-modal .loading-state,
                    .mission-registration-modal .empty-state {
                        text-align: center;
                        padding: 35px 15px;
                        color: #64748b;
                    }

                    .mission-registration-modal .loading-state i {
                        color: var(--nuseta-blue);
                        font-size: 1.7rem;
                        margin-bottom: 10px;
                    }

                    .mission-registration-modal .attendance-count {
                        font-weight: 800;
                        color: #111827;
                    }

                    .mission-registration-modal .door-count {
                        color: #047857;
                        font-weight: 800;
                    }

                    .mission-registration-modal .gender-count {
                        color: #475569;
                        font-weight: 700;
                    }

                    @media(max-width: 767.98px) {
                        .admin-missions-page .admin-page-heading {
                            align-items: stretch;
                        }

                        .admin-missions-page .admin-page-heading .btn {
                            width: 100%;
                        }

                        .admin-missions-page .admin-mission-row {
                            flex-direction: column;
                            padding: 16px;
                        }

                        .admin-missions-page .admin-mission-controls {
                            justify-content: flex-start;
                            max-width: 100%;
                            width: 100%;
                        }

                        .admin-missions-page .admin-mission-controls form {
                            display: inline-flex;
                        }

                        .mission-registration-modal .modal-dialog {
                            margin: 8px;
                        }

                        .mission-registration-modal .modal-body {
                            padding: 13px;
                            max-height: 82vh;
                        }

                        .mission-registration-modal .registration-section {
                            padding: 13px;
                        }

                        .mission-registration-modal .modal-header {
                            padding: 16px;
                        }
                    }

                    @media(max-width: 480px) {
                        .admin-missions-page .admin-mission-controls > *,
                        .admin-missions-page .admin-mission-controls form,
                        .admin-missions-page .admin-mission-controls form button {
                            width: 100%;
                        }

                        .mission-registration-modal .mission-summary {
                            flex-direction: column;
                        }
                    }
                </style>

                <div class="admin-page-heading">
                    <div>
                        <span class="section-kicker">ADMINISTRATION</span>
                        <h1>Mission management</h1>
                        <p>Create national or chapter missions and open their registration dates.</p>
                    </div>

                    <a href="{{ route('admin.missions.create') }}" class="btn btn-nuseta">
                        <i class="fas fa-plus me-1"></i> Create mission
                    </a>
                </div>

                @if (session('status'))
                    <div class="member-access-status" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @forelse ($missions as $mission)
                    <article class="admin-mission-row">

                        <div>
                            <span class="admin-mission-scope">
                                {{ $mission->scope === 'national' ? 'National mission' : $mission->chapter.' chapter' }}
                            </span>

                            <h2>{{ $mission->name }}</h2>

                            <p>{{ $mission->theme }} · {{ $mission->location }}</p>

                            <small>
                                {{ $mission->starts_on->format('d M Y') }}
                                –
                                {{ $mission->ends_on->format('d M Y') }}
                            </small>
                        </div>

                        <div class="admin-mission-controls">

                            <span class="admin-mission-state {{ $mission->is_active ? 'is-open' : '' }}">
                                {{ $mission->is_active ? 'Active' : 'Inactive' }}
                            </span>

                            <span class="admin-mission-state {{ $mission->registration_open ? 'is-open' : '' }}">
                                {{ $mission->registration_open ? 'Registration open' : 'Registration closed' }}
                            </span>

                            <button type="button"
                                    class="btn view-registrations-btn"
                                    data-mission-id="{{ $mission->id }}"
                                    data-mission-name="{{ $mission->name }}"
                                    data-registration-url="{{ route('admin.missions.registrations', $mission) }}">
                                <i class="fas fa-clipboard-list me-1"></i>
                                View Registrations
                            </button>

                            <form method="POST" action="{{ route('admin.missions.activation', $mission) }}">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="btn {{ $mission->is_active ? 'btn-outline-secondary' : 'btn-nuseta' }}">
                                    {{ $mission->is_active ? 'Mark inactive' : 'Mark active' }}
                                </button>
                            </form>

                            <a href="{{ route('admin.mission-groupings.index') }}"
                               class="btn btn-outline-primary">
                                <i class="fas fa-people-group me-1"></i>
                                Door-Door Groupings
                            </a>

                        </div>
                    </article>

                @empty

                    <div class="admin-empty-state">
                        <span><i class="fas fa-calendar-plus"></i></span>
                        <h2>No missions created yet</h2>
                        <p>Create the first mission to start setting up member registration.</p>

                        <a href="{{ route('admin.missions.create') }}" class="btn btn-nuseta">
                            Create a mission
                        </a>
                    </div>

                @endforelse

                {{ $missions->links() }}

            </main>
        </div>
    </div>
</section>

{{-- Mission registrations modal --}}
<div class="modal fade mission-registration-modal"
     id="missionRegistrationsModal"
     tabindex="-1"
     aria-labelledby="missionRegistrationsModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="missionRegistrationsModalLabel">
                        Mission registrations
                    </h5>
                    <div class="small opacity-75" id="registrationMissionName">
                        Loading mission...
                    </div>
                </div>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <div id="registrationLoading" class="loading-state">
                    <i class="fas fa-spinner fa-spin d-block"></i>
                    <div>Loading registration information...</div>
                </div>

                <div id="registrationError" class="alert alert-danger d-none"></div>

                <div id="registrationContent" class="d-none">

                    <div class="mission-summary">
                        <div id="registrationMissionDates"></div>
                        <div class="summary-total">
                            <i class="fas fa-users me-1"></i>
                            <span id="registrationTotal">0</span> registered members
                        </div>
                    </div>

                    {{-- Registered members --}}
                    <section class="registration-section">
                        <h5>
                            <i class="fas fa-users me-2 text-primary"></i>
                            Registered Members
                        </h5>

                        <div class="attendance-search">
                            <input type="search"
                                   id="registrationMemberSearch"
                                   class="form-control"
                                   placeholder="Search member name, campus or gender...">
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Member</th>
                                        <th>Campus</th>
                                        <th>Gender</th>
                                        <th>Registered dates</th>
                                    </tr>
                                </thead>

                                <tbody id="registrationMembersBody"></tbody>
                            </table>
                        </div>

                        <div id="registrationMembersEmpty" class="empty-state d-none">
                            No registered members found.
                        </div>
                    </section>

                    {{-- Daily attendance summary --}}
                    <section class="registration-section">
                        <h5>
                            <i class="fas fa-chart-column me-2 text-primary"></i>
                            Daily Attendance Summary
                        </h5>

                        <p class="text-muted small mb-3">
                            Daily confirmed attendance and door-to-door availability.
                        </p>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Present</th>
                                        <th>Door-to-door</th>
                                        <th>Male</th>
                                        <th>Female</th>
                                    </tr>
                                </thead>

                                <tbody id="registrationSummaryBody"></tbody>
                            </table>
                        </div>

                        <div id="registrationSummaryEmpty" class="empty-state d-none">
                            No confirmed attendance records are available yet.
                        </div>
                    </section>

                </div>
            </div>

            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('missionRegistrationsModal');

    if (!modalElement || typeof bootstrap === 'undefined') {
        return;
    }

    const modal = new bootstrap.Modal(modalElement);

    const loading = document.getElementById('registrationLoading');
    const error = document.getElementById('registrationError');
    const content = document.getElementById('registrationContent');

    const missionName = document.getElementById('registrationMissionName');
    const missionDates = document.getElementById('registrationMissionDates');
    const total = document.getElementById('registrationTotal');

    const membersBody = document.getElementById('registrationMembersBody');
    const summaryBody = document.getElementById('registrationSummaryBody');

    const memberSearch = document.getElementById('registrationMemberSearch');
    const membersEmpty = document.getElementById('registrationMembersEmpty');
    const summaryEmpty = document.getElementById('registrationSummaryEmpty');

    let currentMembers = [];

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function renderMembers(searchTerm = '') {
        const term = searchTerm.trim().toLowerCase();

        const filteredMembers = currentMembers.filter(member => {
            const searchable = [
                member.name,
                member.campus,
                member.gender,
                ...(member.dates || [])
            ].join(' ').toLowerCase();

            return searchable.includes(term);
        });

        membersBody.innerHTML = '';

        membersEmpty.classList.toggle('d-none', filteredMembers.length > 0);

        filteredMembers.forEach((member, index) => {
            const dates = (member.dates || []).length
                ? member.dates.map(date =>
                    `<span class="date-chip">${escapeHtml(date)}</span>`
                  ).join('')
                : '<span class="text-muted">No dates</span>';

            const row = document.createElement('tr');

            row.innerHTML = `
                <td>${index + 1}</td>
                <td><span class="member-name">${escapeHtml(member.name)}</span></td>
                <td>${escapeHtml(member.campus)}</td>
                <td>${escapeHtml(member.gender)}</td>
                <td><div class="date-list">${dates}</div></td>
            `;

            membersBody.appendChild(row);
        });
    }

    function renderSummary(rows) {
        summaryBody.innerHTML = '';

        summaryEmpty.classList.toggle('d-none', rows.length > 0);

        rows.forEach(item => {
            const row = document.createElement('tr');

            row.innerHTML = `
                <td><strong>${escapeHtml(item.formatted_date)}</strong></td>
                <td><span class="attendance-count">${item.present}</span></td>
                <td><span class="door-count">${item.door_to_door}</span></td>
                <td><span class="gender-count">${item.male}</span></td>
                <td><span class="gender-count">${item.female}</span></td>
            `;

            summaryBody.appendChild(row);
        });
    }

    async function loadRegistrations(url) {
        loading.classList.remove('d-none');
        error.classList.add('d-none');
        content.classList.add('d-none');

        membersBody.innerHTML = '';
        summaryBody.innerHTML = '';
        memberSearch.value = '';

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || data.error || 'Unable to load mission registrations.');
            }

            missionName.textContent = data.mission.name;
            missionDates.textContent =
                `${data.mission.starts_on} – ${data.mission.ends_on}`;

            total.textContent = data.total_registered;

            currentMembers = data.members || [];

            renderMembers();
            renderSummary(data.daily_summary || []);

            loading.classList.add('d-none');
            content.classList.remove('d-none');

        } catch (exception) {
            loading.classList.add('d-none');
            error.textContent = exception.message || 'An unexpected error occurred.';
            error.classList.remove('d-none');
        }
    }

    document.querySelectorAll('.view-registrations-btn').forEach(button => {
        button.addEventListener('click', function () {
            const url = this.dataset.registrationUrl;

            missionName.textContent = this.dataset.missionName;
            modal.show();

            loadRegistrations(url);
        });
    });

    memberSearch.addEventListener('input', function () {
        renderMembers(this.value);
    });

    modalElement.addEventListener('hidden.bs.modal', function () {
        currentMembers = [];
        memberSearch.value = '';
        membersBody.innerHTML = '';
        summaryBody.innerHTML = '';
        content.classList.add('d-none');
        error.classList.add('d-none');
        loading.classList.remove('d-none');
    });
});
</script>
@endsection