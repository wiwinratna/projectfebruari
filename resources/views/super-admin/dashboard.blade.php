@extends('layouts.app')

@section('title', 'Super Admin Dashboard - ARISE')
@section('page-title')
    Super Admin Dashboard <span class="bg-blue-500 text-white text-sm px-2 py-1 rounded-full ml-2">System Administrator</span>
@endsection

@section('content')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
<!-- MarkerCluster CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.Default.css" />
<style>
    .leaflet-popup-content-wrapper { border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
    .leaflet-popup-content { margin: 0; }
</style>

<div class="space-y-6 pb-8">
    {{-- Greeting + highlight cards --}}
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
        <h1 class="text-2xl font-semibold text-gray-900 mb-1">Welcome, Super Admin!</h1>
        <p class="text-sm text-gray-500 mb-5">Manage system administrators, events, and monitor overall platform performance.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="flex items-center p-4 bg-[#F0F4FF] rounded-2xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#DBEAFE] mr-3 sm:mr-4 flex items-center justify-center shrink-0">
                    <i class="fas fa-user-tie text-blue-600 text-sm"></i>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-semibold text-gray-900 leading-tight">{{ $totalAdmins }}</p>
                    <p class="text-gray-500 text-xs sm:text-sm">Total Admins</p>
                    <p class="text-[11px] text-blue-600 mt-0.5">System Managers</p>
                </div>
            </div>

            <div class="flex items-center p-4 bg-[#FFF8F7] rounded-2xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#FBDAD4] mr-3 sm:mr-4 flex items-center justify-center shrink-0">
                    <i class="fas fa-exclamation-circle text-red-500 text-sm"></i>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-semibold text-gray-900 leading-tight">{{ $unassignedAdmins }}</p>
                    <p class="text-gray-500 text-xs sm:text-sm">Unassigned Admins</p>
                    <p class="text-[11px] text-red-600 mt-0.5">Need Event Assignment</p>
                </div>
            </div>

            <div class="flex items-center p-4 bg-[#FFF8F7] rounded-2xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#FBDAD4] mr-3 sm:mr-4 flex items-center justify-center shrink-0">
                    <i class="fas fa-calendar-alt text-red-500 text-sm"></i>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-semibold text-gray-900 leading-tight">{{ $totalEvents }}</p>
                    <p class="text-gray-500 text-xs sm:text-sm">Total Events</p>
                    <p class="text-[11px] text-emerald-500 mt-0.5">Registered</p>
                </div>
            </div>

            <div class="flex items-center p-4 bg-[#FFF8F7] rounded-2xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#FBDAD4] mr-3 sm:mr-4 flex items-center justify-center shrink-0">
                    <i class="fas fa-users text-red-500 text-sm"></i>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-semibold text-gray-900 leading-tight">{{ $totalCustomers }}</p>
                    <p class="text-gray-500 text-xs sm:text-sm">Total Customers</p>
                    <p class="text-[11px] text-emerald-500 mt-0.5">Registered Users</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Volunteer & Platform Insights --}}
    @php
        $totalApps = \App\Models\Application::count();
        $acceptedApps = \App\Models\Application::whereIn('status', ['accepted', 'approved'])->count();
        $activeVols = \App\Models\User::where('role', 'customer')->has('applications')->count();

        $volPercentage = $totalCustomers > 0 ? round(($activeVols / $totalCustomers) * 100) : 0;
        $appPercentage = $totalApps > 0 ? round(($acceptedApps / $totalApps) * 100) : 0;

        $wni = $nationalityStats['wni'] ?? 0;
        $wna = $nationalityStats['wna'] ?? 0;
        $unknown = $nationalityStats['unknown'] ?? 0;
        $totalNat = $wni + $wna + $unknown;
        $wniPct = $totalNat > 0 ? round(($wni / $totalNat) * 100) : 0;
        $wnaPct = $totalNat > 0 ? round(($wna / $totalNat) * 100) : 0;
        $unkPct = $totalNat > 0 ? round(($unknown / $totalNat) * 100) : 0;

        $eduOrder = ['S3','S2','S1','D4','D3','D2','D1','SMK','SMA','SMP','SD','Lainnya'];
        $totalEdu = $educationStats->sum();
        $eduChartLabels = [];
        $eduChartValues = [];
        foreach ($eduOrder as $level) {
            if (($educationStats[$level] ?? 0) > 0) {
                $eduChartLabels[] = $level;
                $eduChartValues[] = (int) $educationStats[$level];
            }
        }
        $eduPalette = ['#8B5CF6', '#3B82F6', '#06B6D4', '#F59E0B', '#F97316', '#EF4444', '#10B981', '#EC4899'];
    @endphp
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-gray-900 flex items-center">
            <i class="fas fa-chart-line text-blue-600 mr-2.5"></i> Volunteer &amp; Platform Insights
        </h2>

        {{-- Row 1: Key Metrics --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            {{-- Volunteer Engagement --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between">
                <div class="flex justify-between items-start gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Volunteer Engagement</p>
                        <h4 class="text-3xl font-bold text-gray-900 mt-1 leading-tight">{{ $activeVols }}</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Active volunteers</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 shrink-0">
                        <i class="fas fa-users-cog text-base"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="w-full bg-gray-100 rounded-full overflow-hidden" style="height: 6px;">
                        <div class="h-full rounded-full" style="width: {{ $volPercentage }}%; background: linear-gradient(90deg, #3B82F6, #60A5FA);"></div>
                    </div>
                    <p class="text-[11px] text-gray-500 mt-1.5">{{ $volPercentage }}% of total registered users</p>
                </div>
            </div>

            {{-- Application Success Rate --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between">
                <div class="flex justify-between items-start gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Application Success</p>
                        <h4 class="text-3xl font-bold text-gray-900 mt-1 leading-tight">{{ $acceptedApps }}</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Total accepted applications</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shrink-0">
                        <i class="fas fa-check-circle text-base"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="w-full bg-gray-100 rounded-full overflow-hidden" style="height: 6px;">
                        <div class="h-full rounded-full" style="width: {{ $appPercentage }}%; background: linear-gradient(90deg, #10B981, #34D399);"></div>
                    </div>
                    <p class="text-[11px] text-gray-500 mt-1.5">{{ $appPercentage }}% acceptance rate ({{ $acceptedApps }}/{{ $totalApps }})</p>
                </div>
            </div>

            {{-- Platform Content --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between">
                <div class="flex justify-between items-start gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Platform Content</p>
                        <h4 class="text-3xl font-bold text-gray-900 mt-1 leading-tight">{{ array_sum($contentStats) }}</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Total published assets</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600 shrink-0">
                        <i class="fas fa-photo-video text-base"></i>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2 mt-4 pt-3 border-t border-gray-100">
                    <div class="text-center">
                        <p class="text-base font-bold text-gray-800 leading-tight">{{ $contentStats['news'] ?? 0 }}</p>
                        <p class="text-[10px] text-gray-400 uppercase font-medium">News</p>
                    </div>
                    <div class="text-center border-l border-r border-gray-100">
                        <p class="text-base font-bold text-gray-800 leading-tight">{{ $contentStats['partners'] ?? 0 }}</p>
                        <p class="text-[10px] text-gray-400 uppercase font-medium">Partners</p>
                    </div>
                    <div class="text-center">
                        <p class="text-base font-bold text-gray-800 leading-tight">{{ $contentStats['slides'] ?? 0 }}</p>
                        <p class="text-[10px] text-gray-400 uppercase font-medium">Slides</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 2: Varied Chart Types (Doughnut + Polar Area + Smooth Area Line) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            {{-- Nationality: Doughnut Ring --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col">
                <div class="mb-4">
                    <p class="text-xs uppercase tracking-wider text-blue-600 font-semibold flex items-center">
                        <i class="fas fa-globe-asia mr-2"></i> Nationality
                    </p>
                    <p class="text-[11px] text-gray-400 mt-0.5">{{ $totalNat }} volunteer profiles</p>
                </div>
                @if($totalNat > 0)
                    <div class="flex-1 flex items-center gap-4">
                        <div class="relative flex-shrink-0" style="width: 118px; height: 118px;">
                            <canvas id="dashChartNationality"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-lg font-bold text-gray-900 leading-none">{{ $totalNat }}</span>
                                <span class="text-[10px] text-gray-400">Total</span>
                            </div>
                        </div>
                        <div class="flex-1 space-y-2 min-w-0">
                            <div class="flex items-center justify-between text-xs px-2.5 py-1.5 rounded-lg" style="background: #FEF2F2;">
                                <span class="flex items-center gap-2 font-semibold text-gray-700"><span class="w-2 h-2 rounded-full" style="background: #EF4444;"></span>WNI</span>
                                <span class="font-bold text-gray-900">{{ $wni }} <span class="text-gray-400 font-normal">({{ $wniPct }}%)</span></span>
                            </div>
                            <div class="flex items-center justify-between text-xs px-2.5 py-1.5 rounded-lg" style="background: #EFF6FF;">
                                <span class="flex items-center gap-2 font-semibold text-gray-700"><span class="w-2 h-2 rounded-full" style="background: #3B82F6;"></span>WNA</span>
                                <span class="font-bold text-gray-900">{{ $wna }} <span class="text-gray-400 font-normal">({{ $wnaPct }}%)</span></span>
                            </div>
                            @if($unknown > 0)
                                <div class="flex items-center justify-between text-xs px-2.5 py-1.5 rounded-lg" style="background: #F3F4F6;">
                                    <span class="flex items-center gap-2 font-semibold text-gray-700"><span class="w-2 h-2 rounded-full" style="background: #9CA3AF;"></span>Not Set</span>
                                    <span class="font-bold text-gray-900">{{ $unknown }} <span class="text-gray-400 font-normal">({{ $unkPct }}%)</span></span>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="flex-1 flex flex-col items-center justify-center py-6 text-gray-400">
                        <i class="fas fa-globe text-gray-200 text-3xl mb-2"></i>
                        <p class="text-xs italic">No nationality data yet.</p>
                    </div>
                @endif
            </div>

            {{-- Education Level: Polar Area Radial Chart --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col">
                <div class="mb-4">
                    <p class="text-xs uppercase tracking-wider text-amber-600 font-semibold flex items-center">
                        <i class="fas fa-graduation-cap mr-2"></i> Education Level
                    </p>
                    <p class="text-[11px] text-gray-400 mt-0.5">{{ $totalEdu }} education records</p>
                </div>
                @if($totalEdu > 0)
                    <div class="flex-1 flex items-center gap-3">
                        <div class="flex-shrink-0" style="width: 140px; height: 140px;">
                            <canvas id="dashChartEducation"></canvas>
                        </div>
                        <div class="flex-1 space-y-1.5 min-w-0 overflow-y-auto pr-1" style="max-height: 140px;">
                            @foreach($eduChartLabels as $i => $lbl)
                                @php $pct = $totalEdu > 0 ? round(($eduChartValues[$i] / $totalEdu) * 100) : 0; @endphp
                                <div class="flex items-center justify-between text-xs gap-2">
                                    <span class="flex items-center gap-1.5 font-semibold text-gray-700 truncate">
                                        <span class="w-2 h-2 rounded-full shrink-0" style="background: {{ $eduPalette[$i % count($eduPalette)] }};"></span>
                                        {{ $lbl }}
                                    </span>
                                    <span class="font-bold text-gray-900 shrink-0">{{ $eduChartValues[$i] }} <span class="text-[10px] text-gray-400 font-normal">({{ $pct }}%)</span></span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="flex-1 flex flex-col items-center justify-center py-6 text-gray-400">
                        <i class="fas fa-graduation-cap text-gray-200 text-3xl mb-2"></i>
                        <p class="text-xs italic">No education data yet.</p>
                    </div>
                @endif
            </div>

            {{-- Registration Trend: Smooth Area/Line Chart --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-emerald-600 font-semibold flex items-center">
                            <i class="fas fa-user-plus mr-2"></i> Registration Trend
                        </p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Last 12 months</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                        +{{ $volunteerTrend->sum('count') }}
                    </span>
                </div>
                <div class="flex-1" style="height: 140px;">
                    <canvas id="dashChartVolTrend"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Admin Management & Events panels (Compact) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Recent Admins --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-blue-600 font-semibold flex items-center">
                        <i class="fas fa-user-tie mr-1.5"></i> System Administrators
                    </p>
                    <h3 class="text-base font-bold text-gray-900">Admin Users</h3>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('super-admin.admins.create') }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-2.5 py-1 rounded-lg text-[11px] font-semibold transition-colors">
                        <i class="fas fa-plus mr-1"></i> Add
                    </a>
                    <a href="{{ route('super-admin.admins.index') }}" class="text-xs text-blue-600 font-semibold hover:underline">View All</a>
                </div>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($admins->take(5) as $admin)
                    <a href="{{ route('super-admin.admins.edit', $admin) }}" class="flex items-center justify-between gap-3 py-2 px-2 -mx-2 rounded-lg hover:bg-blue-50 transition-colors group">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 group-hover:text-blue-700 text-sm truncate leading-tight">{{ $admin->name }}</p>
                            <p class="text-[11px] text-gray-400 truncate mt-0.5">
                                {{ $admin->username }} &middot; {{ $admin->event?->title ?? 'Unassigned' }}
                            </p>
                        </div>
                        @if (!$admin->event_id)
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-red-50 text-red-600 shrink-0">Unassigned</span>
                        @else
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 shrink-0">Assigned</span>
                        @endif
                    </a>
                @empty
                    <div class="text-center py-6 text-xs text-gray-400">No admins found.</div>
                @endforelse
            </div>
        </div>

        {{-- Events Overview --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-red-500 font-semibold flex items-center">
                        <i class="fas fa-calendar-alt mr-1.5"></i> Events Overview
                    </p>
                    <h3 class="text-base font-bold text-gray-900">All Events</h3>
                </div>
                <a href="{{ route('super-admin.events.index') }}" class="text-xs text-red-500 font-semibold hover:underline shrink-0">View All</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($events ?? collect()->take(5) as $event)
                    <a href="{{ route('super-admin.events.show', $event) }}" class="flex items-center justify-between gap-3 py-2 px-2 -mx-2 rounded-lg hover:bg-red-50 transition-colors group">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 group-hover:text-red-700 text-sm truncate leading-tight">{{ $event->title }}</p>
                            <p class="text-[11px] text-gray-400 truncate mt-0.5">
                                {{ $event->start_at->format('d M Y') }} &middot; {{ $event->city->name ?? 'Location' }}
                            </p>
                        </div>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full shrink-0
                            @if($event->status === 'active') bg-emerald-50 text-emerald-700
                            @elseif($event->status === 'upcoming') bg-blue-50 text-blue-700
                            @else bg-gray-100 text-gray-600
                            @endif">
                            {{ ucfirst($event->status) }}
                        </span>
                    </a>
                @empty
                    <div class="text-center py-6 text-xs text-gray-400">No events found.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Event Analytics: Semi-Doughnut Gauge + Ranked Leaderboard + Vertical Rounded Columns --}}
    @php
        $statusStyles = [
            'active'    => ['color' => '#10B981', 'label' => 'Active'],
            'upcoming'  => ['color' => '#3B82F6', 'label' => 'Upcoming'],
            'planning'  => ['color' => '#EF4444', 'label' => 'Planning'],
            'completed' => ['color' => '#9CA3AF', 'label' => 'Completed'],
        ];
        $totalEvStatus = $eventsByStatus->sum();
        $evStatusLabels = [];
        $evStatusValues = [];
        $evStatusColors = [];
        foreach ($eventsByStatus as $status => $count) {
            $evStatusLabels[] = ucfirst($status);
            $evStatusValues[] = (int) $count;
            $evStatusColors[] = $statusStyles[$status]['color'] ?? '#9CA3AF';
        }
    @endphp
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-gray-900 flex items-center">
            <i class="fas fa-chart-bar text-red-500 mr-2.5"></i> Event Analytics
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            {{-- Event Status: Semi-Doughnut Gauge --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col">
                <p class="text-xs uppercase tracking-wider text-blue-600 font-semibold flex items-center mb-3">
                    <i class="fas fa-chart-pie mr-2"></i> Event Status
                </p>
                @if($totalEvStatus > 0)
                    <div class="relative mx-auto" style="width: 190px; height: 112px;">
                        <canvas id="dashChartEventStatus"></canvas>
                        <div class="absolute inset-x-0 bottom-1 flex flex-col items-center pointer-events-none">
                            <span class="text-2xl font-bold text-gray-900 leading-none">{{ $totalEvStatus }}</span>
                            <span class="text-[10px] text-gray-400 font-medium">Total Events</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap justify-center gap-x-3 gap-y-1.5 mt-3 pt-3 border-t border-gray-100">
                        @foreach($eventsByStatus as $status => $count)
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-gray-600">
                                <span class="w-2 h-2 rounded-full" style="background: {{ $statusStyles[$status]['color'] ?? '#9CA3AF' }};"></span>
                                <span class="capitalize">{{ $status }}</span>
                                <strong class="text-gray-900">{{ $count }}</strong>
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-gray-400 italic text-center py-8">No events data available.</p>
                @endif
            </div>

            {{-- Top Provinces: Modern Proportional Fill Bars (Vercel/Linear style) --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col">
                @php
                    $provMax = max((int) $topProvinces->max('count'), 1);
                    $provSum = max((int) $topProvinces->sum('count'), 1);
                @endphp
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-emerald-600 font-semibold flex items-center">
                            <i class="fas fa-map mr-2"></i> Top Provinces
                        </p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Share by event location</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                        {{ $topProvinces->count() }} Areas
                    </span>
                </div>
                <div class="space-y-2.5 flex-1 flex flex-col justify-center">
                    @forelse($topProvinces as $index => $tp)
                        @php
                            $fillPct = round(($tp->count / $provMax) * 100);
                            $sharePct = round(($tp->count / $provSum) * 100);
                        @endphp
                        <div class="relative overflow-hidden rounded-xl bg-gray-50 px-3 py-2.5">
                            <div class="absolute inset-y-0 left-0 rounded-xl transition-all duration-500"
                                 style="width: {{ max($fillPct, 10) }}%; background: {{ $index === 0 ? 'linear-gradient(90deg, rgba(16,185,129,0.22), rgba(52,211,153,0.12))' : 'linear-gradient(90deg, rgba(16,185,129,0.12), rgba(16,185,129,0.05))' }};"></div>
                            <div class="relative flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="text-[10px] font-bold w-4 text-center shrink-0 {{ $index === 0 ? 'text-emerald-700' : 'text-gray-400' }}">0{{ $index + 1 }}</span>
                                    <span class="text-xs font-semibold text-gray-800 truncate">{{ $tp->province }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <span class="text-xs font-bold text-gray-900">{{ $tp->count }}</span>
                                    <span class="text-[10px] font-medium text-gray-400">{{ $sharePct }}%</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 italic text-center py-6">No location data available.</p>
                    @endforelse
                </div>
            </div>

            {{-- 12-Month Event Trend: Smooth Gradient Area Chart --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-indigo-600 font-semibold flex items-center">
                            <i class="fas fa-chart-line mr-2"></i> 12-Month Trend
                        </p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Events started per month</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[11px] font-semibold">
                        {{ $eventTrend->sum('count') }} Events
                    </span>
                </div>
                <div class="flex-1" style="height: 150px;">
                    <canvas id="dashChartEventTrend"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Event Location Map --}}
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-gray-900 flex items-center">
            <i class="fas fa-map-marked-alt text-emerald-500 mr-2.5"></i> Global Distribution
        </h2>
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs uppercase tracking-wider text-red-500 font-semibold flex items-center">
                        <i class="fas fa-map-marked-alt mr-2"></i> Location Distribution
                    </p>
                    <h3 class="text-lg font-semibold text-gray-900">Event Map</h3>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500 font-medium">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-green-500"></span> Active</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> Upcoming</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-gray-500"></span> Completed</span>
                </div>
            </div>
            <div class="h-[320px] sm:h-[460px] z-0 w-full" id="event-map"></div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<!-- Leaflet JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/leaflet.markercluster.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const whiteTooltip = {
            backgroundColor: '#FFFFFF',
            titleColor: '#111827',
            bodyColor: '#374151',
            borderColor: '#E5E7EB',
            borderWidth: 1,
            padding: 10,
            cornerRadius: 10,
            displayColors: true,
            boxPadding: 5,
        };

        // 1. Nationality: Doughnut Ring
        const natCanvas = document.getElementById('dashChartNationality');
        if (natCanvas) {
            new Chart(natCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['WNI', 'WNA' @if($unknown > 0), 'Not Set' @endif],
                    datasets: [{
                        data: [{{ $wni }}, {{ $wna }} @if($unknown > 0), {{ $unknown }} @endif],
                        backgroundColor: ['#EF4444', '#3B82F6' @if($unknown > 0), '#D1D5DB' @endif],
                        borderColor: '#FFFFFF',
                        borderWidth: 3,
                        borderRadius: 6,
                        hoverOffset: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '74%',
                    plugins: { legend: { display: false }, tooltip: whiteTooltip }
                }
            });
        }

        // 2. Education Level: Polar Area Radial Chart
        const eduCanvas = document.getElementById('dashChartEducation');
        if (eduCanvas) {
            new Chart(eduCanvas, {
                type: 'polarArea',
                data: {
                    labels: {!! json_encode($eduChartLabels) !!},
                    datasets: [{
                        data: {!! json_encode($eduChartValues) !!},
                        backgroundColor: [
                            'rgba(139, 92, 246, 0.78)',
                            'rgba(59, 130, 246, 0.78)',
                            'rgba(6, 182, 212, 0.78)',
                            'rgba(245, 158, 11, 0.78)',
                            'rgba(249, 115, 22, 0.78)',
                            'rgba(239, 68, 68, 0.78)',
                            'rgba(16, 185, 129, 0.78)',
                            'rgba(236, 72, 153, 0.78)'
                        ],
                        borderColor: '#FFFFFF',
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: whiteTooltip },
                    scales: {
                        r: {
                            ticks: { display: false, stepSize: 1 },
                            grid: { color: 'rgba(0,0,0,0.06)' },
                            angleLines: { color: 'rgba(0,0,0,0.04)' }
                        }
                    }
                }
            });
        }

        // 3. Volunteer Registration Trend: Smooth Area/Line Chart
        const volCanvas = document.getElementById('dashChartVolTrend');
        if (volCanvas) {
            const ctx = volCanvas.getContext('2d');
            const grad = ctx.createLinearGradient(0, 0, 0, 140);
            grad.addColorStop(0, 'rgba(16, 185, 129, 0.28)');
            grad.addColorStop(1, 'rgba(16, 185, 129, 0.0)');
            new Chart(volCanvas, {
                type: 'line',
                data: {
                    labels: {!! json_encode($volunteerTrend->pluck('label')->map(fn($l) => substr($l, 0, 3))) !!},
                    datasets: [{
                        label: 'New Volunteers',
                        data: {!! json_encode($volunteerTrend->pluck('count')) !!},
                        borderColor: '#10B981',
                        backgroundColor: grad,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.42,
                        pointRadius: 4,
                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: '#10B981',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: whiteTooltip },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0, font: { size: 10 }, color: '#9CA3AF' }, grid: { color: 'rgba(0,0,0,0.04)' }, border: { display: false } },
                        x: { ticks: { font: { size: 10, weight: '600' }, color: '#6B7280' }, grid: { display: false }, border: { display: false } }
                    }
                }
            });
        }

        // 4. Event Status: Semi-Doughnut Gauge
        const evStatusCanvas = document.getElementById('dashChartEventStatus');
        if (evStatusCanvas) {
            new Chart(evStatusCanvas, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($evStatusLabels) !!},
                    datasets: [{
                        data: {!! json_encode($evStatusValues) !!},
                        backgroundColor: {!! json_encode($evStatusColors) !!},
                        borderColor: '#FFFFFF',
                        borderWidth: 3,
                        borderRadius: 6,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    rotation: -90,
                    circumference: 180,
                    cutout: '72%',
                    plugins: { legend: { display: false }, tooltip: whiteTooltip }
                }
            });
        }

        // 5. Event 12-Month Trend: Smooth Gradient Area Line Chart with Dots
        const evCanvas = document.getElementById('dashChartEventTrend');
        if (evCanvas) {
            const evCtx = evCanvas.getContext('2d');
            const evGrad = evCtx.createLinearGradient(0, 0, 0, 150);
            evGrad.addColorStop(0, 'rgba(99, 102, 241, 0.30)');
            evGrad.addColorStop(0.7, 'rgba(99, 102, 241, 0.08)');
            evGrad.addColorStop(1, 'rgba(99, 102, 241, 0.0)');
            const evTrendFullLabels = {!! json_encode($eventTrend->pluck('label')) !!};
            const evTrendData = {!! json_encode($eventTrend->pluck('count')) !!};

            new Chart(evCanvas, {
                type: 'line',
                data: {
                    labels: {!! json_encode($eventTrend->pluck('label')->map(fn($l) => substr($l, 0, 3))) !!},
                    datasets: [{
                        label: 'Events',
                        data: evTrendData,
                        borderColor: '#6366F1',
                        backgroundColor: evGrad,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.42,
                        pointRadius: evTrendData.map(v => v > 0 ? 5 : 3),
                        pointHoverRadius: 7,
                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: '#6366F1',
                        pointBorderWidth: 2.5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 8, left: 4, right: 4 } },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            ...whiteTooltip,
                            callbacks: {
                                title: (items) => evTrendFullLabels[items[0].dataIndex] || items[0].label,
                                label: (ctx) => ' ' + ctx.raw + (ctx.raw === 1 ? ' event' : ' events')
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, precision: 0, font: { size: 10 }, color: '#9CA3AF' },
                            grid: { color: 'rgba(0,0,0,0.04)' },
                            border: { display: false }
                        },
                        x: {
                            ticks: { font: { size: 10, weight: '600' }, color: '#6B7280', maxRotation: 0, autoSkip: false },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });
        }

        // 6. Event Location Map
        const events = @json($allMapEvents);

        const map = L.map('event-map').setView([0, 118], 3);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);

        const markers = L.markerClusterGroup({
            chunkedLoading: true,
            maxClusterRadius: 50,
            spiderfyOnMaxZoom: true,
            showCoverageOnHover: false
        });

        const iconColors = {
            'green': new L.Icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
            }),
            'blue': new L.Icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
            }),
            'gray': new L.Icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-grey.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
            }),
            'red': new L.Icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
            })
        };

        const statusBadgeColors = {
            'active':    'background:#DEF7EC;color:#03543F;',
            'upcoming':  'background:#DBEAFE;color:#1E40AF;',
            'completed': 'background:#F3F4F6;color:#374151;',
            'planning':  'background:#FEE2E2;color:#991B1B;'
        };

        events.forEach(ev => {
            if (ev.latitude && ev.longitude) {
                const marker = L.marker([ev.latitude, ev.longitude], { icon: iconColors[ev.status_color] || iconColors['red'] });

                const badgeStyle = statusBadgeColors[ev.status] || statusBadgeColors['planning'];
                const locationParts = [ev.city_name, ev.province_name]
                    .filter(p => p && p.trim() && !p.toLowerCase().includes('belum ditentukan'));
                const locationLine = locationParts.length > 0 ? locationParts.join(', ') : '';

                const popupContent = `
                    <div style="padding:12px;max-width:280px;font-family:system-ui,-apple-system,sans-serif;">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                            <span style="${badgeStyle}font-size:11px;font-weight:700;text-transform:uppercase;padding:2px 8px;border-radius:20px;letter-spacing:0.5px;">${ev.status}</span>
                            <span style="font-size:11px;color:#6B7280;">🌐 ${ev.country}</span>
                        </div>
                        <h4 style="font-weight:700;color:#111827;font-size:15px;margin:0 0 8px 0;line-height:1.3;">${ev.title}</h4>
                        <div style="font-size:13px;color:#4B5563;line-height:1.8;">
                            ${ev.venue !== 'TBA' ? `<div>📍 ${ev.venue}</div>` : ''}
                            ${locationLine ? `<div>🏙️ ${locationLine}</div>` : ''}
                            <div>🗓️ ${ev.start_at} — ${ev.end_at}</div>
                        </div>
                    </div>
                `;

                marker.bindPopup(popupContent, { maxWidth: 300, className: 'event-popup' });
                markers.addLayer(marker);
            }
        });

        map.addLayer(markers);

        const layerCount = markers.getLayers().length;
        if (layerCount === 1) {
            const singleMarker = markers.getLayers()[0];
            const latlng = singleMarker.getLatLng();
            map.setView(latlng, 10);
            singleMarker.openPopup();
        } else if (layerCount > 1) {
            map.fitBounds(markers.getBounds(), { padding: [50, 50], maxZoom: 12 });
        } else {
            map.setView([-2.548926, 118.0148634], 5);
        }
    });
</script>
@endsection
