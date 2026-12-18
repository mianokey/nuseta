@extends('layouts.app')

@section('title', 'Review Mission Groups | NUSETA')

@section('content')
<section class="member-dashboard-page">
    <div class="container member-dashboard-container">

        <x-portal-breadcrumbs :items="[
            ['label' => 'Admin tools', 'url' => route('dashboard')],
            ['label' => 'Mission management', 'url' => route('admin.missions.index')],
            ['label' => 'Mission Groupings', 'url' => route('admin.mission-groupings.index')],
            ['label' => 'Review Groups']
        ]" />

        <div class="member-dashboard-layout">
            <x-portal-sidebar active="admin-missions" />

            <main class="member-dashboard-main admin-group-review-page">

                <style>
                    .admin-group-review-page {
                        width: 100%;
                        min-width: 0;
                    }

                    .group-review-header {
                        display: flex;
                        justify-content: space-between;
                        align-items: flex-start;
                        gap: 18px;
                        margin-bottom: 23px;
                    }
                    .review-member-phone {
    color: #475569;
    font-size: .76rem;
    font-weight: 700;
    white-space: nowrap;
    margin-left: auto;
    flex-shrink: 0;
}

.review-member-phone i {
    color: #94a3b8;
    margin-right: 4px;
}

@media(max-width: 575px) {
    .review-member-phone {
        margin-left: 48px;
        width: calc(100% - 48px);
        white-space: normal;
    }
}


                    .group-review-kicker {
                        color: #EF4700;
                        font-size: .72rem;
                        font-weight: 800;
                        letter-spacing: 1.5px;
                    }

                    .group-review-header h1 {
                        color: #00096A;
                        font-weight: 800;
                        font-size: clamp(1.4rem, 2.5vw, 1.9rem);
                        margin: 5px 0 8px;
                        line-height: 1.3;
                    }

                    .group-review-header p {
                        color: #687084;
                        margin: 0;
                        font-size: .87rem;
                        line-height: 1.7;
                    }

                    .group-review-actions {
                        display: flex;
                        align-items: center;
                        gap: 9px;
                        flex-wrap: wrap;
                    }

                    .group-review-btn {
                        border: 0;
                        border-radius: 9px;
                        padding: 10px 15px;
                        font-size: .83rem;
                        font-weight: 750;
                        text-decoration: none;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 7px;
                        min-height: 42px;
                        cursor: pointer;
                        transition: .2s ease;
                    }

                    .group-review-btn.back {
                        background: #f1f3f8;
                        color: #475569;
                    }

                    .group-review-btn.back:hover {
                        background: #e5e8f0;
                        color: #00096A;
                    }

                    .group-review-btn.publish {
                        background: #00096A;
                        color: white;
                    }

                    .group-review-btn.publish:hover {
                        background: #EF4700;
                        color: #fff;
                    }

                    .group-review-summary {
                        display: grid;
                        grid-template-columns: repeat(4, minmax(0, 1fr));
                        gap: 13px;
                        margin-bottom: 25px;
                    }

                    .group-review-summary > div {
                        background: #fff;
                        border: 1px solid #e9ebf2;
                        border-radius: 12px;
                        padding: 17px;
                        box-shadow: 0 3px 12px rgba(0, 9, 106, .025);
                        min-width: 0;
                    }

                    .group-review-summary small {
                        display: block;
                        color: #7b8292;
                        font-size: .76rem;
                        font-weight: 650;
                    }

                    .group-review-summary strong {
                        display: block;
                        font-size: 1.4rem;
                        color: #00096A;
                        font-weight: 800;
                        margin-top: 7px;
                        overflow-wrap: anywhere;
                    }

                    .group-review-section-heading {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: 12px;
                        margin-bottom: 15px;
                    }

                    .group-review-section-heading h2 {
                        color: #00096A;
                        font-size: 1.05rem;
                        font-weight: 800;
                        margin: 0;
                    }

                    .group-review-section-heading p {
                        color: #7b8292;
                        font-size: .78rem;
                        margin: 4px 0 0;
                    }

                    .group-review-grid {
                        display: grid;
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                        gap: 15px;
                        align-items: start;
                    }

                    .review-group-card {
                        background: #fff;
                        border: 1px solid #e9ebf2;
                        border-radius: 13px;
                        overflow: hidden;
                        box-shadow: 0 4px 15px rgba(0, 9, 106, .025);
                        min-width: 0;
                    }

                    .review-group-title {
                        padding: 15px 17px;
                        background: #f7f8fc;
                        border-bottom: 1px solid #edf0f5;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        gap: 10px;
                    }

                    .review-group-title h3 {
                        color: #00096A;
                        font-weight: 800;
                        margin: 0;
                        font-size: .96rem;
                    }

                    .review-group-title span {
                        color: #687084;
                        font-size: .76rem;
                        font-weight: 650;
                        white-space: nowrap;
                    }

                    .review-member {
                        display: flex;
                        align-items: center;
                        gap: 11px;
                        padding: 12px 16px;
                        border-bottom: 1px solid #f0f1f5;
                        min-width: 0;
                    }

                    .review-member:last-child {
                        border-bottom: 0;
                    }

                    .review-avatar {
                        width: 37px;
                        height: 37px;
                        border-radius: 50%;
                        background: rgba(0, 9, 106, .08);
                        color: #00096A;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        font-weight: 800;
                        font-size: .78rem;
                        flex-shrink: 0;
                    }

                    .review-member-details {
                        min-width: 0;
                        flex: 1;
                    }

                    .review-member strong {
                        display: block;
                        color: #263047;
                        font-size: .84rem;
                        font-weight: 750;
                        overflow-wrap: anywhere;
                    }

                    .review-member small {
                        display: block;
                        color: #7b8292;
                        font-size: .74rem;
                        margin-top: 3px;
                        overflow-wrap: anywhere;
                    }

                    .review-leader {
                        color: #c17b13;
                        background: #fff8e9;
                        border-radius: 20px;
                        padding: 5px 8px;
                        font-size: .68rem;
                        font-weight: 800;
                        white-space: nowrap;
                        flex-shrink: 0;
                    }

                    .review-status {
                        display: inline-flex;
                        align-items: center;
                        padding: 5px 10px;
                        border-radius: 20px;
                        font-size: .7rem;
                        font-weight: 800;
                        text-transform: uppercase;
                        letter-spacing: .3px;
                    }

                    .review-status.draft {
                        background: #fff3e8;
                        color: #b85b13;
                    }

                    .review-status.published {
                        background: #e7f7ed;
                        color: #187743;
                    }

                    .group-review-alert {
                        border-radius: 10px;
                        font-size: .86rem;
                        margin-bottom: 18px;
                    }

                    .group-review-footer {
                        margin-top: 23px;
                        padding: 14px 16px;
                        background: #f8f9fc;
                        border: 1px solid #edf0f5;
                        border-radius: 10px;
                        color: #7b8292;
                        font-size: .78rem;
                        line-height: 1.8;
                    }

                    .group-review-empty {
                        padding: 35px 20px;
                        text-align: center;
                        background: #fafbfe;
                        border: 1px dashed #d9deeb;
                        border-radius: 12px;
                        color: #687084;
                    }

                    .group-review-empty i {
                        font-size: 1.8rem;
                        color: #00096A;
                        margin-bottom: 12px;
                    }

                    .group-review-empty h3 {
                        font-size: 1rem;
                        color: #00096A;
                        font-weight: 800;
                    }

                    @media(max-width: 991.98px) {
                        .group-review-grid {
                            grid-template-columns: repeat(2, minmax(0, 1fr));
                        }
                    }

                    @media(max-width: 767.98px) {
                        .group-review-header {
                            flex-direction: column;
                        }

                        .group-review-actions {
                            width: 100%;
                        }

                        .group-review-actions form {
                            flex: 1;
                        }

                        .group-review-actions .group-review-btn {
                            width: 100%;
                        }

                        .group-review-summary {
                            grid-template-columns: repeat(2, minmax(0, 1fr));
                            gap: 9px;
                        }

                        .group-review-summary > div {
                            padding: 13px;
                        }

                        .group-review-summary strong {
                            font-size: 1.2rem;
                        }

                        .group-review-grid {
                            grid-template-columns: 1fr;
                        }
                    }

                    @media(max-width: 420px) {
                        .group-review-actions {
                            flex-direction: column;
                            align-items: stretch;
                        }

                        .group-review-actions form {
                            width: 100%;
                        }

                        .group-review-summary {
                            gap: 8px;
                        }

                        .review-member {
                            padding: 11px 12px;
                        }

                        .review-leader {
                            font-size: .63rem;
                            padding: 4px 6px;
                        }
                    }
                </style>

                @if(session('status'))
                    <div class="alert alert-success group-review-alert" role="status">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger group-review-alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="group-review-header">
                    <div>
                        <span class="group-review-kicker">MISSION GROUPING</span>

                        <h1>{{ $round->mission->name }}</h1>

                        <p>
                            <i class="far fa-calendar me-1"></i>
                            {{ $round->mission_date->format('l, d F Y') }}
                            <span class="mx-2">•</span>

                            <span class="review-status {{ $round->status }}">
                                {{ $round->status }}
                            </span>
                        </p>
                    </div>

                    <div class="group-review-actions">
                        <a href="{{ route('admin.mission-groupings.index') }}"
                           class="group-review-btn back">
                            <i class="fas fa-arrow-left"></i>
                            Grouping history
                        </a>

                        @if($round->status === 'draft')
                            <form method="POST"
                                  action="{{ route('admin.mission-groupings.publish', $round) }}"
                                  onsubmit="return confirm('Publish these groups? Members will be able to access the published grouping.');">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="group-review-btn publish">
                                    <i class="fas fa-check-circle"></i>
                                    Publish Groups
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="group-review-summary">
                    <div>
                        <small><i class="fas fa-users me-1"></i> Total members</small>
                        <strong>{{ $round->members->count() }}</strong>
                    </div>

                    <div>
                        <small><i class="fas fa-layer-group me-1"></i> Total groups</small>
                        <strong>{{ $round->groups->count() }}</strong>
                    </div>

                    <div>
                        <small><i class="fas fa-user-friends me-1"></i> Members per group</small>
                        <strong>{{ $round->group_size }}</strong>
                    </div>

                    <div>
                        <small><i class="fas fa-sliders-h me-1"></i> Grouping method</small>
                        <strong style="font-size:.95rem">
                            {{ str_replace('_', ' + ', ucfirst($round->mode)) }}
                        </strong>
                    </div>
                </div>

                <div class="group-review-section-heading">
                    <div>
                        <h2>Generated groups</h2>
                        <p>Review the members assigned to each door-to-door group.</p>
                    </div>
                </div>

                @if($round->groups->isNotEmpty())
                    <div class="group-review-grid">
                        @foreach($round->groups as $group)
                            <article class="review-group-card">

                                <div class="review-group-title">
                                    <h3>
                                        <i class="fas fa-people-group me-2"></i>
                                        {{ $group->name }}
                                    </h3>

                                    <span>{{ $group->members->count() }} members</span>
                                </div>

                                @foreach($group->members as $membership)
