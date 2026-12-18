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
                    <span>{{ session('status') }}</span>
                </div>
                @endif

                @if ($errors->any())
                <div class="access-alert error" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Unable to complete the request.</strong>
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
                            <i class="fas fa-shield-alt"></i>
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
                            <span>On this page</span>
                            <strong>{{ $members->count() }}</strong>
                        </div>
                    </div>
                </div>

                {{-- SEARCH AND FILTERS --}}
                <div class="access-filter-card">
                    <div class="access-filter-heading">
                        <div>
                            <h3>Member directory</h3>
                            <p>Search accounts and filter by assigned role.</p>
                        </div>

                        <a href="{{ route('admin.access.members.index') }}" class="access-reset-link">
                            <i class="fas fa-rotate-left"></i>
                            Reset
                        </a>
                    </div>

                    <form method="GET" action="{{ route('admin.access.members.index') }}" class="access-filter-form">

                        <div class="access-search-field">
                            <label for="member-search">Search members</label>
                            <div class="access-search-input">
                                <i class="fas fa-search"></i>
                                <input type="search" id="member-search" name="search" value="{{ $search }}"
                                    placeholder="Name, email, mobile or NUSETA ID">
                            </div>
                        </div>

                        <div class="access-role-filter">
                            <label for="role-filter">Filter by role</label>
                            <select name="role" id="role-filter">
                                <option value="">All roles</option>
                                @foreach ($roles as $role)
                                <option value="{{ $role->id }}" @selected((string) $roleFilter===(string) $role->id)>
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

                {{-- MEMBER TABLE --}}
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

                    <div class="access-table-wrap">
                        <table class="access-table">
                            <thead>
                                <tr>
                                    <th class="member-column">MEMBER</th>
                                    <th class="roles-column">CURRENT ACCESS</th>
                                    <th class="manage-column">ROLE MANAGEMENT</th>
                                    <th class="actions-column">ACTIONS</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($members as $member)

                                @php
                                $memberInitials = collect(explode(' ', trim($member->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                ->join('');

                                $isSelf = auth()->id() === $member->id;
                                @endphp

                                <tr>
                                    {{-- MEMBER DETAILS --}}
                                    <td data-label="Member">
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

                                                <span class="access-member-info">
                                                    <i class="fas fa-envelope"></i>
                                                    {{ $member->email ?: 'No email recorded' }}
                                                </span>

                                                <span class="access-member-info">
                                                    <i class="fas fa-phone"></i>
                                                    {{ $member->phone ?: 'No mobile recorded' }}
                                                </span>

                                                <span class="access-member-info member-id">
                                                    <i class="fas fa-id-card"></i>
                                                    {{ $member->nuseta_id ?: 'No NUSETA ID' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- CURRENT ROLES --}}
                                    <td data-label="Current access">
                                        <div class="access-role-tags">
                                            @forelse ($member->roles as $assignedRole)
                                            <span class="access-role-tag">
                                                <i class="fas fa-shield-alt"></i>
                                                {{ $assignedRole->name }}
                                            </span>
                                            @empty
                                            <span class="access-no-role">
                                                <i class="fas fa-exclamation-circle"></i>
                                                No role assigned
                                            </span>
                                            @endforelse
                                        </div>
                                    </td>

                                    {{-- ROLE MANAGEMENT --}}
                                    <td data-label="Role management">
                                        @if ($isSelf)
                                        <span class="access-self-notice">
                                            <i class="fas fa-lock"></i>
                                            Own account protected
                                        </span>
                                        @else
                                        <details class="access-role-editor">
                                            <summary class="access-action-button role-button">
                                                <i class="fas fa-user-shield"></i>
                                                Manage roles
                                                <i class="fas fa-chevron-down access-chevron"></i>
                                            </summary>

                                            <div class="access-role-editor-panel">
                                                <div class="access-editor-heading">
                                                    <strong>Manage member access</strong>
                                                    <p>
                                                        Select all roles that should be assigned to
                                                        {{ $member->name }}.
                                                    </p>
                                                </div>

                                                <form method="POST"
                                                    action="{{ route('admin.access.members.roles.update', $member) }}"
                                                    onsubmit="return confirm('Are you sure you want to save these role changes?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <div class="access-role-options">
                                                        @foreach ($roles as $role)
                                                        <label class="access-role-option">
                                                            <input type="checkbox" name="roles[]"
                                                                value="{{ $role->id }}"
                                                                @checked($member->roles->contains('id', $role->id))>
                                                            <span>{{ $role->name }}</span>
                                                        </label>
                                                        @endforeach
                                                    </div>

                                                    <div class="access-editor-footer">
                                                        <button type="button" class="access-cancel-button"
                                                            onclick="this.closest('details').open = false">
                                                            Cancel
                                                        </button>

                                                        <button type="submit" class="access-save-button">
                                                            <i class="fas fa-save"></i>
                                                            Save roles
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </details>
                                        @endif
                                    </td>

                                    {{-- MEMBER ACTIONS --}}
                                    <td data-label="Actions">
                                        @if ($isSelf)
                                        <span class="access-self-notice">
                                            <i class="fas fa-lock"></i>
                                            Your account
                                        </span>
                                        @else
                                        <div class="access-action-group">



                                            <form method="POST"
                                                action="{{ route('admin.access.members.password-reset', $member) }}"
                                                class="access-reset-form"
                                                onsubmit="return confirm('Send a password reset link to this member?')">
                                                @csrf

                                                <select name="channel" aria-label="Password reset delivery channel"
                                                    class="access-reset-channel" required>
                                                    <option value="EMAIL" @disabled(!$member->email)>
                                                        Email
                                                    </option>
                                                    <option value="SMS" @disabled(!$member->phone)>
                                                        SMS
                                                    </option>
                                                </select>
                                                <button type="submit" class="access-action-button reset"
                                                    @disabled(!$member->email && !$member->phone)>
                                                    <i class="fas fa-key"></i>
                                                    Reset
                                                </button>



                                            </form>


                                            <button type="button" class="access-action-button message"
                                                data-member-name="{{ $member->name }}"
                                                data-member-email="{{ $member->email }}"
                                                data-member-phone="{{ $member->phone }}"
                                                data-message-url="{{ route('admin.access.members.messages.send', $member) }}"
                                                onclick="openMemberMessage(this)">
                                                <i class="fas fa-paper-plane"></i>
                                                Message
                                            </button>

                                           <a href="#"
   class="access-action-button mission-register"
   data-member-name="{{ $member->name }}"
   data-lookup-url="{{ route('admin.access.members.missions.create', $member) }}"
   onclick="openMissionRegistration(this); return false;">

    <i class="fas fa-calendar-plus"></i>
    Register for Mission
</a>



                                        </div>
                                        @endif
                                    </td>
                                </tr>

                                @empty
                                <tr>
                                    <td colspan="4">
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
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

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

{{-- MESSAGE MODAL: OUTSIDE THE MEMBER LOOP --}}
<dialog id="memberMessageModal" class="access-message-modal">
    <form method="POST" id="memberMessageForm">
        @csrf

        <div class="access-modal-header">
            <div>
                <span class="access-eyebrow">MEMBER COMMUNICATION</span>
                <h3>Send a message</h3>
                <p id="messageMemberName">Selected member</p>
            </div>

            <button type="button" class="access-modal-close" onclick="closeMemberMessage()" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="access-modal-body">
            <div class="access-recipient-card">
                <div>
                    <i class="fas fa-envelope"></i>
                    <span id="messageMemberEmail">No email recorded</span>
                </div>
                <div>
                    <i class="fas fa-phone"></i>
                    <span id="messageMemberPhone">No mobile recorded</span>
                </div>
            </div>

            <div class="access-modal-field">
                <label for="messageChannel">Delivery method</label>
                <select name="channel" id="messageChannel" required>
                    <option value="EMAIL">Email</option>
                    <option value="SMS">SMS</option>
                </select>
            </div>

            <div class="access-modal-field" id="messageSubjectField">
                <label for="messageSubject">Email subject</label>
                <input type="text" name="subject" id="messageSubject" maxlength="190" placeholder="Enter email subject">
            </div>

            <div class="access-modal-field">
                <label for="messageContent">Message</label>
                <textarea name="message" id="messageContent" rows="6" maxlength="5000" required
                    placeholder="Type your message here..."></textarea>
                <small>Maximum 5,000 characters.</small>
            </div>
        </div>

        <div class="access-modal-footer">
            <button type="button" class="access-cancel-button" onclick="closeMemberMessage()">
                Cancel
            </button>

            <button type="submit" class="access-save-button">
                <i class="fas fa-paper-plane"></i>
                Send message
            </button>
        </div>
    </form>
</dialog>

<style>
    
    .access-action-button.mission-register {
        background: #eaf8ef;
        border-color: #d7efdf;
        color: #16733b;
    }

    .access-action-button.mission-register:hover {
        background: #d9f1e1;
        border-color: #b8e2c5;
    }

    .admin-members-page {
        --access-blue: #00096A;
        --access-orange: #EF4700;
        --access-muted: #788196;
        --access-border: #e9edf3;
        color: #263047;
        width: 100%;
        min-width: 0;
        overflow-x: clip;
    }

    .admin-members-page *,
    .access-message-modal *,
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
        align-items: center;
        justify-content: space-between;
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

    /* Alerts */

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
        padding: 16px;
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

    /* Filter panel */

    .access-filter-card,
    .access-members-card {
        border: 1px solid var(--access-border);
        border-radius: 13px;
        background: #fff;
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
        box-shadow: 0 0 0 3px rgba(0, 9, 106, .06);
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

    .access-search-button:hover {
        background: #101a88;
    }

    /* Table header */

    .access-members-card {
        overflow: visible;
    }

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

    .access-table-wrap {
        width: 100%;
        min-width: 0;
    }

    .access-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .access-table thead th {
        padding: 12px 14px;
        background: #f8f9fc;
        border-bottom: 1px solid var(--access-border);
        color: #8992a3;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .8px;
        text-align: left;
    }

    .access-table thead th:first-child {
        padding-left: 20px;
    }

    .access-table tbody tr {
        border-bottom: 1px solid var(--access-border);
    }

    .access-table tbody tr:last-child {
        border-bottom: 0;
    }

    .access-table tbody tr:hover {
        background: #fcfcfe;
    }

    .access-table td {
        padding: 16px 14px;
        vertical-align: middle;
        min-width: 0;
    }

    .access-table td:first-child {
        padding-left: 20px;
    }

    .member-column {
        width: 34%;
    }

    .roles-column {
        width: 22%;
    }

    .manage-column {
        width: 21%;
    }

    .actions-column {
        width: 40%;
    }

    /* Member profile */

    .access-member-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .access-avatar {
        display: grid;
        place-items: center;
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #eef0fb;
        color: var(--access-blue);
        font-size: 12px;
        font-weight: 800;
    }

    .access-member-details {
        min-width: 0;
        flex: 1;
    }

    .access-member-name {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 5px;
    }

    .access-member-name strong {
        color: #252e40;
        font-size: 12px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .access-self-badge {
        padding: 3px 6px;
        border-radius: 12px;
        background: #eef0fb;
        color: var(--access-blue);
        font-size: 9px;
        font-weight: 700;
    }

    .access-member-info {
        display: block;
        color: #8992a3;
        font-size: 10px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    .access-member-info i {
        width: 13px;
        margin-right: 3px;
    }

    /* Roles */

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
        flex-shrink: 0;
    }

    .access-no-role {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #c27b16;
        font-size: 10px;
    }

    /* Buttons and actions */

    .access-action-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 7px 10px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.2;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s ease;
    }

    .access-action-button:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .access-role-editor {
        position: relative;
        width: 100%;
    }

    .access-role-editor>summary {
        list-style: none;
    }

    .access-role-editor>summary::-webkit-details-marker {
        display: none;
    }

    .role-button {
        width: 100%;
        border-color: #e3e7f0;
        background: #f7f8fc;
        color: var(--access-blue);
    }

    .role-button:hover {
        border-color: var(--access-blue);
        background: #eef0fb;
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
        z-index: 30;
        top: calc(100% + 8px);
        left: 0;
        width: min(310px, 85vw);
        padding: 16px;
        border: 1px solid var(--access-border);
        border-radius: 11px;
        background: #fff;
        box-shadow: 0 12px 35px rgba(22, 30, 60, .15);
    }

    .access-editor-heading strong {
        color: var(--access-blue);
        font-size: 13px;
    }

    .access-editor-heading p {
        margin: 5px 0 13px;
        color: var(--access-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .access-role-options {
        display: grid;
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
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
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

    .access-save-button:hover {
        background: #101a88;
    }

    /* Message and password actions */

    .access-action-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
    }

    .access-action-button.message {
        background: #fff3e9;
        border-color: #ffe4d1;
        color: #bd4b0a;
    }

    .access-action-button.message:hover {
        background: #ffe8d8;
    }

    .access-reset-form {
        display: flex;
        align-items: center;
        gap: 4px;
        min-width: 0;
    }

    .access-reset-channel {
        width: 65px;
        min-width: 0;
        height: 34px;
        padding: 0 4px;
        border: 1px solid #e5e8f0;
        border-radius: 6px;
        background: #fff;
        color: #596276;
        font-size: 10px;
    }

    .access-action-button.reset {
        background: #eef0fb;
        border-color: #e0e4f5;
        color: var(--access-blue);
    }

    .access-action-button.reset:hover {
        background: #e2e6f8;
    }

    .access-self-notice {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #929aaa;
        font-size: 10px;
        white-space: nowrap;
    }

    /* Empty state */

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

    /* Message modal */

    .access-message-modal {
        width: min(510px, calc(100% - 28px));
        max-width: 510px;
        max-height: 90vh;
        padding: 0;
        border: 0;
        border-radius: 15px;
        background: #fff;
        color: #263047;
        box-shadow: 0 20px 70px rgba(0, 0, 0, .25);
        overflow-y: auto;
    }

    .access-message-modal::backdrop {
        background: rgba(12, 20, 48, .58);
        backdrop-filter: blur(3px);
    }

    .access-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding: 21px;
        border-bottom: 1px solid var(--access-border);
    }

    .access-modal-header h3 {
        margin: 5px 0;
        color: var(--access-blue);
        font-size: 19px;
    }

    .access-modal-header p {
        margin: 0;
        color: var(--access-muted);
        font-size: 12px;
    }

    .access-modal-close {
        display: grid;
        place-items: center;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 8px;
        background: #f2f3f7;
        color: #596276;
        cursor: pointer;
    }

    .access-modal-body {
        display: grid;
        gap: 15px;
        padding: 20px 21px;
    }

    .access-recipient-card {
        display: grid;
        gap: 8px;
        padding: 13px;
        border: 1px solid var(--access-border);
        border-radius: 9px;
        background: #f9fafe;
    }

    .access-recipient-card div {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #667187;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .access-recipient-card i {
        width: 15px;
        color: var(--access-blue);
    }

    .access-modal-field label {
        display: block;
        margin-bottom: 6px;
        color: #505b70;
        font-size: 11px;
        font-weight: 700;
    }

    .access-modal-field input,
    .access-modal-field select,
    .access-modal-field textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e3e7ef;
        border-radius: 7px;
        background: #fff;
        color: #30394b;
        font-size: 12px;
        outline: none;
    }

    .access-modal-field textarea {
        resize: vertical;
        min-height: 120px;
    }

    .access-modal-field input:focus,
    .access-modal-field select:focus,
    .access-modal-field textarea:focus {
        border-color: var(--access-blue);
        box-shadow: 0 0 0 3px rgba(0, 9, 106, .06);
    }

    .access-modal-field small {
        display: block;
        margin-top: 5px;
        color: var(--access-muted);
        font-size: 10px;
    }

    .access-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 15px 21px;
        border-top: 1px solid var(--access-border);
    }

    .access-modal-field [hidden] {
        display: none !important;
    }

    /* Medium screens */

    @media (max-width: 1200px) {
        .access-table {
            table-layout: auto;
        }

        .member-column {
            width: 32%;
        }

        .roles-column {
            width: 20%;
        }

        .manage-column {
            width: 22%;
        }

        .actions-column {
            width: 26%;
        }

        .access-table td {
            padding: 13px 9px;
        }

        .access-table td:first-child,
        .access-table thead th:first-child {
            padding-left: 13px;
        }

        .access-action-group {
            gap: 5px;
        }
    }

    /* Tablet: compact table columns */

    @media (max-width: 991px) and (min-width: 768px) {
        .admin-members-page .member-dashboard-layout {
            gap: 12px;
        }

        .access-table thead th {
            font-size: 8px;
            padding: 10px 7px;
        }

        .access-table td {
            padding: 12px 7px;
        }

        .access-member-profile {
            gap: 7px;
        }

        .access-avatar {
            flex-basis: 32px;
            width: 32px;
            height: 32px;
            font-size: 10px;
        }

        .access-member-name strong {
            font-size: 11px;
        }

        .access-member-info {
            font-size: 9px;
        }

        .access-action-button {
            padding: 6px 7px;
            font-size: 9px;
        }

        .access-reset-channel {
            width: 57px;
            font-size: 9px;
        }
    }

    /* Mobile: transform table into member cards */

    @media (max-width: 767px) {
        .admin-members-page .member-dashboard-layout {
            display: block;
        }

        .admin-members-page .member-dashboard-main {
            width: 100%;
            max-width: 100%;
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

        .access-table-wrap {
            padding: 12px;
        }

        .access-table,
        .access-table tbody {
            display: block;
            width: 100%;
        }

        .access-table thead {
            display: none;
        }

        .access-table tbody tr {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding: 14px;
            margin-bottom: 12px;
            border: 1px solid var(--access-border);
            border-radius: 11px;
            background: #fff;
        }

        .access-table tbody tr:last-child {
            margin-bottom: 0;
        }

        .access-table td,
        .access-table td:first-child {
            display: block;
            width: 100%;
            min-width: 0;
            padding: 0;
            border: 0;
        }

        .access-table td:first-child {
            grid-column: 1 / -1;
            padding-bottom: 11px;
            border-bottom: 1px solid var(--access-border);
        }

        .access-table td::before {
            display: block;
            margin-bottom: 8px;
            color: #929aaa;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .8px;
            content: attr(data-label);
        }

        .access-table td:first-child::before {
            display: none;
        }

        .access-table td:last-child {
            grid-column: 1 / -1;
            padding-top: 11px;
            border-top: 1px solid var(--access-border);
        }

        .access-role-editor-panel {
            position: relative;
            top: auto;
            left: 0;
            width: min(310px, 90vw);
            margin-top: 7px;
        }

        .access-action-group {
            justify-content: flex-start;
        }

        .access-role-editor {
            max-width: 100%;
        }

        .access-role-editor>summary {
            justify-content: center;
        }
    }

    /* Small phones */

    @media (max-width: 480px) {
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

        .access-table-wrap {
            padding: 9px;
        }

        .access-table tbody tr {
            grid-template-columns: 1fr;
            gap: 13px;
            padding: 13px;
        }

        .access-table td:first-child,
        .access-table td:last-child {
            grid-column: auto;
        }

        .access-table td:last-child {
            padding-top: 12px;
        }

        .access-member-profile {
            align-items: flex-start;
        }

        .access-avatar {
            flex-basis: 38px;
            width: 38px;
            height: 38px;
        }

        .access-action-group {
            display: grid;
            grid-template-columns: 1fr;
            width: 100%;
        }

        .access-action-group>.access-action-button,
        .access-reset-form {
            width: 100%;
        }

        .access-reset-form {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
        }

        .access-reset-channel {
            width: 100%;
            height: 36px;
        }

        .access-action-button {
            min-height: 36px;
        }

        .access-role-editor-panel {
            width: 100%;
        }

        .access-pagination {
            padding: 12px;
        }

        .access-modal-header,
        .access-modal-body,
        .access-modal-footer {
            padding-left: 15px;
            padding-right: 15px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {

    // Keep only one role editor open at a time.
    document.querySelectorAll('.access-role-editor').forEach(function (editor) {
        editor.addEventListener('toggle', function () {
            if (!editor.open) return;

            document.querySelectorAll('.access-role-editor').forEach(function (other) {
                if (other !== editor) {
                    other.open = false;
                }
            });
        });
    });

    // Update the subject field when delivery method changes.
    const channel = document.getElementById('messageChannel');
    const subjectField = document.getElementById('messageSubjectField');
    const subject = document.getElementById('messageSubject');

    if (channel) {
        channel.addEventListener('change', updateMessageChannel);
    }

    function updateMessageChannel() {
        if (!channel || !subjectField || !subject) return;

        const isEmail = channel.value === 'EMAIL';

        subjectField.hidden = !isEmail;
        subject.required = isEmail;
    }

    // Close modal when clicking outside the dialog.
    const modal = document.getElementById('memberMessageModal');

    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.close();
            }
        });
    }
});

function openMemberMessage(button) {
    const modal = document.getElementById('memberMessageModal');
    const form = document.getElementById('memberMessageForm');

    const email = button.dataset.memberEmail || '';
    const phone = button.dataset.memberPhone || '';

    form.action = button.dataset.messageUrl;

    document.getElementById('messageMemberName').textContent =
        button.dataset.memberName || 'Selected member';

    document.getElementById('messageMemberEmail').textContent =
        email || 'No email recorded';

    document.getElementById('messageMemberPhone').textContent =
        phone || 'No mobile recorded';

    const channel = document.getElementById('messageChannel');
    const emailOption = channel.querySelector('option[value="EMAIL"]');
    const smsOption = channel.querySelector('option[value="SMS"]');

    emailOption.disabled = !email;
    smsOption.disabled = !phone;

    if (email) {
        channel.value = 'EMAIL';
    } else if (phone) {
        channel.value = 'SMS';
    } else {
        alert('This member has no recorded email address or mobile number.');
        return;
    }

    document.getElementById('messageSubject').value = '';
    document.getElementById('messageContent').value = '';

    const isEmail = channel.value === 'EMAIL';

    document.getElementById('messageSubjectField').hidden = !isEmail;
    document.getElementById('messageSubject').required = isEmail;

    if (typeof modal.showModal === 'function') {
        modal.showModal();
    }
}

function closeMemberMessage() {
    const modal = document.getElementById('memberMessageModal');

    if (modal && modal.open) {
        modal.close();
    }
}
</script>
@endsection