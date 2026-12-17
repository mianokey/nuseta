@extends('layouts.app')

@section('title', 'My Communications | NUSETA')

@section('content')
<section class="member-dashboard-page nuseta-comms-page">
    <div class="container member-dashboard-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Member Services'],
            ['label' => 'My communications']
        ]" />

        <div class="member-dashboard-layout">
            <x-portal-sidebar active="communications" />

            <main class="member-dashboard-main">

                <div class="comms-heading">
                    <div>
                        <span class="comms-kicker">MEMBER SERVICES</span>
                        <h1>My communications</h1>
                        <p>All messages and notifications sent to your NUSETA account.</p>
                    </div>

                    <div class="comms-total">
                        <span>{{ $communications->total() }}</span>
                        <small>Messages</small>
                    </div>
                </div>

                <div class="comms-panel">

                    <form method="GET"
                          action="{{ route('member.communications.index') }}"
                          class="comms-filters">

                        <div class="comms-search">
                            <i class="fas fa-search"></i>
                            <input type="search"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="Search your communications...">
                        </div>

                        <select name="channel" aria-label="Filter by channel">
                            <option value="">All channels</option>
                            <option value="SMS" @selected($channel === 'SMS')>SMS</option>
                            <option value="EMAIL" @selected($channel === 'EMAIL')>Email</option>
                        </select>

                        <select name="status" aria-label="Filter by status">
                            <option value="">All statuses</option>
                            <option value="PENDING" @selected($status === 'PENDING')>Pending</option>
                            <option value="SENT" @selected($status === 'SENT')>Sent</option>
                            <option value="FAILED" @selected($status === 'FAILED')>Failed</option>
                        </select>

                        <input type="date"
                               name="date_from"
                               value="{{ $dateFrom }}"
                               aria-label="From date">

                        <input type="date"
                               name="date_to"
                               value="{{ $dateTo }}"
                               aria-label="To date">

                        <button type="submit" class="comms-filter-btn">
                            <i class="fas fa-filter"></i> Filter
                        </button>

                        @if(request()->hasAny(['search', 'channel', 'status', 'date_from', 'date_to']))
                            <a href="{{ route('member.communications.index') }}"
                               class="comms-reset">
                                Reset
                            </a>
                        @endif
                    </form>

                    <div class="comms-list">

                        @forelse($communications as $communication)

                            <details class="comms-card">
                                <summary class="comms-card-summary">

                                    <div class="comms-icon {{ strtolower($communication->channel) }}">
                                        <i class="fas {{ $communication->channel === 'EMAIL' ? 'fa-envelope' : 'fa-comment-dots' }}"></i>
                                    </div>

                                    <div class="comms-card-main">
                                        <div class="comms-card-topline">
                                            <span class="comms-channel">
                                                {{ $communication->channel }}
                                            </span>

                                            <span class="comms-status {{ strtolower($communication->status) }}">
                                                {{ $communication->status }}
                                            </span>
                                        </div>

                                        <h3>
                                            {{ $communication->subject ?: ($communication->channel === 'SMS' ? 'SMS notification' : 'Email notification') }}
                                        </h3>

                                        <p class="comms-preview">
                                            {{ $communication->message_preview ?: 'No message preview available.' }}
                                        </p>

                                        <div class="comms-card-date">
                                            <i class="far fa-clock"></i>
                                            {{ $communication->created_at?->format('d M Y, H:i') }}
                                        </div>
                                    </div>

                                    <div class="comms-expand">
                                        <i class="fas fa-chevron-down"></i>
                                    </div>

                                </summary>

                                <div class="comms-card-details">
                                    <div class="comms-recipient">
                                        <span>Recipient</span>
                                        <strong>{{ $communication->recipient }}</strong>
                                    </div>

                                    <button type="button"
                                            class="comms-view-btn"
                                            data-message-url="{{ route('member.communications.show', $communication->id) }}">
                                        View full message
                                        <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </details>

                        @empty

                            <div class="comms-empty">
                                <div class="comms-empty-icon">
                                    <i class="far fa-envelope-open"></i>
                                </div>
                                <h3>No communications found</h3>
                                <p>Your NUSETA messages and notifications will appear here.</p>

                                @if(request()->hasAny(['search', 'channel', 'status', 'date_from', 'date_to']))
                                    <a href="{{ route('member.communications.index') }}">
                                        Clear filters
                                    </a>
                                @endif
                            </div>

                        @endforelse

                    </div>

                    @if($communications->hasPages())
                        <div class="comms-pagination">
                            {{ $communications->links() }}
                        </div>
                    @endif

                </div>
            </main>
        </div>
    </div>