@php
    $member = $membership->user;

    $initials = collect(explode(' ', $member->name ?? 'M'))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');

    $rawPhone = trim((string) (
        $member?->phone ?: $member?->whatsapp_phone
    ));

    $phoneDigits = preg_replace('/\D+/', '', $rawPhone);

    if (!$phoneDigits) {
        $maskedPhone = 'Not provided';
    } else {
        $prefix = str_starts_with($rawPhone, '+254')
            ? '+254'
            : (str_starts_with($phoneDigits, '254')
                ? '254'
                : substr($phoneDigits, 0, min(3, strlen($phoneDigits))));

        $remaining = strlen($phoneDigits) - strlen($prefix);

        if ($remaining > 3) {
            $maskedPhone = $prefix
                . str_repeat('•', $remaining - 3)
                . substr($phoneDigits, -3);
        } else {
            $maskedPhone = str_repeat('•', max(0, $remaining))
                . substr($phoneDigits, -min(3, $remaining));
        }
    }
@endphp


                                    <div class="review-member">
                                        <div class="review-avatar">
                                            {{ $initials ?: 'M' }}
                                        </div>

                                        <div class="review-member-details">
                                            <strong>
                                                {{ $member->name ?? 'Member unavailable' }}
                                            </strong>

                                            <small>
                                                {{ $member->gender ?: 'Gender not set' }}

                                                @if($member->institution)
                                                    · {{ $member->institution }}
                                                @endif
                                            </small>
                                        </div>

                                        @if($member && $group->leader_user_id === $member->id)
                                            <span class="review-leader">
                                                <i class="fas fa-crown"></i> Leader
                                            </span>
                                        @endif
                                        <div class="review-member-phone">
    <i class="fas fa-phone-alt"></i>
    {{ $maskedPhone }}
</div>

                                    </div>
                                @endforeach

                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="group-review-empty">
                        <i class="fas fa-users-slash"></i>
                        <h3>No groups found</h3>
                        <p class="mb-0">This grouping round does not contain any saved groups.</p>
                    </div>
                @endif

                <div class="group-review-footer">
                    <div>
                        <i class="fas fa-user-edit me-1"></i>
                        Created by <strong>{{ $round->creator->name ?? 'Unknown' }}</strong>
                        · {{ $round->created_at->format('d M Y, H:i') }}
                    </div>

                    @if($round->published_at)
                        <div>
                            <i class="fas fa-check-circle me-1"></i>
                            Published {{ $round->published_at->format('d M Y, H:i') }}
                        </div>
                    @endif
                </div>

            </main>
        </div>
    </div>
</section>
@endsection
