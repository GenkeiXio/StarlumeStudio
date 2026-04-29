@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')


<link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">

{{-- ── PAGE HEADER ─────────────────────────────────────────── --}}
<div class="page-header">
    <div class="page-title">
        Dashboard
        <span>Welcome back! Here's what's happening with your portfolio.</span>
    </div>
    <a href="{{ route('artworks.create') }}" class="btn btn-primary">
        <i data-lucide="plus"></i> New Artwork
    </a>
</div>

{{-- ── STAT CARDS ──────────────────────────────────────────── --}}
<div class="cards">

    <div class="card pink">
        <div class="card-icon pink">
            <i data-lucide="palette"></i>
        </div>
        <div class="card-value" data-count="{{ $artworkCount ?? 0 }}">0</div>
        <div class="card-label">Total Artworks</div>
        <div class="card-trend up">
            <i data-lucide="trending-up"></i> +3 this month
        </div>
    </div>

    <div class="card purple">
        <div class="card-icon purple">
            <i data-lucide="book-open"></i>
        </div>
        <div class="card-value" data-count="{{ $storyCount ?? 0 }}">0</div>
        <div class="card-label">Stories Published</div>
        <div class="card-trend up">
            <i data-lucide="trending-up"></i> +1 this week
        </div>
    </div>

    <div class="card green">
        <div class="card-icon green">
            <i data-lucide="message-square"></i>
        </div>
        <div class="card-value" data-count="{{ $commissionCount ?? 0 }}">0</div>
        <div class="card-label">Commissions</div>
        <div class="card-trend amber">
            <i data-lucide="clock"></i> 2 pending
        </div>
    </div>

    <div class="card blue">
        <div class="card-icon blue">
            <i data-lucide="eye"></i>
        </div>
        <div class="card-value" data-count="{{ $totalViews ?? 0 }}">0</div>
        <div class="card-label">Total Views</div>
        <div class="card-trend up">
            <i data-lucide="trending-up"></i> +12% vs last month
        </div>
    </div>

</div>

{{-- ── ANALYTICS SECTION ───────────────────────────────────── --}}
<div class="analytics">

    {{-- Page Views Chart --}}
    <div class="chart">
        <div class="chart-header">
            <span class="chart-title">Page Views</span>
            <select class="filter-select" style="padding:6px 10px;font-size:12.5px;" id="viewsPeriod">
                <option value="7">Last 7 days</option>
                <option value="30" selected>Last 30 days</option>
                <option value="90">Last 3 months</option>
            </select>
        </div>
        <canvas id="viewsChart" width="600" height="180" style="width:100%;height:180px;"></canvas>
    </div>

    {{-- Commission Status Donut --}}
    <div class="chart">
        <div class="chart-header">
            <span class="chart-title">Commissions</span>
        </div>
        <div style="display:flex;flex-direction:column;align-items:center;gap:16px;">
            <canvas id="commissionDonut" width="160" height="160"></canvas>
            <div style="display:flex;flex-direction:column;gap:8px;width:100%;">
                @foreach([
                    ['Pending',     'amber',  12],
                    ['In Progress', 'blue',    5],
                    ['In Review',   'purple',  8],
                    ['Completed',   'green',   3],
                ] as [$label, $color, $count])
                <div class="flex items-center justify-between" style="font-size:13px;">
                    <div class="flex items-center gap-8">
                        <span style="width:10px;height:10px;border-radius:50%;background:var(--{{ $color }});display:inline-block;"></span>
                        <span class="text-muted">{{ $label }}</span>
                    </div>
                    <span class="fw-600">{{ $count }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

{{-- ── BOTTOM ROW: Recent Activity + Quick Actions ────────── --}}
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;margin-top:4px;">

    {{-- Recent Activity --}}
    <div class="chart" style="height:auto;">
        <div class="chart-header">
            <span class="chart-title">Recent Activity</span>
            <a href="#" class="btn btn-ghost btn-sm">View all</a>
        </div>

        <div>
            @forelse($recentActivity ?? [] as $activity)
                <div class="activity-item">
                    <div class="activity-dot {{ $activity['color'] }}"></div>
                    <div class="activity-body">
                        <div class="activity-text">{!! $activity['text'] !!}</div>
                        <div class="activity-time">{{ $activity['time'] }}</div>
                    </div>
                </div>
            @empty
                {{-- Placeholder items --}}
                @foreach([
                    ['pink',   'You uploaded <strong>Twilight Bloom</strong>', '2 minutes ago'],
                    ['green',  '<strong>Commission</strong> from Aria Santos accepted', '1 hour ago'],
                    ['purple', 'Published story <strong>Echoes of Rain</strong>', '3 hours ago'],
                    ['amber',  'New commission request from <strong>Marco Reyes</strong>', 'Yesterday'],
                    ['pink',   'Updated <strong>Dreamscape Series</strong> artwork', '2 days ago'],
                ] as [$color, $text, $time])
                <div class="activity-item">
                    <div class="activity-dot {{ $color }}"></div>
                    <div class="activity-body">
                        <div class="activity-text">{!! $text !!}</div>
                        <div class="activity-time">{{ $time }}</div>
                    </div>
                </div>
                @endforeach
            @endforelse
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="chart" style="height:auto;">
        <div class="chart-header">
            <span class="chart-title">Quick Actions</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('artworks.create') }}" class="btn btn-primary" style="justify-content:center;">
                <i data-lucide="image-plus"></i> Upload Artwork
            </a>
            <a href="{{ route('storyworks.create') }}" class="btn btn-outline" style="justify-content:center;">
                <i data-lucide="pen-line"></i> Write a Story
            </a>
            <a href="{{ route('commissions.index') }}" class="btn btn-outline" style="justify-content:center;">
                <i data-lucide="inbox"></i> View Commissions
            </a>
            <hr class="divider" style="margin:4px 0;">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-ghost" style="justify-content:center;">
                <i data-lucide="external-link"></i> Preview Portfolio
            </a>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    // ── Page Views Bar Chart ──────────────────────────────
    const labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    const data   = [42, 68, 55, 90, 74, 110, 88];

    Admin.drawBarChart('viewsChart', labels, data, '#9b72f5');

    // Redraw on period change
    document.getElementById('viewsPeriod')?.addEventListener('change', () => {
        const randomData = labels.map(() => Math.floor(Math.random() * 120) + 20);
        Admin.drawBarChart('viewsChart', labels, randomData, '#9b72f5');
    });

    // ── Commission Donut ──────────────────────────────────
    Admin.drawDonut(
        'commissionDonut',
        [12, 5, 8, 3],
        ['#f59e0b', '#3b82f6', '#9b72f5', '#0fb37d']
    );

});
</script>
@endpush