</section>

{{-- Full message modal --}}
<div class="comms-modal" id="commsModal" aria-hidden="true">
    <div class="comms-modal-backdrop" data-close-modal></div>

    <div class="comms-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="commsModalTitle">

        <div class="comms-modal-header">
            <div>
                <span class="comms-kicker">MESSAGE DETAILS</span>
                <h2 id="commsModalTitle">Communication</h2>
            </div>

            <button type="button" class="comms-modal-close" data-close-modal aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="comms-modal-content" id="commsModalContent">
            <div class="comms-loading">
                <span class="comms-spinner"></span>
                <p>Loading message...</p>
            </div>
        </div>

    </div>
</div>

<style>
.nuseta-comms-page {
    --comms-blue: #00096A;
    --comms-orange: #EF4700;
    --comms-text: #20283b;
    --comms-muted: #7b8495;
    --comms-border: #e9edf3;
}

.nuseta-comms-page .comms-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.comms-kicker {
    display: block;
    color: var(--comms-orange);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.8px;
    margin-bottom: 8px;
}

.comms-heading h1 {
    color: var(--comms-blue);
    font-size: 27px;
    font-weight: 800;
    margin: 0 0 7px;
}

.comms-heading p {
    color: var(--comms-muted);
    font-size: 13px;
    margin: 0;
}

.comms-total {
    min-width: 85px;
    padding: 13px 18px;
    text-align: center;
    background: #f3f5fb;
    border-radius: 13px;
}

.comms-total span {
    display: block;
    color: var(--comms-blue);
    font-size: 23px;
    font-weight: 800;
}

.comms-total small {
    color: var(--comms-muted);
    font-size: 11px;
}

.comms-panel {
    background: #fff;
    border: 1px solid var(--comms-border);
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 5px 25px rgba(20, 35, 75, .035);
}

.comms-filters {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 17px;
    border-bottom: 1px solid var(--comms-border);
    background: #fcfcfe;
}

.comms-search {
    position: relative;
    flex: 1 1 220px;
}

.comms-search i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: #9aa2b1;
    font-size: 13px;
}

.comms-filters input,
.comms-filters select {
    height: 41px;
    min-width: 115px;
    padding: 0 11px;
    border: 1px solid #e3e7ef;
    border-radius: 9px;
    background: #fff;
    color: var(--comms-text);
    font-size: 12px;
    outline: none;
}

.comms-search input {
    width: 100%;
    padding-left: 36px;
}

.comms-filters input:focus,
.comms-filters select:focus {
    border-color: var(--comms-blue);
}

