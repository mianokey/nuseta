@extends('layouts.app')

@section('title', 'Communications | NUSETA')

@section('content')
<section class="member-dashboard-page admin-communications-page">
    <div class="container-fluid member-dashboard-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Admin Tools'],
            ['label' => 'Communications']
        ]" />

        <div class="member-dashboard-layout">
            <x-portal-sidebar active="admin-communications" />

            <main class="member-dashboard-main">

                {{-- PAGE HEADING --}}
                <div class="communication-heading">
                    <div>
                        <span class="communication-eyebrow">ADMINISTRATION</span>
                        <h1>Communications</h1>
                        <p>Monitor emails and SMS messages sent to NUSETA members.</p>
                    </div>

                    <div class="communication-heading-icon">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                </div>

                @if (session('status'))
                    <div class="communication-alert success">
                        <i class="fas fa-check-circle"></i>
                        {{ session('status') }}
                    </div>
                @endif

                {{-- SUMMARY --}}
                <div class="communication-stats">
                    <div class="communication-stat">
                        <div class="stat-icon total">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <span>Matching records</span>
                            <strong>{{ number_format($communications->total()) }}</strong>
                        </div>
                    </div>

                    <div class="communication-stat">
                        <div class="stat-icon sent">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <span>Current page</span>
                            <strong>{{ $communications->count() }}</strong>
                        </div>
                    </div>

                    <div class="communication-stat">
                        <div class="stat-icon page">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div>
                            <span>Page</span>
                            <strong>{{ $communications->currentPage() }}</strong>
                        </div>
                    </div>
                </div>

                {{-- FILTERS --}}
                <div class="communication-filter-card">
                    <form method="GET"
                          action="{{ route('admin.access.communications.index') }}">

                        <div class="filter-top">
                            <div>
                                <h3>All communications</h3>
                                <p>Search and filter message records.</p>
                            </div>

                            <a href="{{ route('admin.access.communications.index') }}"
                               class="filter-reset">
                                <i class="fas fa-undo"></i> Reset filters
                            </a>
                        </div>

                        <div class="filter-grid">

                            <div class="filter-field search-field">
                                <label for="search">Search</label>
                                <div class="search-input">
                                    <i class="fas fa-search"></i>
                                    <input
                                        type="search"
                                        name="search"
                                        id="search"
                                        value="{{ $search }}"
                                        placeholder="Member, email, recipient or message">
                                </div>
                            </div>

                            <div class="filter-field">
                                <label for="channel">Channel</label>
                                <select name="channel" id="channel">
                                    <option value="">All channels</option>
                                    <option value="SMS" @selected($channel === 'SMS')>SMS</option>
                                    <option value="EMAIL" @selected($channel === 'EMAIL')>Email</option>
                                </select>
                            </div>

                            <div class="filter-field">
                                <label for="status">Status</label>
                                <select name="status" id="status">
                                    <option value="">All statuses</option>
                                    <option value="PENDING" @selected($status === 'PENDING')>Pending</option>
                                    <option value="SENT" @selected($status === 'SENT')>Sent</option>
                                    <option value="FAILED" @selected($status === 'FAILED')>Failed</option>
                                </select>
                            </div>

                            <div class="filter-field">
                                <label for="date_from">From</label>
                                <input type="date"
                                       name="date_from"
                                       id="date_from"
                                       value="{{ $dateFrom }}">
                            </div>

                            <div class="filter-field">
                                <label for="date_to">To</label>
                                <input type="date"
                                       name="date_to"
                                       id="date_to"
                                       value="{{ $dateTo }}">
                            </div>

                            <div class="filter-submit">
                                <button type="submit">
                                    <i class="fas fa-filter"></i>
                                    Apply filters
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

                {{-- COMMUNICATION LIST --}}
                <div class="communication-list-card">

                    <div class="communication-list-header">
                        <div>
                            <h3>Message history</h3>
                            <p>
                                Showing {{ $communications->count() }}
                                of {{ number_format($communications->total()) }} records
                            </p>
                        </div>

                        <span class="record-count">
                            <i class="fas fa-list"></i>
                            {{ $communications->total() }} records
                        </span>
                    </div>

                    @forelse ($communications as $communication)

                        @php
                            $isEmail = strtoupper($communication->channel) === 'EMAIL';

                            $messageText = trim((string) $communication->message);

                            $preview = \Illuminate\Support\Str::limit(
                                preg_replace('/\s+/', ' ', $messageText),
                                145
                            );

                            $statusClass = match(strtoupper($communication->status)) {
                                'SENT' => 'sent',
                                'FAILED' => 'failed',
                                default => 'pending',
                            };
                        @endphp

                        <article class="communication-item">

                            <div class="communication-item-icon {{ $isEmail ? 'email' : 'sms' }}">
                                <i class="fas {{ $isEmail ? 'fa-envelope' : 'fa-comment-sms' }}"></i>
                            </div>

                            <div class="communication-item-content">

                                <div class="communication-item-top">
                                    <div class="communication-member">
                                        <strong>
                                            {{ $communication->user?->name ?? 'Unknown member' }}
                                        </strong>

                                        <span>
                                            {{ $communication->user?->nuseta_id ?? 'No NUSETA ID' }}
                                        </span>
                                    </div>

                                    <span class="communication-status {{ $statusClass }}">
                                        <span></span>
                                        {{ $communication->status }}
                                    </span>
                                </div>

                                <div class="communication-subject">
                                    {{ $communication->subject ?: ($isEmail ? 'Email message' : 'SMS message') }}
                                </div>

                                <p class="communication-preview">
                                    {{ $preview ?: 'No message content available.' }}
                                </p>

                                <div class="communication-item-bottom">

                                    <div class="communication-meta">
                                        <span>
                                            <i class="fas {{ $isEmail ? 'fa-envelope' : 'fa-mobile-alt' }}"></i>
                                            {{ $isEmail ? 'Email' : 'SMS' }}
                                        </span>

                                        <span>
                                            <i class="fas fa-clock"></i>
                                            {{ $communication->created_at?->format('d M Y, H:i') }}
                                        </span>

                                        <span>
                                            <i class="fas fa-paper-plane"></i>
                                            {{ $communication->provider ?: 'Unknown provider' }}
                                        </span>
                                    </div>

                                    <button
                                        type="button"
                                        class="communication-view-btn"
                                        data-communication-url="{{ route('admin.access.communications.show', $communication->id) }}"
                                        data-member="{{ $communication->user?->name ?? 'Unknown member' }}"
                                        data-channel="{{ $communication->channel }}"
                                        data-date="{{ $communication->created_at?->format('d M Y, H:i') }}"
                                        onclick="viewAdminCommunication(this)">

                                        View message
                                        <i class="fas fa-arrow-right"></i>
                                    </button>

                                </div>
                            </div>
                        </article>

                    @empty

                        <div class="communication-empty">
                            <div class="empty-icon">
                                <i class="fas fa-inbox"></i>
                            </div>

                            <h3>No communications found</h3>
                            <p>There are no messages matching your current filters.</p>

                            @if ($search || $channel || $status || $dateFrom || $dateTo)
                                <a href="{{ route('admin.access.communications.index') }}">
                                    Clear filters
                                </a>
                            @endif
                        </div>

                    @endforelse

                    @if ($communications->hasPages())
                        <div class="communication-pagination">
                            {{ $communications->links() }}
                        </div>
                    @endif

                </div>

            </main>
        </div>
    </div>
