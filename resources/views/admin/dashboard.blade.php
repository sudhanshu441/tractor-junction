@extends('layouts.admin')

@section('title', __('Dashboard — Tractor Sarthi Admin'))
@section('page_title', __('Dashboard'))

@section('content')
<span class="kj-chip mb-3">{{ __('Dashboard') }}</span>
<div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
    <div>
        <h1 class="kj-page-title"><x-accent :text="__('How is the marketplace doing today?')" :word="__('doing')" /></h1>
        <p class="kj-page-sub">{{ __('Work waiting on the team, and the catalogue at a glance.') }}</p>
    </div>
</div>

@php
    $tiles = array_filter([
        ['can' => 'listings.view', 'tone' => 'lime', 'icon' => '✓', 'label' => __('Listings to review'), 'value' => $waiting['listings'], 'foot' => __('Approve or reject'), 'route' => 'admin.listings.queue'],
        ['can' => 'leads.view', 'tone' => 'mint', 'icon' => '☎', 'label' => __('Leads without an owner'), 'value' => $waiting['leads'], 'foot' => __('Assign to a dealer'), 'route' => 'admin.leads.index'],
        ['can' => 'loans.view', 'tone' => 'sage', 'icon' => '₹', 'label' => __('Open loan applications'), 'value' => $waiting['loans'], 'foot' => __('Submitted or docs pending'), 'route' => 'admin.loans.index'],
        ['can' => 'dealers.view', 'tone' => 'deep', 'icon' => '★', 'label' => __('Dealers to verify'), 'value' => $waiting['dealers'], 'foot' => __('Check KYC and approve'), 'route' => 'admin.dealers.index'],
    ], fn ($t) => auth()->user()->can($t['can']));
@endphp

@if ($tiles)
    <div class="d-flex justify-content-between align-items-baseline mb-2">
        <h2 class="kj-section-title">{{ __('Waiting for you now') }}</h2>
        <span class="small text-muted-2">{{ trans_choice(':count item needs you|:count items need you', array_sum(array_column($tiles, 'value'))) }}</span>
    </div>
    <div class="row g-3 mb-4">
        @foreach ($tiles as $t)
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route($t['route']) }}" class="kj-tile kj-tile--{{ $t['tone'] }}">
                    <span class="kj-tile-head"><span class="kj-tile-icon" aria-hidden="true">{{ $t['icon'] }}</span>{{ $t['label'] }}</span>
                    <span class="kj-tile-value">{{ number_format($t['value']) }}</span>
                    <span class="kj-tile-foot">{{ $t['foot'] }}<span class="kj-go" aria-hidden="true">&rarr;</span></span>
                </a>
            </div>
        @endforeach
    </div>
@endif

<h2 class="kj-section-title mb-2">{{ __('At a glance') }}</h2>
<div class="row g-3 mb-4">
    @foreach ([
        __('Total users') => $stats['users'],
        __('Customers') => $stats['customers'],
        __('Staff') => $stats['staff'],
        __('Brands') => $stats['brands'],
        __('States') => $stats['states'],
        __('Districts') => $stats['districts'],
    ] as $label => $value)
        <div class="col-6 col-md-4 col-xl-2">
            <div class="kj-stat">
                <div class="k">{{ $label }}</div>
                <div class="v">{{ number_format($value) }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="kj-section-title mb-3">{{ __('Recent users') }}</h2>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr><th>{{ __('Name') }}</th><th>{{ __('Mobile') }}</th><th>{{ __('Type') }}</th><th>{{ __('Joined') }}</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($recentUsers as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td class="mono small">{{ $user->masked_mobile }}</td>
                                <td><span class="badge badge-muted">{{ $user->user_type }}</span></td>
                                <td class="small text-muted-2">{{ $user->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted-2 small">{{ __('No users yet.') }}</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="kj-section-title mb-3">{{ __('Recent activity') }}</h2>
                @forelse ($recentActivity as $activity)
                    <div class="d-flex justify-content-between gap-2 py-2 border-bottom">
                        <span class="small">
                            {{ $activity->description }}
                            @if ($activity->causer)<span class="text-muted-2">— {{ $activity->causer->name }}</span>@endif
                        </span>
                        <span class="small text-muted-2 mono text-nowrap">{{ $activity->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="small text-muted-2 mb-0">{{ __('Nothing logged yet. Every create, update and delete on business data is recorded here.') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
