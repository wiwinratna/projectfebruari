@php
    $drawerNotifications = $headerDrawerNotifications ?? collect();
    $drawerUnreadCount = $headerUnreadNotificationsCount ?? 0;
    $oneMonthCutoff = now()->subMonth();

    $recentNotifications = $drawerNotifications->filter(function ($n) use ($oneMonthCutoff) {
        return $n->created_at && $n->created_at->greaterThanOrEqualTo($oneMonthCutoff);
    })->values();

    $olderNotifications = $drawerNotifications->filter(function ($n) use ($oneMonthCutoff) {
        return !$n->created_at || $n->created_at->lt($oneMonthCutoff);
    })->values();

    // Group available months for > 1 month notifications (newest first)
    $olderMonthOptions = $olderNotifications
        ->filter(fn($n) => !is_null($n->created_at))
        ->sortByDesc('created_at')
        ->groupBy(fn($n) => $n->created_at->format('Y-m'))
        ->map(function ($items, $ym) {
            $firstDate = $items->first()->created_at;
            return [
                'value' => $ym,
                'label' => $firstDate->translatedFormat('F Y'),
                'count' => $items->count(),
            ];
        })
        ->values();
@endphp

<!-- Slide-over Notifications Drawer -->
<div id="notif-drawer-root" class="fixed inset-0 hidden" style="z-index: 60;" aria-hidden="true">
    <!-- Backdrop -->
    <div id="notif-drawer-backdrop" class="fixed inset-0 backdrop-blur-sm opacity-0 transition-opacity duration-300" style="background: rgba(15, 23, 42, 0.45);"></div>

    <!-- Drawer Panel -->
    <div class="fixed inset-y-0 right-0 flex max-w-full pl-10">
        <div id="notif-drawer-panel" class="w-screen max-w-md bg-white shadow-2xl flex flex-col transform translate-x-full transition-transform duration-300">
            <!-- Header -->
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-3 bg-white">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                        <i class="fas fa-bell text-sm"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-bold text-gray-900">Notifications</h2>
                            <span id="notif-drawer-unread-pill" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-red-100 text-red-700 {{ $drawerUnreadCount > 0 ? '' : 'hidden' }}">
                                <span data-notif-unread-text>{{ $drawerUnreadCount > 99 ? '99+' : $drawerUnreadCount }}</span> unread
                            </span>
                        </div>
                        <p class="text-xs text-gray-500">Stay updated with your applications &amp; card status.</p>
                    </div>
                </div>
                <button type="button" id="notif-drawer-close" class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center transition-colors cursor-pointer" aria-label="Close notifications">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Tabs: Terbaru (< 1 Bulan) vs > 1 Bulan -->
            <div class="px-5 pt-3 pb-2.5 border-b border-gray-100 bg-gray-50/70 space-y-2">
                <div class="grid grid-cols-2 gap-2 bg-gray-100 p-1 rounded-xl">
                    <button type="button"
                            data-notif-tab="recent"
                            class="notif-tab-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-white text-red-600 shadow-sm transition-all cursor-pointer flex items-center justify-center gap-1.5">
                        <span>Terbaru</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-red-50 text-red-600">{{ $recentNotifications->count() }}</span>
                    </button>
                    <button type="button"
                            data-notif-tab="older"
                            class="notif-tab-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-600 hover:text-gray-900 transition-all cursor-pointer flex items-center justify-center gap-1.5">
                        <span>&gt; 1 Bulan</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-gray-200 text-gray-700">{{ $olderNotifications->count() }}</span>
                    </button>
                </div>

                <!-- Action + Month Filter Bar -->
                <div class="flex items-center justify-between gap-2">
                    <div id="notif-recent-caption" class="text-xs font-semibold text-gray-500">
                        1 bulan terakhir
                    </div>

                    <div id="notif-month-filter-wrap" class="hidden flex-1 relative">
                        <button type="button"
                                id="notif-month-dropdown-btn"
                                aria-expanded="false"
                                class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 shadow-sm transition-all cursor-pointer">
                            <span class="flex items-center gap-2 min-w-0 truncate">
                                <i class="fas fa-calendar-alt text-red-500 text-xs shrink-0"></i>
                                <span id="notif-month-selected-label" class="truncate">Semua Bulan ({{ $olderNotifications->count() }})</span>
                            </span>
                            <i id="notif-month-chevron" class="fas fa-chevron-down text-[10px] text-gray-400 transition-transform duration-200 shrink-0"></i>
                        </button>

                        <div id="notif-month-dropdown-menu"
                             class="hidden absolute left-0 right-0 top-full mt-2 bg-white rounded-xl border border-gray-100 shadow-xl p-2 space-y-1 z-50 overflow-y-auto"
                             style="max-height: 240px;">
                            <button type="button"
                                    class="notif-month-option w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-xs font-bold bg-red-50 text-red-600 transition-colors cursor-pointer"
                                    data-month-value="all"
                                    data-month-label="Semua Bulan ({{ $olderNotifications->count() }})">
                                <span class="truncate">Semua Bulan</span>
                                <span class="flex items-center gap-2 shrink-0">
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white text-red-600 font-bold">{{ $olderNotifications->count() }}</span>
                                    <i class="fas fa-check text-[10px] notif-month-check"></i>
                                </span>
                            </button>
                            @foreach($olderMonthOptions as $opt)
                                <button type="button"
                                        class="notif-month-option w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer"
                                        data-month-value="{{ $opt['value'] }}"
                                        data-month-label="{{ $opt['label'] }} ({{ $opt['count'] }})">
                                    <span class="truncate">{{ $opt['label'] }}</span>
                                    <span class="flex items-center gap-2 shrink-0">
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-gray-100 text-gray-600 font-semibold">{{ $opt['count'] }}</span>
                                        <i class="fas fa-check text-[10px] notif-month-check hidden"></i>
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <button type="button"
                            id="notif-mark-all-btn"
                            class="px-3 py-1.5 rounded-lg bg-gray-900 text-white text-xs font-semibold hover:bg-black transition-colors cursor-pointer shrink-0 {{ $drawerUnreadCount > 0 ? '' : 'hidden' }}">
                        Mark All Read
                    </button>
                </div>
            </div>

            <!-- List -->
            <div class="flex-1 overflow-y-auto p-4 space-y-3" id="notif-drawer-list">
                <!-- Tab 1: Recent (< 1 month) -->
                <div id="notif-panel-recent" class="space-y-3">
                    @forelse($recentNotifications as $notification)
                        @php
                            $data = $notification->data ?? [];
                            $isUnread = is_null($notification->read_at);
                            $link = $data['link'] ?? route('customer.applications');
                        @endphp
                        <div class="notif-drawer-item rounded-2xl border p-3.5 transition-all {{ $isUnread ? 'bg-red-50/60 border-red-100' : 'bg-white border-gray-100' }}"
                             data-notif-id="{{ $notification->id }}"
                             data-unread="{{ $isUnread ? '1' : '0' }}">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <p class="text-xs sm:text-sm font-bold text-gray-900 leading-snug">{{ $data['title'] ?? 'Notification' }}</p>
                                @if($isUnread)
                                    <span class="notif-unread-badge inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 border border-red-200 shrink-0">
                                        Unread
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-700 leading-relaxed">{{ $data['message'] ?? '' }}</p>
                            @if(!empty($data['event_title']) || !empty($data['opening_title']))
                                <p class="text-[11px] text-gray-500 mt-1.5">
                                    Event: {{ $data['event_title'] ?? '-' }} | Opening: {{ $data['opening_title'] ?? '-' }}
                                </p>
                            @endif
                            <div class="flex items-center justify-between gap-2 mt-2.5 pt-2 border-t border-gray-100/80">
                                <span class="text-[11px] text-gray-400">{{ $notification->created_at?->diffForHumans() }}</span>
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ $link }}" class="px-2.5 py-1 rounded-lg border border-gray-200 bg-white text-[11px] font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                                        Open
                                    </a>
                                    @if($isUnread)
                                        <button type="button"
                                                class="notif-mark-read-btn px-2.5 py-1 rounded-lg bg-blue-600 text-[11px] font-semibold text-white hover:bg-blue-700 transition-colors cursor-pointer"
                                                data-read-url="{{ route('customer.notifications.read', $notification->id) }}"
                                                data-notif-id="{{ $notification->id }}">
                                            Mark Read
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 px-4">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-bell-slash text-2xl text-gray-300"></i>
                            </div>
                            <h3 class="text-base font-bold text-gray-900 mb-1">Belum ada notifikasi baru</h3>
                            <p class="text-xs text-gray-500 max-w-xs mx-auto">Tidak ada notifikasi dalam 1 bulan terakhir.</p>
                            @if($olderNotifications->isNotEmpty())
                                <button type="button"
                                        data-switch-notif-tab="older"
                                        class="mt-4 px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-semibold text-gray-700 transition-colors cursor-pointer">
                                    Lihat Riwayat &gt; 1 Bulan ({{ $olderNotifications->count() }})
                                </button>
                            @endif
                        </div>
                    @endforelse
                </div>

                <!-- Tab 2: Older (> 1 month) -->
                <div id="notif-panel-older" class="space-y-3 hidden">
                    @forelse($olderNotifications as $notification)
                        @php
                            $data = $notification->data ?? [];
                            $isUnread = is_null($notification->read_at);
                            $link = $data['link'] ?? route('customer.applications');
                            $ym = $notification->created_at?->format('Y-m') ?? '';
                        @endphp
                        <div class="notif-drawer-item notif-older-item rounded-2xl border p-3.5 transition-all {{ $isUnread ? 'bg-red-50/60 border-red-100' : 'bg-white border-gray-100' }}"
                             data-notif-id="{{ $notification->id }}"
                             data-unread="{{ $isUnread ? '1' : '0' }}"
                             data-month="{{ $ym }}">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <p class="text-xs sm:text-sm font-bold text-gray-900 leading-snug">{{ $data['title'] ?? 'Notification' }}</p>
                                @if($isUnread)
                                    <span class="notif-unread-badge inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 border border-red-200 shrink-0">
                                        Unread
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-700 leading-relaxed">{{ $data['message'] ?? '' }}</p>
                            @if(!empty($data['event_title']) || !empty($data['opening_title']))
                                <p class="text-[11px] text-gray-500 mt-1.5">
                                    Event: {{ $data['event_title'] ?? '-' }} | Opening: {{ $data['opening_title'] ?? '-' }}
                                </p>
                            @endif
                            <div class="flex items-center justify-between gap-2 mt-2.5 pt-2 border-t border-gray-100/80">
                                <span class="text-[11px] text-gray-400">
                                    {{ $notification->created_at?->translatedFormat('d M Y') }} • {{ $notification->created_at?->diffForHumans() }}
                                </span>
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ $link }}" class="px-2.5 py-1 rounded-lg border border-gray-200 bg-white text-[11px] font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                                        Open
                                    </a>
                                    @if($isUnread)
                                        <button type="button"
                                                class="notif-mark-read-btn px-2.5 py-1 rounded-lg bg-blue-600 text-[11px] font-semibold text-white hover:bg-blue-700 transition-colors cursor-pointer"
                                                data-read-url="{{ route('customer.notifications.read', $notification->id) }}"
                                                data-notif-id="{{ $notification->id }}">
                                            Mark Read
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 px-4">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-history text-2xl text-gray-300"></i>
                            </div>
                            <h3 class="text-base font-bold text-gray-900 mb-1">Belum ada riwayat notifikasi</h3>
                            <p class="text-xs text-gray-500 max-w-xs mx-auto">Notifikasi yang berumur lebih dari 1 bulan akan muncul di sini.</p>
                        </div>
                    @endforelse

                    <div id="notif-older-empty-filter" class="hidden text-center py-10 px-4">
                        <p class="text-xs text-gray-500">Tidak ada notifikasi pada bulan yang dipilih.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const root = document.getElementById('notif-drawer-root');
    const backdrop = document.getElementById('notif-drawer-backdrop');
    const panel = document.getElementById('notif-drawer-panel');
    const closeBtn = document.getElementById('notif-drawer-close');
    const markAllBtn = document.getElementById('notif-mark-all-btn');
    const recentPanel = document.getElementById('notif-panel-recent');
    const olderPanel = document.getElementById('notif-panel-older');
    const recentCaption = document.getElementById('notif-recent-caption');
    const monthFilterWrap = document.getElementById('notif-month-filter-wrap');
    const monthDropdownBtn = document.getElementById('notif-month-dropdown-btn');
    const monthDropdownMenu = document.getElementById('notif-month-dropdown-menu');
    const monthSelectedLabel = document.getElementById('notif-month-selected-label');
    const monthChevron = document.getElementById('notif-month-chevron');
    const monthOptions = document.querySelectorAll('.notif-month-option');
    const olderEmptyFilter = document.getElementById('notif-older-empty-filter');
    const tabBtns = document.querySelectorAll('.notif-tab-btn');
    const csrfToken = @json(csrf_token());
    const markAllUrl = @json(route('customer.notifications.read-all'));

    if (!root || !backdrop || !panel) return;

    const closeMonthDropdown = () => {
        if (monthDropdownMenu) monthDropdownMenu.classList.add('hidden');
        if (monthDropdownBtn) monthDropdownBtn.setAttribute('aria-expanded', 'false');
        if (monthChevron) monthChevron.classList.remove('rotate-180');
    };

    const switchTab = (tabName) => {
        const isOlder = tabName === 'older';
        tabBtns.forEach(btn => {
            const active = btn.dataset.notifTab === tabName;
            btn.classList.toggle('bg-white', active);
            btn.classList.toggle('text-red-600', active);
            btn.classList.toggle('font-bold', active);
            btn.classList.toggle('shadow-sm', active);
            btn.classList.toggle('text-gray-600', !active);
            btn.classList.toggle('font-semibold', !active);
        });
        if (recentPanel) recentPanel.classList.toggle('hidden', isOlder);
        if (olderPanel) olderPanel.classList.toggle('hidden', !isOlder);
        if (recentCaption) recentCaption.classList.toggle('hidden', isOlder);
        if (monthFilterWrap) monthFilterWrap.classList.toggle('hidden', !isOlder);
        if (!isOlder) closeMonthDropdown();
    };

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => switchTab(btn.dataset.notifTab));
    });

    document.querySelectorAll('[data-switch-notif-tab]').forEach(btn => {
        btn.addEventListener('click', () => switchTab(btn.dataset.switchNotifTab));
    });

    if (monthDropdownBtn && monthDropdownMenu) {
        monthDropdownBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const isHidden = monthDropdownMenu.classList.contains('hidden');
            monthDropdownMenu.classList.toggle('hidden', !isHidden);
            monthDropdownBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            if (monthChevron) monthChevron.classList.toggle('rotate-180', isHidden);
        });

        monthOptions.forEach(opt => {
            opt.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const selected = opt.dataset.monthValue;

                if (monthSelectedLabel) {
                    monthSelectedLabel.textContent = opt.dataset.monthLabel || opt.textContent.trim();
                }

                monthOptions.forEach(o => {
                    const isSelected = o === opt;
                    o.classList.toggle('bg-red-50', isSelected);
                    o.classList.toggle('text-red-600', isSelected);
                    o.classList.toggle('font-bold', isSelected);
                    o.classList.toggle('text-gray-700', !isSelected);
                    o.classList.toggle('hover:bg-gray-50', !isSelected);
                    o.classList.toggle('font-medium', !isSelected);
                    const check = o.querySelector('.notif-month-check');
                    if (check) check.classList.toggle('hidden', !isSelected);
                });

                let visibleCount = 0;
                document.querySelectorAll('.notif-older-item').forEach(card => {
                    const match = selected === 'all' || card.dataset.month === selected;
                    card.classList.toggle('hidden', !match);
                    if (match) visibleCount++;
                });
                if (olderEmptyFilter) {
                    olderEmptyFilter.classList.toggle('hidden', visibleCount > 0 || document.querySelectorAll('.notif-older-item').length === 0);
                }

                closeMonthDropdown();
            });
        });

        document.addEventListener('click', function(e) {
            if (monthFilterWrap && !monthFilterWrap.contains(e.target)) {
                closeMonthDropdown();
            }
        });
    }

    const openDrawer = () => {
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
            mobileMenu.classList.add('hidden');
        }
        root.classList.remove('hidden');
        root.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            backdrop.classList.add('opacity-100');
            panel.classList.remove('translate-x-full');
            panel.classList.add('translate-x-0');
        });
    };

    const closeDrawer = () => {
        closeMonthDropdown();
        backdrop.classList.remove('opacity-100');
        backdrop.classList.add('opacity-0');
        panel.classList.remove('translate-x-0');
        panel.classList.add('translate-x-full');
        setTimeout(() => {
            root.classList.add('hidden');
            root.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }, 300);
    };

    document.querySelectorAll('[data-open-notifications-drawer]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            openDrawer();
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
    backdrop.addEventListener('click', closeDrawer);
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !root.classList.contains('hidden')) {
            closeDrawer();
        }
    });

    const syncUnreadCount = (count) => {
        const display = count > 99 ? '99+' : String(count);
        document.querySelectorAll('[data-notif-unread-badge]').forEach(el => {
            if (count > 0) {
                el.textContent = display;
                el.classList.remove('hidden');
            } else {
                el.classList.add('hidden');
            }
        });
        document.querySelectorAll('[data-notif-unread-text]').forEach(el => {
            el.textContent = display;
        });
        const pill = document.getElementById('notif-drawer-unread-pill');
        const headerText = document.getElementById('header-notif-unread-text');
        if (pill) pill.classList.toggle('hidden', count <= 0);
        if (headerText) headerText.classList.toggle('hidden', count <= 0);
        if (markAllBtn) markAllBtn.classList.toggle('hidden', count <= 0);
    };

    const markItemAsReadUI = (notifId) => {
        document.querySelectorAll(`.notif-drawer-item[data-notif-id="${notifId}"]`).forEach(card => {
            card.dataset.unread = '0';
            card.classList.remove('bg-red-50/60', 'border-red-100');
            card.classList.add('bg-white', 'border-gray-100');
            card.querySelectorAll('.notif-unread-badge, .notif-mark-read-btn').forEach(el => el.remove());
        });
        document.querySelectorAll(`[data-header-notif-id="${notifId}"]`).forEach(item => {
            item.classList.remove('bg-red-50/60', 'border', 'border-red-100');
            item.classList.add('hover:bg-gray-50');
        });
    };

    document.querySelectorAll('.notif-mark-read-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const url = btn.dataset.readUrl;
            const notifId = btn.dataset.notifId;
            if (!url) return;

            btn.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (res.ok) {
                    const data = await res.json();
                    markItemAsReadUI(notifId);
                    if (typeof data.unread_count === 'number') {
                        syncUnreadCount(data.unread_count);
                    }
                }
            } catch (err) {
                console.error(err);
            } finally {
                btn.disabled = false;
            }
        });
    });

    if (markAllBtn) {
        markAllBtn.addEventListener('click', async function() {
            markAllBtn.disabled = true;
            try {
                const res = await fetch(markAllUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (res.ok) {
                    document.querySelectorAll('.notif-drawer-item').forEach(card => {
                        markItemAsReadUI(card.dataset.notifId);
                    });
                    syncUnreadCount(0);
                    if (typeof showPublicFlash === 'function') {
                        showPublicFlash('All notifications marked as read.', 'success');
                    }
                }
            } catch (err) {
                console.error(err);
            } finally {
                markAllBtn.disabled = false;
            }
        });
    }
});
</script>