</section>

{{-- MESSAGE DETAILS MODAL --}}
<div class="communication-modal" id="adminCommunicationModal" aria-hidden="true">

    <div class="communication-modal-backdrop" onclick="closeAdminCommunication()"></div>

    <div class="communication-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="adminModalTitle">

        <div class="communication-modal-header">
            <div>
                <span>MESSAGE DETAILS</span>
                <h2 id="adminModalTitle">Communication</h2>
            </div>

            <button type="button"
                    class="modal-close"
                    onclick="closeAdminCommunication()"
                    aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="communication-modal-body" id="adminCommunicationContent">

            <div class="modal-loading">
                <span class="loading-spinner"></span>
                <p>Retrieving message...</p>
            </div>

        </div>

        <div class="communication-modal-footer">
            <button type="button" onclick="closeAdminCommunication()">Close</button>
        </div>

    </div>
</div>

<style>
.admin-communications-page {
    --comm-blue: #00096A;
    --comm-orange: #EF4700;
    --comm-muted: #788196;
    --comm-border: #edf0f5;
    --comm-bg: #f7f8fb;
    color: #20283a;
}

.admin-communications-page .communication-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 5px 0 25px;
}

.communication-eyebrow {
    color: var(--comm-orange);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.6px;
}

.communication-heading h1 {
    margin: 5px 0;
    color: var(--comm-blue);
    font-size: clamp(25px, 3vw, 32px);
    font-weight: 750;
    letter-spacing: -1px;
}

