@extends('layouts.base')

@section('body_class', 'bg-body')

@section('body')
<div class="kj-admin">
    <aside class="kj-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 px-2 pb-2 text-decoration-none">
            <img src="{{ asset('assets/brand/logo-mark.svg') }}" alt="" width="40" height="40">
            <span>
                <span class="d-block fw-bold lh-sm" style="font-size:1.05rem; letter-spacing:-.02em;">Tractor <span class="kj-accent p-0" style="background:none;">Sarthi</span></span>
                <span class="d-block text-muted-2" style="font-size:.75rem;">{{ __('Admin panel') }}</span>
            </span>
        </a>

        <ul class="nav flex-column mt-2">
            <li><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>

            <li class="nav-heading">{{ __('Catalogue') }}</li>
            @can('brands.view')
                <li><a class="nav-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}" href="{{ route('admin.brands.index') }}">{{ __('Brands') }}</a></li>
            @endcan
            @can('categories.view')
                <li><a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">{{ __('Categories') }}</a></li>
            @endcan
            @can('products.view')
                <li><a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">{{ __('Products') }}</a></li>
            @endcan
            @can('specs.view')
                <li><a class="nav-link {{ request()->routeIs('admin.specs.*') ? 'active' : '' }}" href="{{ route('admin.specs.index') }}">{{ __('Specifications') }}</a></li>
            @endcan

            <li class="nav-heading">{{ __('Marketplace') }}</li>
            @can('listings.view')
                <li><a class="nav-link {{ request()->routeIs('admin.listings.index') ? 'active' : '' }}" href="{{ route('admin.listings.index') }}">{{ __('Used listings') }}</a></li>
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.listings.queue') ? 'active' : '' }}" href="{{ route('admin.listings.queue') }}">
                        {{ __('Moderation') }}
                        @php $pending = \App\Models\UsedListing::pendingReview()->count(); @endphp
                        @if ($pending)<span class="badge badge-bad ms-auto">{{ $pending }}</span>@endif
                    </a>
                </li>
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.listings.reports') ? 'active' : '' }}" href="{{ route('admin.listings.reports') }}">
                        {{ __('Reported listings') }}
                        @php $reports = \App\Models\ListingReport::open()->count(); @endphp
                        @if ($reports)<span class="badge badge-bad ms-auto">{{ $reports }}</span>@endif
                    </a>
                </li>
            @endcan
            @can('inspections.view')
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.inspections.*') ? 'active' : '' }}" href="{{ route('admin.inspections.index') }}">
                        {{ __('Inspections') }}
                        @php $openInspections = \App\Models\Inspection::open()->count(); @endphp
                        @if ($openInspections)<span class="badge badge-warn ms-auto">{{ $openInspections }}</span>@endif
                    </a>
                </li>
            @endcan
            @can('reviews.view')
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">
                        {{ __('Reviews') }}
                        @php $pendingReviews = \App\Models\Review::where('status', 'pending')->count(); @endphp
                        @if ($pendingReviews)<span class="badge badge-bad ms-auto">{{ $pendingReviews }}</span>@endif
                    </a>
                </li>
            @endcan

            <li class="nav-heading">{{ __('Network & demand') }}</li>
            @can('leads.view')
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.leads.*') ? 'active' : '' }}" href="{{ route('admin.leads.index') }}">
                        {{ __('Leads') }}
                        @php $unassigned = \App\Models\Lead::unassigned()->count(); @endphp
                        @if ($unassigned)<span class="badge badge-bad ms-auto">{{ $unassigned }}</span>@endif
                    </a>
                </li>
            @endcan
            @can('dealers.view')
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.dealers.*') ? 'active' : '' }}" href="{{ route('admin.dealers.index') }}">
                        {{ __('Dealers') }}
                        @php $pendingDealers = \App\Models\Dealer::where('verification_status', 'pending')->count(); @endphp
                        @if ($pendingDealers)<span class="badge badge-warn ms-auto">{{ $pendingDealers }}</span>@endif
                    </a>
                </li>
            @endcan
            @can('insurance.view')
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.insurance.*') ? 'active' : '' }}" href="{{ route('admin.insurance.index') }}">
                        {{ __('Insurance') }}
                        @php $newInsurance = \App\Models\InsuranceEnquiry::where('status', 'new')->count(); @endphp
                        @if ($newInsurance)<span class="badge badge-warn ms-auto">{{ $newInsurance }}</span>@endif
                    </a>
                </li>
            @endcan
            @can('loans.view')
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.loans.*') ? 'active' : '' }}" href="{{ route('admin.loans.index') }}">
                        {{ __('Loan applications') }}
                        @php $openLoans = \App\Models\LoanApplication::whereIn('status', ['submitted', 'docs_pending'])->count(); @endphp
                        @if ($openLoans)<span class="badge badge-warn ms-auto">{{ $openLoans }}</span>@endif
                    </a>
                </li>
            @endcan

            <li class="nav-heading">{{ __('Content') }}</li>
            @can('blogs.view')
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}" href="{{ route('admin.blogs.index') }}">{{ __('News & guides') }}</a>
                </li>
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}" href="{{ route('admin.comments.index') }}">
                        {{ __('Comments') }}
                        @php $pendingComments = \App\Models\BlogComment::where('status', 'pending')->count(); @endphp
                        @if ($pendingComments)<span class="badge badge-bad ms-auto">{{ $pendingComments }}</span>@endif
                    </a>
                </li>
            @endcan
            @can('pages.view')
                <li><a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}">{{ __('Pages') }}</a></li>
            @endcan
            @can('offers.view')
                <li><a class="nav-link {{ request()->routeIs('admin.offers.*') ? 'active' : '' }}" href="{{ route('admin.offers.index') }}">{{ __('Offers') }}</a></li>
            @endcan
            @can('faqs.view')
                @foreach ([
                    'videos' => __('Videos'),
                    'banners' => __('Banners'),
                    'faqs' => __('FAQs'),
                    'testimonials' => __('Testimonials'),
                    'blog-categories' => __('Blog categories'),
                ] as $resource => $label)
                    <li>
                        <a class="nav-link {{ request()->routeIs('admin.content.*') && request()->route('resource') === $resource ? 'active' : '' }}"
                           href="{{ route('admin.content.index', $resource) }}">{{ $label }}</a>
                    </li>
                @endforeach
            @endcan
            @can('menus.view')
                <li><a class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}" href="{{ route('admin.menus.index') }}">{{ __('Menus') }}</a></li>
            @endcan
            @can('contact.view')
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}">
                        {{ __('Messages') }}
                        @php $newMessages = \App\Models\ContactMessage::where('status', 'new')->count(); @endphp
                        @if ($newMessages)<span class="badge badge-bad ms-auto">{{ $newMessages }}</span>@endif
                    </a>
                </li>
                <li><a class="nav-link {{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}" href="{{ route('admin.subscribers.index') }}">{{ __('Newsletter') }}</a></li>
            @endcan

            <li class="nav-heading">{{ __('Insight') }}</li>
            @can('reports.view')
                <li><a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">{{ __('Reports') }}</a></li>
                <li><a class="nav-link {{ request()->routeIs('admin.visitors.*') ? 'active' : '' }}" href="{{ route('admin.visitors.index') }}">{{ __('Visitors & intent') }}</a></li>
            @endcan

            <li class="nav-heading">{{ __('Search & language') }}</li>
            @can('seo.view')
                <li>
                    <a class="nav-link {{ request()->routeIs('admin.seo.redirects') ? 'active' : '' }}" href="{{ route('admin.seo.redirects') }}">
                        {{ __('Redirects & 404s') }}
                        @php $broken = \App\Models\NotFoundLog::count(); @endphp
                        @if ($broken)<span class="badge badge-warn ms-auto">{{ $broken }}</span>@endif
                    </a>
                </li>
                <li><a class="nav-link {{ request()->routeIs('admin.seo.translations') ? 'active' : '' }}" href="{{ route('admin.seo.translations') }}">{{ __('Interface language') }}</a></li>
            @endcan

            <li class="nav-heading">{{ __('Access') }}</li>
            @can('users.view')
                <li><a class="nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}" href="{{ route('admin.staff.index') }}">{{ __('Staff users') }}</a></li>
            @endcan
            @can('roles.view')
                <li><a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}">{{ __('Roles & permissions') }}</a></li>
            @endcan
        </ul>

        <div class="kj-sidebar-user">
            <span class="kj-avatar">{{ auth()->user()->initials }}</span>
            <span class="flex-grow-1 text-truncate">
                <span class="d-block small fw-semibold text-truncate">{{ auth()->user()->name }}</span>
                <span class="d-block text-muted-2 text-truncate" style="font-size:.72rem;">{{ auth()->user()->getRoleNames()->first() }}</span>
            </span>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="btn btn-outline-secondary btn-sm px-2" type="submit" title="{{ __('Log out') }}" aria-label="{{ __('Log out') }}">&#x21AA;</button>
            </form>
        </div>
    </aside>

    <div>
        <div class="kj-topbar">
            <span class="kj-topbar-title flex-grow-1">@yield('page_title', __('Dashboard'))</span>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">{{ __('View website') }}</a>
            <span class="kj-chip">{{ auth()->user()->getRoleNames()->first() }}</span>
        </div>

        <div class="kj-content">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
@endsection