.comms-filter-btn {
    height: 41px;
    padding: 0 16px;
    border: 0;
    border-radius: 9px;
    color: #fff;
    background: var(--comms-blue);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.comms-reset {
    color: var(--comms-muted);
    font-size: 12px;
    text-decoration: none;
    padding: 8px;
}

.comms-card {
    margin: 0;
    border-bottom: 1px solid var(--comms-border);
    transition: background .2s ease;
}

.comms-card:last-child {
    border-bottom: 0;
}

.comms-card[open] {
    background: #fcfcff;
}

.comms-card-summary {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 19px 21px;
    cursor: pointer;
    list-style: none;
}

.comms-card-summary::-webkit-details-marker {
    display: none;
}

.comms-icon {
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #eef0fb;
    color: var(--comms-blue);
    font-size: 16px;
}

.comms-icon.sms {
    background: #fff2eb;
    color: var(--comms-orange);
}

.comms-card-main {
    min-width: 0;
    flex: 1;
}

.comms-card-topline {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 5px;
}

.comms-channel {
    color: #8a92a2;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

.comms-status {
    padding: 3px 8px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
}

.comms-status.sent {
    color: #16804b;
    background: #e8f7ef;
}

.comms-status.pending {
    color: #9a6a00;
    background: #fff5d9;
}

.comms-status.failed {
    color: #c0392b;
    background: #fff0ee;
}

.comms-card-main h3 {
    color: var(--comms-text);
    font-size: 14px;
    font-weight: 750;
    margin: 0 0 5px;
}

.comms-preview {
    color: #737d8e;
    font-size: 12px;
    line-height: 1.55;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    overflow-wrap: anywhere;
}

.comms-card-date {
    color: #9aa2b1;
    font-size: 10px;
    margin-top: 8px;
}

.comms-card-date i {
    margin-right: 4px;
}

.comms-expand {
    color: #a0a8b6;
    font-size: 12px;
    transition: transform .2s ease;
}

.comms-card[open] .comms-expand {
    transform: rotate(180deg);
}

.comms-card-details {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 0 21px 18px 79px;
}

.comms-recipient span,
.comms-recipient strong {
    display: block;
}

.comms-recipient span {
    color: #9aa2b1;
    font-size: 10px;
    margin-bottom: 3px;
}

.comms-recipient strong {
    color: #505a6c;
    font-size: 11px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.comms-view-btn {
    border: 1px solid #dce1ed;
    border-radius: 8px;
    padding: 9px 13px;
    color: var(--comms-blue);
    background: white;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.comms-view-btn:hover {
    color: #fff;
    background: var(--comms-blue);
    border-color: var(--comms-blue);
}

.comms-view-btn i {
    margin-left: 6px;
}

.comms-empty {
    text-align: center;
    padding: 65px 20px;
}

.comms-empty-icon {
    width: 60px;
    height: 60px;
    display: grid;
    place-items: center;
    margin: 0 auto 15px;
    border-radius: 18px;
    background: #f1f3fa;
    color: var(--comms-blue);
    font-size: 23px;
}

.comms-empty h3 {
    color: var(--comms-blue);
    font-size: 16px;
    font-weight: 750;
}

.comms-empty p {
    color: var(--comms-muted);
    font-size: 12px;
}

.comms-empty a {
    color: var(--comms-orange);
    font-size: 12px;
    font-weight: 700;
}

.comms-pagination {
    padding: 18px;
    border-top: 1px solid var(--comms-border);
}

/* Modal */
.comms-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 99999;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.comms-modal.active {
    display: flex;
}

.comms-modal-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(10, 18, 43, .62);
    backdrop-filter: blur(4px);
}

.comms-modal-dialog {
    position: relative;
    width: 100%;
    max-width: 650px;
    max-height: 85vh;
    display: flex;
    flex-direction: column;
    background: #fff;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 25px 80px rgba(0, 0, 0, .2);
    animation: commsModalIn .2s ease;
}

@keyframes commsModalIn {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}

.comms-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 23px;
    border-bottom: 1px solid var(--comms-border);
}

.comms-modal-header h2 {
    color: var(--comms-blue);
    font-size: 19px;
    font-weight: 800;
    margin: 0;
}

.comms-modal-close {
    width: 35px;
    height: 35px;
    border: 0;
    border-radius: 10px;
    background: #f1f3f8;
    color: #596274;
    cursor: pointer;
}

.comms-modal-content {
    padding: 24px;
    overflow-y: auto;
}

.comms-detail-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 22px;
    padding-bottom: 17px;
    border-bottom: 1px solid var(--comms-border);
    margin-bottom: 20px;
}

.comms-detail-meta div {
    min-width: 130px;
}

.comms-detail-meta span {
    display: block;
    color: #929aaa;
    font-size: 10px;
    margin-bottom: 4px;
}

.comms-detail-meta strong {
    color: var(--comms-text);
    font-size: 12px;
    overflow-wrap: anywhere;
}

.comms-full-message {
    color: #41495a;
    font-size: 13px;
    line-height: 1.85;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.comms-detail-subject {
    color: var(--comms-blue);
    font-size: 16px;
    font-weight: 750;
    margin-bottom: 15px;
}

.comms-loading {
    padding: 35px;
    text-align: center;
    color: var(--comms-muted);
    font-size: 12px;
}

.comms-spinner {
    display: inline-block;
    width: 25px;
    height: 25px;
    border: 3px solid #e8ebf3;
    border-top-color: var(--comms-blue);
    border-radius: 50%;
    animation: commsSpin .7s linear infinite;
}

@keyframes commsSpin {
    to { transform: rotate(360deg); }
}

@media(max-width: 767px) {
    .nuseta-comms-page .comms-heading {
        align-items: flex-start;
    }

    .comms-heading h1 {
        font-size: 22px;
    }

    .comms-filters {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .comms-search {
        grid-column: 1 / -1;
    }

    .comms-filters input,
    .comms-filters select {
        width: 100%;
        min-width: 0;
    }

    .comms-filter-btn {
        width: 100%;
    }

    .comms-card-summary {
        padding: 15px 13px;
        gap: 10px;
    }

    .comms-icon {
        width: 37px;
        height: 37px;
        flex-basis: 37px;
    }

    .comms-card-details {
        padding: 0 13px 16px 60px;
        align-items: flex-start;
        flex-direction: column;
    }

    .comms-modal {
        padding: 10px;
    }

    .comms-modal-dialog {
        max-height: 90vh;
    }

    .comms-modal-content {
        padding: 18px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('commsModal');
    const modalContent = document.getElementById('commsModalContent');
    const modalTitle = document.getElementById('commsModalTitle');

    function closeModal() {
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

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

    document.querySelectorAll('.comms-view-btn').forEach(function (button) {
        button.addEventListener('click', async function (event) {
            event.preventDefault();
            event.stopPropagation();

            const url = button.dataset.messageUrl;

            modal.classList.add('active');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            modalTitle.textContent = 'Loading message';
            modalContent.innerHTML = `
                <div class="comms-loading">
                    <span class="comms-spinner"></span>
                    <p>Retrieving full message...</p>
                </div>
            `;

            try {
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                if (!response.ok) {
                    throw new Error('Unable to retrieve this message.');
                }

                const data = await response.json();

                modalTitle.textContent = data.subject || 'Communication details';

                modalContent.innerHTML = `
                    <div class="comms-detail-meta">
                        <div>
                            <span>CHANNEL</span>
                            <strong>${escapeHtml(data.channel)}</strong>
                        </div>
                        <div>
                            <span>STATUS</span>
                            <strong>${escapeHtml(data.status)}</strong>
                        </div>
                        <div>
                            <span>DATE</span>
                            <strong>${escapeHtml(data.date)}</strong>
                        </div>
                        <div>
                            <span>RECIPIENT</span>
                            <strong>${escapeHtml(data.recipient)}</strong>
                        </div>
                    </div>

                    ${data.subject ? `<div class="comms-detail-subject">${escapeHtml(data.subject)}</div>` : ''}

                    <div class="comms-full-message">${escapeHtml(data.message)}</div>
                `;

            } catch (error) {
                modalTitle.textContent = 'Unable to load message';
                modalContent.innerHTML = `
                    <div class="comms-loading">
                        <p>${escapeHtml(error.message)}</p>
                        <button type="button" class="comms-view-btn" onclick="location.reload()">
                            Refresh page
                        </button>
                    </div>
                `;
            }
        });
    });

    modal.querySelectorAll('[data-close-modal]').forEach(function (element) {
        element.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('active')) {
            closeModal();
        }
    });
});
</script>
@endsection