.communication-heading p,
.communication-filter-card p,
.communication-list-header p {
    margin: 0;
    color: var(--comm-muted);
    font-size: 13px;
}

.communication-heading-icon {
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    border-radius: 15px;
    background: #eef0fa;
    color: var(--comm-blue);
    font-size: 19px;
}

.communication-alert {
    padding: 13px 16px;
    margin-bottom: 18px;
    border-radius: 9px;
    font-size: 13px;
}

.communication-alert.success {
    background: #ecf9f0;
    color: #16733b;
}

.communication-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.communication-stat {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    padding: 19px;
    background: #fff;
    border: 1px solid var(--comm-border);
    border-radius: 12px;
}

.stat-icon {
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 39px;
    height: 39px;
    border-radius: 11px;
}

.stat-icon.total {
    background: #eff1fb;
    color: var(--comm-blue);
}

.stat-icon.sent {
    background: #eaf8ef;
    color: #16834a;
}

.stat-icon.page {
    background: #fff2e9;
    color: var(--comm-orange);
}

.communication-stat span {
    display: block;
    margin-bottom: 3px;
    color: var(--comm-muted);
    font-size: 11px;
}

.communication-stat strong {
    color: var(--comm-blue);
    font-size: 23px;
    line-height: 1.2;
}

.communication-filter-card,
.communication-list-card {
    background: #fff;
    border: 1px solid var(--comm-border);
    border-radius: 13px;
    overflow: hidden;
}

.communication-filter-card {
    margin-bottom: 20px;
    padding: 20px;
}

.filter-top,
.communication-list-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 18px;
}

.filter-top h3,
.communication-list-header h3 {
    margin: 0 0 4px;
    color: var(--comm-blue);
    font-size: 15px;
    font-weight: 750;
}

.filter-reset {
    color: var(--comm-muted);
    font-size: 12px;
    text-decoration: none;
}

.filter-reset:hover {
    color: var(--comm-orange);
}

.filter-grid {
    display: grid;
    grid-template-columns: minmax(220px, 2fr) repeat(4, minmax(110px, 1fr)) auto;
    gap: 12px;
    align-items: end;
}

.filter-field label {
    display: block;
    margin-bottom: 6px;
    color: #596276;
    font-size: 11px;
    font-weight: 700;
}

.filter-field input,
.filter-field select {
    width: 100%;
    height: 41px;
    padding: 0 11px;
    border: 1px solid #e6e9f0;
    border-radius: 7px;
    background: #fff;
    color: #30394b;
    font-size: 12px;
    outline: none;
}

.filter-field input:focus,
.filter-field select:focus {
    border-color: var(--comm-blue);
    box-shadow: 0 0 0 3px rgba(0,9,106,.06);
}

.search-input {
    position: relative;
}

.search-input i {
    position: absolute;
    left: 12px;
    top: 14px;
    color: #9ba3b2;
    font-size: 12px;
}

.search-input input {
    padding-left: 34px;
}

.filter-submit button {
    height: 41px;
    padding: 0 16px;
    border: 0;
    border-radius: 7px;
    background: var(--comm-blue);
    color: white;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.filter-submit button:hover {
    background: #101a88;
}

.communication-list-header {
    padding: 19px 21px;
    margin: 0;
    border-bottom: 1px solid var(--comm-border);
}

.record-count {
    padding: 6px 10px;
    border-radius: 20px;
    background: #f2f3f8;
    color: #657087;
    font-size: 11px;
}

.communication-item {
    display: flex;
    gap: 14px;
    padding: 19px 21px;
    border-bottom: 1px solid var(--comm-border);
    transition: background .2s ease;
}

.communication-item:hover {
    background: #fcfcfe;
}

.communication-item:last-of-type {
    border-bottom: 0;
}

.communication-item-icon {
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 39px;
    height: 39px;
    border-radius: 11px;
    font-size: 15px;
}

.communication-item-icon.email {
    color: #4656a0;
    background: #eef0fb;
}

.communication-item-icon.sms {
    color: #16834a;
    background: #eaf8ef;
}

.communication-item-content {
    min-width: 0;
    flex: 1;
}

.communication-item-top,
.communication-item-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.communication-member {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
}

.communication-member strong {
    color: #252e40;
    font-size: 13px;
    font-weight: 750;
}

.communication-member > span {
    color: #929aaa;
    font-size: 10px;
}

.communication-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 750;
    text-transform: capitalize;
}

