
@extends('layouts.app')

@section('title', 'Members & Roles | NUSETA')

@section('content')
<section class="member-dashboard-page admin-members-page">
    <div class="container-fluid member-dashboard-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Admin tools', 'url' => route('dashboard')],
            ['label' => 'Members & roles']
        ]" />

        <div class="member-dashboard-layout">
            <x-portal-sidebar active="admin-members" />

            <main class="member-dashboard-main">

                {{-- PAGE HEADING --}}
                <div class="access-heading">
                    <div>
                        <span class="access-eyebrow">ADMINISTRATION</span>
                        <h1>Members & roles</h1>
                        <p>Manage member accounts and control access to NUSETA services.</p>
                    </div>

                    <div class="access-heading-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>

                {{-- FEEDBACK --}}
                @if (session('status'))
                    <div class="access-alert success" role="status">
                        <i class="fas fa-check-circle"></i>
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="access-alert error" role="alert">
                        <i class="fas fa-exclamation-circle"></i>
                        <div>
                            <strong>Unable to update access.</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- SUMMARY --}}
                <div class="access-summary">
                    <div class="access-summary-card">
                        <div class="access-summary-icon members">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <span>Matching members</span>
                            <strong>{{ number_format($members->total()) }}</strong>
                        </div>
                    </div>

                    <div class="access-summary-card">
                        <div class="access-summary-icon roles">
                            <i class="fas fa-shield-halved"></i>
                        </div>
                        <div>
                            <span>Available roles</span>
                            <strong>{{ number_format($roles->count()) }}</strong>
                        </div>
                    </div>

                    <div class="access-summary-card">
                        <div class="access-summary-icon page">
                            <i class="fas fa-list"></i>
                        </div>
                        <div>
                            <span>Current page</span>
                            <strong>{{ $members->count() }}</strong>
                        </div>
                    </div>
                </div>

                {{-- SEARCH AND FILTERS --}}
                <div class="access-filter-card">
                    <div class="access-filter-heading">
                        <div>
                            <h3>Member directory</h3>
                            <p>Find members and filter their assigned access roles.</p>
                        </div>

                        <a href="{{ route('admin.access.members.index') }}"
                           class="access-reset-link">
                            <i class="fas fa-rotate-left"></i>
                            Reset
                        </a>
                    </div>

                    <form method="GET"
                          action="{{ route('admin.access.members.index') }}"
                          class="access-filter-form">

                        <div class="access-search-field">
                            <label for="member-search">Search members</label>
                            <div class="access-search-input">
                                <i class="fas fa-search"></i>
                                <input
                                    type="search"
                                    id="member-search"
                                    name="search"
                                    value="{{ $search }}"
                                    placeholder="Name, email, mobile or NUSETA ID">
                            </div>
                        </div>

                        <div class="access-role-filter">
                            <label for="role-filter">Filter by role</label>
                            <select name="role" id="role-filter">
                                <option value="">All roles</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}"
                                        @selected($roleFilter === (string) $role->id)>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="access-search-button">
                            <i class="fas fa-filter"></i>
                            Apply filters
                        </button>
                    </form>
                </div>

                {{-- MEMBER LIST --}}
                <div class="access-members-card">

                    <div class="access-list-heading">
                        <div>
                            <h3>Member accounts</h3>
                            <p>
                                Showing {{ $members->firstItem() ?? 0 }}–{{ $members->lastItem() ?? 0 }}
                                of {{ number_format($members->total()) }} members
                            </p>
                        </div>

                        <span class="access-total-badge">
                            <i class="fas fa-users"></i>
                            {{ number_format($members->total()) }}
                        </span>
                    </div>

                    @forelse ($members as $member)

                        @php
                            $memberInitials = collect(explode(' ', trim($member->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                ->join('');

                            $isSelf = auth()->id() === $member->id;
                        @endphp

                        <article class="access-member-item">

                            {{-- MEMBER DETAILS --}}
                            <div class="access-member-profile">
                                <div class="access-avatar">
                                    {{ $memberInitials ?: 'M' }}
                                </div>

                                <div class="access-member-details">
                                    <div class="access-member-name">
                                        <strong>{{ $member->name }}</strong>

                                        @if ($isSelf)
                                            <span class="access-self-badge">You</span>
                                        @endif
                                    </div>

                                    <span class="access-member-email">
                                        <i class="fas fa-envelope"></i>
                                        {{ $member->email ?: 'No email recorded' }}
                                    </span>

                                    <div class="access-member-identifiers">
                                        <span>
                                            <i class="fas fa-phone"></i>
                                            {{ $member->phone ?: 'No mobile recorded' }}
                                        </span>
                                        <span>
                                            <i class="fas fa-id-card"></i>
                                            {{ $member->nuseta_id ?: 'No NUSETA ID' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- CURRENT ROLES --}}
                            <div class="access-current-roles">
                                <span class="access-column-label">CURRENT ACCESS</span>

                                @if ($member->roles->isNotEmpty())
                                    <div class="access-role-tags">
                                        @foreach ($member->roles as $assignedRole)
                                            <span class="access-role-tag">
                                                <i class="fas fa-shield-alt"></i>
                                                {{ $assignedRole->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="access-no-role">
                                        <i class="fas fa-exclamation-circle"></i>
                                        No role assigned
                                    </span>
                                @endif
                            </div>

                            {{-- ROLE MANAGEMENT --}}
                            <div class="access-member-actions">

                                @if ($isSelf)
                                    <span class="access-self-notice">
                                        <i class="fas fa-lock"></i>
                                        Self-management disabled
                                    </span>
                                @else
                                    <details class="access-role-editor">
                                        <summary>
                                            <i class="fas fa-user-gear"></i>
                                            Manage roles
                                            <i class="fas fa-chevron-down access-chevron"></i>
                                        </summary>

                                        <div class="access-role-editor-panel">
                                            <div class="access-editor-heading">
                                                <strong>Assign access roles</strong>
                                                <p>Select all roles this member should have.</p>
                                            </div>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.access.members.roles.update', $member) }}"
                                                onsubmit="return confirm('Are you sure you want to save these role changes?')"

                                                @csrf
                                                @method('PATCH')

                                                <div class="access-role-options">
                                                    @foreach ($roles as $role)
                                                        <label class="access-role-option">
                                                            <input
                                                                type="checkbox"
                                                                name="roles[]"
                                                                value="{{ $role->id }}"
                                                                @checked($member->roles->contains('id', $role->id))>

                                                            <span>{{ $role->name }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>

                                                <div class="access-editor-footer">
                                                    <button type="button"
                                                            class="access-cancel-button"
                                                            onclick="this.closest('details').open = false">
                                                        Cancel
                                                    </button>

                                                    <button type="submit" class="access-save-button">
                                                        <i class="fas fa-save"></i>
                                                        Save changes
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </details>
                                @endif
                            </div>

                        </article>

                    @empty
                        <div class="access-empty-state">
                            <div class="access-empty-icon">
                                <i class="fas fa-user-slash"></i>
                            </div>
                            <h3>No members found</h3>
                            <p>Try changing your search or role filter.</p>

                            @if ($search || $roleFilter)
                                <a href="{{ route('admin.access.members.index') }}">
                                    Clear filters
                                </a>
                            @endif
                        </div>
                    @endforelse

                    @if ($members->hasPages())
                        <div class="access-pagination">
                            {{ $members->links() }}
                        </div>
                    @endif

                </div>

            </main>
        </div>
    </div>
</section>

<style>
.admin-members-page {
    --access-blue: #00096A;
    --access-orange: #EF4700;
    --access-muted: #788196;
    --access-border: #edf0f5;
    color: #20283a;
    width: 100%;
    min-width: 0;
    overflow-x: clip;
}

.admin-members-page *,
.admin-members-page *::before,
.admin-members-page *::after {
    box-sizing: border-box;
}

.admin-members-page .member-dashboard-container {
    width: 100%;
    max-width: 100%;
    min-width: 0;
}

.admin-members-page .member-dashboard-layout {
    display: flex;
    align-items: flex-start;
    gap: 22px;
    min-width: 0;
}

.admin-members-page .member-dashboard-main {
    flex: 1 1 auto;
    width: 0;
    min-width: 0;
}

/* Heading */

.access-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin: 5px 0 24px;
}

.access-eyebrow {
    color: var(--access-orange);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.6px;
}

.access-heading h1 {
    margin: 5px 0;
    color: var(--access-blue);
    font-size: clamp(25px, 3vw, 32px);
    font-weight: 750;
    letter-spacing: -1px;
}

.access-heading p {
    margin: 0;
    color: var(--access-muted);
    font-size: 13px;
    line-height: 1.6;
}

.access-heading-icon {
    display: grid;
    place-items: center;
    flex: 0 0 48px;
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: #eef0fa;
    color: var(--access-blue);
    font-size: 19px;
}

/* Feedback */

.access-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 15px;
    margin-bottom: 17px;
    border-radius: 9px;
    font-size: 12px;
}

.access-alert.success {
    background: #eaf8ef;
    color: #16733b;
}

.access-alert.error {
    background: #fff0ef;
    color: #a52b26;
}

.access-alert ul {
    margin: 5px 0 0;
    padding-left: 17px;
}

/* Summary */

.access-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 20px;
}

.access-summary-card {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    padding: 17px;
    border: 1px solid var(--access-border);
    border-radius: 12px;
    background: #fff;
}

.access-summary-icon {
    display: grid;
    place-items: center;
    flex: 0 0 39px;
    width: 39px;
    height: 39px;
    border-radius: 11px;
}

.access-summary-icon.members {
    background: #eef0fb;
    color: var(--access-blue);
}

.access-summary-icon.roles {
    background: #fff2e9;
    color: var(--access-orange);
}

.access-summary-icon.page {
    background: #eaf8ef;
    color: #16834a;
}

.access-summary-card span {
    display: block;
    margin-bottom: 3px;
    color: var(--access-muted);
    font-size: 11px;
}

.access-summary-card strong {
    color: var(--access-blue);
    font-size: 22px;
}

/* Filters */

.access-filter-card,
.access-members-card {
    border: 1px solid var(--access-border);
    border-radius: 13px;
    background: #fff;
    overflow: hidden;
}

.access-filter-card {
    padding: 19px;
    margin-bottom: 20px;
}

.access-filter-heading,
.access-list-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 17px;
}

.access-filter-heading h3,
.access-list-heading h3 {
    margin: 0 0 4px;
    color: var(--access-blue);
    font-size: 15px;
    font-weight: 750;
}

.access-filter-heading p,
.access-list-heading p {
    margin: 0;
    color: var(--access-muted);
    font-size: 12px;
}

.access-reset-link {
    color: var(--access-muted);
    font-size: 11px;
    text-decoration: none;
    white-space: nowrap;
}

.access-reset-link:hover {
    color: var(--access-orange);
}

.access-filter-form {
    display: grid;
    grid-template-columns: minmax(200px, 2fr) minmax(160px, 1fr) auto;
    gap: 12px;
    align-items: end;
}

.access-filter-form label {
    display: block;
    margin-bottom: 6px;
    color: #596276;
    font-size: 11px;
    font-weight: 700;
}

.access-search-input {
    position: relative;
}

.access-search-input i {
    position: absolute;
    top: 14px;
    left: 12px;
    color: #9ba3b2;
    font-size: 12px;
}

.access-search-input input,
.access-role-filter select {
    width: 100%;
    min-width: 0;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #e6e9f0;
    border-radius: 7px;
    background: #fff;
    color: #30394b;
    font-size: 12px;
    outline: none;
}

.access-search-input input {
    padding-left: 34px;
}

.access-search-input input:focus,
.access-role-filter select:focus {
    border-color: var(--access-blue);
    box-shadow: 0 0 0 3px rgba(0,9,106,.06);
}

.access-search-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 42px;
    padding: 0 17px;
    border: 0;
    border-radius: 7px;
    background: var(--access-blue);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.access-search-button:hover,
.access-save-button:hover {
    background: #101a88;
}

/* List header */

.access-list-heading {
    padding: 18px 20px;
    margin: 0;
    border-bottom: 1px solid var(--access-border);
}

.access-total-badge {
    padding: 6px 10px;
    border-radius: 20px;
    background: #f2f3f8;
    color: #657087;
    font-size: 11px;
    white-space: nowrap;
}

/* Member rows */

.access-member-item {
    display: grid;
    grid-template-columns: minmax(220px, 1.35fr) minmax(160px, 1fr) minmax(150px, auto);
    align-items: center;
    gap: 18px;
    padding: 18px 20px;
    border-bottom: 1px solid var(--access-border);
}

.access-member-item:last-of-type {
    border-bottom: 0;
}

.access-member-profile {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.access-avatar {
    display: grid;
    place-items: center;
    flex: 0 0 42px;
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #eef0fb;
    color: var(--access-blue);
    font-size: 13px;
    font-weight: 800;
}

.access-member-details {
    min-width: 0;
}

.access-member-name {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 5px;
}

.access-member-name strong {
    color: #252e40;
    font-size: 13px;
    font-weight: 750;
    overflow-wrap: anywhere;
}

.access-self-badge {
    padding: 3px 7px;
    border-radius: 12px;
    background: #eef0fb;
    color: var(--access-blue);
    font-size: 9px;
    font-weight: 700;
}

.access-member-email,
.access-member-identifiers span {
    display: block;
    color: #8992a3;
    font-size: 10px;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.access-member-email i,
.access-member-identifiers i {
    width: 13px;
    margin-right: 3px;
}

.access-member-identifiers {
    display: flex;
    flex-direction: column;
    margin-top: 3px;
}

/* Roles */

.access-current-roles {
    min-width: 0;
}

.access-column-label {
    display: block;
    margin-bottom: 8px;
    color: #929aaa;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

.access-role-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.access-role-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    max-width: 100%;
    padding: 5px 8px;
    border: 1px solid #e9ebf3;
    border-radius: 6px;
    background: #f7f8fc;
    color: #46516a;
    font-size: 10px;
    overflow-wrap: anywhere;
}

.access-role-tag i {
    color: var(--access-blue);
}

.access-no-role {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #c27b16;
    font-size: 11px;
}

/* Role editor */

.access-member-actions {
    display: flex;
    justify-content: flex-end;
    min-width: 0;
}

.access-self-notice {
    color: #929aaa;
    font-size: 10px;
    white-space: nowrap;
}

.access-role-editor {
    position: relative;
    width: 100%;
    max-width: 190px;
}

.access-role-editor > summary {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 36px;
    padding: 7px 10px;
    border: 1px solid #e5e8f0;
    border-radius: 7px;
    background: #fff;
    color: var(--access-blue);
    font-size: 11px;
    font-weight: 700;
    list-style: none;
    cursor: pointer;
}

.access-role-editor > summary::-webkit-details-marker {
    display: none;
}

.access-role-editor > summary:hover {
    border-color: var(--access-blue);
    background: #f8f9ff;
}

.access-chevron {
    margin-left: auto;
    font-size: 9px;
    transition: transform .2s ease;
}

.access-role-editor[open] .access-chevron {
    transform: rotate(180deg);
}

.access-role-editor-panel {
    position: absolute;
    z-index: 20;
    top: calc(100% + 8px);
    right: 0;
    width: min(310px, 85vw);
    padding: 16px;
    border: 1px solid var(--access-border);
    border-radius: 11px;
    background: #fff;
    box-shadow: 0 12px 35px rgba(22, 30, 60, .13);
}

.access-editor-heading strong {
    color: var(--access-blue);
    font-size: 13px;
}

.access-editor-heading p {
    margin: 4px 0 13px;
    color: var(--access-muted);
    font-size: 10px;
    line-height: 1.5;
}

.access-role-options {
    display: grid;
    grid-template-columns: 1fr;
    gap: 7px;
    max-height: 230px;
    overflow-y: auto;
    padding: 2px;
}

.access-role-option {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 8px 9px;
    border: 1px solid #edf0f5;
    border-radius: 7px;
    background: #fafbfe;
    color: #39445a;
    font-size: 11px;
    cursor: pointer;
}

.access-role-option:hover {
    border-color: #cbd0e5;
}

.access-role-option input {
    width: 15px;
    height: 15px;
    accent-color: var(--access-blue);
    cursor: pointer;
}

.access-editor-footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid var(--access-border);
}

.access-cancel-button,
.access-save-button {
    min-height: 34px;
    padding: 7px 11px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
}

.access-cancel-button {
    border: 1px solid #e5e8f0;
    background: #fff;
    color: #626d80;
}

.access-save-button {
    border: 0;
    background: var(--access-blue);
    color: #fff;
}

/* Empty state and pagination */

.access-empty-state {
    padding: 55px 20px;
    text-align: center;
}

.access-empty-icon {
    display: grid;
    place-items: center;
    width: 55px;
    height: 55px;
    margin: 0 auto 14px;
    border-radius: 15px;
    background: #eef0fb;
    color: var(--access-blue);
    font-size: 20px;
}

.access-empty-state h3 {
    margin: 0 0 6px;
    color: var(--access-blue);
    font-size: 16px;
}

.access-empty-state p {
    color: var(--access-muted);
    font-size: 12px;
}

.access-empty-state a {
    color: var(--access-orange);
    font-size: 12px;
    font-weight: 700;
}

.access-pagination {
    padding: 16px 20px;
    border-top: 1px solid var(--access-border);
    overflow-x: auto;
}

/* Tablet */

@media (max-width: 1100px) {
    .access-member-item {
        grid-template-columns: minmax(200px, 1.3fr) minmax(140px, 1fr);
    }

    .access-member-actions {
        grid-column: 1 / -1;
        justify-content: flex-start;
    }

    .access-role-editor {
        max-width: 230px;
    }
}

/* Mobile and tablet */

@media (max-width: 767px) {
    .admin-members-page .member-dashboard-layout {
        gap: 12px;
    }

    .access-summary {
        gap: 8px;
    }

    .access-summary-card {
        gap: 8px;
        padding: 12px 9px;
    }

    .access-summary-icon {
        flex-basis: 32px;
        width: 32px;
        height: 32px;
        font-size: 12px;
    }

    .access-summary-card span {
        font-size: 10px;
    }

    .access-summary-card strong {
        font-size: 18px;
    }

    .access-filter-form {
        grid-template-columns: 1fr 1fr;
    }

    .access-search-field {
        grid-column: 1 / -1;
    }

    .access-search-button {
        grid-column: 1 / -1;
        width: 100%;
    }

    .access-member-item {
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
        padding: 16px;
    }

    .access-current-roles {
        padding-left: 54px;
    }

    .access-member-actions {
        padding-left: 54px;
    }

    .access-role-editor {
        max-width: 100%;
    }

    .access-role-editor > summary {
        justify-content: flex-start;
    }

    .access-role-editor-panel {
        position: relative;
        top: auto;
        right: auto;
        width: 100%;
        margin-top: 8px;
        box-shadow: 0 5px 18px rgba(22, 30, 60, .07);
    }
}

/* Small phones */

@media (max-width: 480px) {
    .admin-members-page .member-dashboard-layout {
        display: block;
    }

    .admin-members-page .member-dashboard-main {
        width: 100%;
        max-width: 100%;
    }

    .access-heading {
        align-items: flex-start;
    }

    .access-heading h1 {
        font-size: 24px;
    }

    .access-heading p {
        font-size: 12px;
    }

    .access-heading-icon {
        flex-basis: 39px;
        width: 39px;
        height: 39px;
        font-size: 15px;
    }

    .access-summary {
        grid-template-columns: 1fr;
    }

    .access-summary-card {
        padding: 11px 13px;
    }

    .access-filter-card {
        padding: 14px;
    }

    .access-filter-heading {
        align-items: flex-start;
    }

    .access-filter-form {
        grid-template-columns: 1fr;
    }

    .access-search-field,
    .access-search-button {
        grid-column: auto;
    }

    .access-list-heading {
        padding: 14px;
    }

    .access-member-item {
        padding: 14px 12px;
    }

    .access-current-roles,
    .access-member-actions {
        padding-left: 0;
    }

    .access-avatar {
        flex-basis: 38px;
        width: 38px;
        height: 38px;
    }

    .access-member-email,
    .access-member-identifiers span {
        font-size: 10px;
    }

    .access-pagination {
        padding: 12px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.access-role-editor').forEach(function (editor) {
        editor.addEventListener('toggle', function () {
            if (!editor.open) {
                return;
            }

            document.querySelectorAll('.access-role-editor').forEach(function (other) {
                if (other !== editor) {
                    other.open = false;
                }
            });
        });
    });
});
</script>
@endsection