.communication-status > span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.communication-status.sent {
    color: #16834a;
    background: #eaf8ef;
}

.communication-status.failed {
    color: #c23a35;
    background: #fff0ef;
}

.communication-status.pending {
    color: #a56a10;
    background: #fff6e6;
}

.communication-subject {
    margin-top: 9px;
    color: var(--comm-blue);
    font-size: 12px;
    font-weight: 700;
}

.communication-preview {
    margin: 5px 0 12px;
    color: #747e91;
    font-size: 12px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.communication-item-bottom {
    align-items: center;
    flex-wrap: wrap;
}

.communication-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.communication-meta span {
    color: #929aaa;
    font-size: 10px;
}

.communication-meta i {
    margin-right: 4px;
}

.communication-view-btn {
    padding: 7px 11px;
    border: 1px solid #e7eaf1;
    border-radius: 7px;
    background: #fff;
    color: var(--comm-blue);
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s ease;
}

.communication-view-btn:hover {
    border-color: var(--comm-blue);
    background: var(--comm-blue);
    color: #fff;
}

.communication-view-btn i {
    margin-left: 5px;
}

.communication-empty {
    padding: 55px 20px;
    text-align: center;
}

.empty-icon {
    display: grid;
    place-items: center;
    width: 55px;
    height: 55px;
    margin: 0 auto 15px;
    border-radius: 15px;
    background: #f0f2fa;
    color: var(--comm-blue);
    font-size: 21px;
}

.communication-empty h3 {
    margin: 0 0 7px;
    color: var(--comm-blue);
    font-size: 16px;
}

.communication-empty p {
    color: var(--comm-muted);
    font-size: 12px;
}

.communication-empty a {
    color: var(--comm-orange);
    font-size: 12px;
    font-weight: 700;
}

.communication-pagination {
    padding: 17px 20px;
    border-top: 1px solid var(--comm-border);
}

/* MODAL */

.communication-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.communication-modal.open {
    display: flex;
}

.communication-modal-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(15, 22, 45, .57);
    backdrop-filter: blur(3px);
}

.communication-modal-dialog {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 650px;
    max-height: 85vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 25px 80px rgba(0,0,0,.2);
    animation: communicationModalIn .2s ease;
}

@keyframes communicationModalIn {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}

.communication-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 19px 22px;
    border-bottom: 1px solid var(--comm-border);
}

.communication-modal-header span {
    color: var(--comm-orange);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.communication-modal-header h2 {
    margin: 4px 0 0;
    color: var(--comm-blue);
    font-size: 19px;
}

.modal-close {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 9px;
    background: #f2f3f7;
    color: #5c6577;
    cursor: pointer;
}

.communication-modal-body {
    padding: 22px;
    overflow-y: auto;
}

.modal-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 170px;
    color: var(--comm-muted);
    font-size: 12px;
}

.loading-spinner {
    width: 28px;
    height: 28px;
    margin-bottom: 12px;
    border: 3px solid #e9ebf2;
    border-top-color: var(--comm-blue);
    border-radius: 50%;
    animation: commSpin .8s linear infinite;
}

@keyframes commSpin {
    to { transform: rotate(360deg); }
}

.modal-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 20px;
}

.modal-detail {
    padding: 12px;
    border-radius: 9px;
    background: #f7f8fb;
    min-width: 0;
}

.modal-detail span {
    display: block;
    margin-bottom: 5px;
    color: #8790a1;
    font-size: 10px;
}

.modal-detail strong {
    color: #30394b;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.modal-message {
    padding: 17px;
    border: 1px solid var(--comm-border);
    border-radius: 10px;
}

.modal-message h4 {
    margin: 0 0 12px;
    color: var(--comm-blue);
    font-size: 13px;
}

.modal-message-content {
    color: #515b6e;
    font-size: 13px;
    line-height: 1.8;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.modal-error {
    margin-top: 15px;
    padding: 13px;
    border-radius: 8px;
    background: #fff0ef;
    color: #a52b26;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.modal-provider-response {
    margin-top: 15px;
}

.modal-provider-response pre {
    padding: 12px;
    border-radius: 8px;
    background: #f5f6f9;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    font-size: 11px;
}

.communication-modal-footer {
    display: flex;
    justify-content: flex-end;
    padding: 14px 22px;
    border-top: 1px solid var(--comm-border);
}

.communication-modal-footer button {
    padding: 9px 19px;
    border: 0;
    border-radius: 7px;
    background: var(--comm-blue);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

@media(max-width: 1100px) {
    .filter-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .search-field {
        grid-column: span 2;
    }
}

@media(max-width: 767px) {
    .communication-stats {
        grid-template-columns: 1fr;
        gap: 9px;
    }

    .communication-stat {
        padding: 13px;
    }

    .filter-grid {
        grid-template-columns: 1fr 1fr;
    }

    .search-field {
        grid-column: span 2;
    }

    .communication-item {
        padding: 16px 13px;
        gap: 10px;
    }

    .communication-item-top {
        align-items: flex-start;
    }

    .communication-item-bottom {
        align-items: flex-start;
    }

    .communication-meta {
        gap: 9px;
        width: 100%;
    }

    .communication-view-btn {
        margin-top: 5px;
    }

    .communication-heading-icon {
        width: 40px;
        height: 40px;
    }
}

@media(max-width: 420px) {
    .filter-grid {
        grid-template-columns: 1fr;
    }

    .search-field {
        grid-column: auto;
    }

    .modal-detail-grid {
        grid-template-columns: 1fr;
    }

    .communication-list-header {
        align-items: flex-start;
    }

    .record-count {
        white-space: nowrap;
    }
}
</style>

<script>
(function () {
    const modal = document.getElementById('adminCommunicationModal');
    const content = document.getElementById('adminCommunicationContent');

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    window.viewAdminCommunication = async function (button) {
        const url = button.dataset.communicationUrl;

        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        content.innerHTML = `
            <div class="modal-loading">
                <span class="loading-spinner"></span>
                <p>Retrieving message...</p>
            </div>
        `;

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error(
                    response.status === 404
                        ? 'The communication could not be found.'
                        : 'Unable to retrieve this message. Server response: ' + response.status
                );
            }

            const data = await response.json();

            const providerResponse = data.provider_response
                ? JSON.stringify(data.provider_response, null, 2)
                : '';

            content.innerHTML = `
                <div class="modal-detail-grid">
                    <div class="modal-detail">
                        <span>Member</span>
                        <strong>${escapeHtml(data.member || button.dataset.member)}</strong>
                    </div>

                    <div class="modal-detail">
                        <span>Channel</span>
                        <strong>${escapeHtml(data.channel || button.dataset.channel)}</strong>
                    </div>

                    <div class="modal-detail">
                        <span>Recipient</span>
                        <strong>${escapeHtml(data.recipient || 'Not available')}</strong>
                    </div>

                    <div class="modal-detail">
                        <span>Status</span>
                        <strong>${escapeHtml(data.status || 'Unknown')}</strong>
                    </div>

                    <div class="modal-detail">
                        <span>Provider</span>
                        <strong>${escapeHtml(data.provider || 'Not available')}</strong>
                    </div>

                    <div class="modal-detail">
                        <span>Date</span>
                        <strong>${escapeHtml(data.date || button.dataset.date)}</strong>
                    </div>
                </div>

                ${data.subject ? `
                    <div class="modal-detail" style="margin-bottom:15px;">
                        <span>Subject</span>
                        <strong>${escapeHtml(data.subject)}</strong>
                    </div>
                ` : ''}

                <div class="modal-message">
                    <h4>Full message</h4>
                    <div class="modal-message-content">${escapeHtml(data.message || 'No message content available.')}</div>
                </div>

                ${data.error_message ? `
                    <div class="modal-error">
                        <strong>Sending error</strong><br>
                        ${escapeHtml(data.error_message)}
                    </div>
                ` : ''}

                ${providerResponse ? `
                    <div class="modal-provider-response">
                        <h4>Provider response</h4>
                        <pre>${escapeHtml(providerResponse)}</pre>
                    </div>
                ` : ''}
            `;

        } catch (error) {
            content.innerHTML = `
                <div class="communication-empty">
                    <div class="empty-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3>Unable to load message</h3>
                    <p>${escapeHtml(error.message)}</p>
                </div>
            `;
        }
    };

    window.closeAdminCommunication = function () {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('open')) {
            window.closeAdminCommunication();
        }
    });
})();
</script>
@endsection