@extends('layouts.app')

@section('title', 'Manage Volunteers - ARISE')
@section('page-title')
    Manage Volunteers <span class="bg-blue-500 text-white text-sm px-2 py-1 rounded-full ml-2">Super Admin</span>
@endsection

@section('content')
<div class="space-y-8">

    {{-- Greeting + Stat Cards (sama persis style dashboard) --}}
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
        <h1 class="text-2xl font-semibold text-gray-900 mb-2">Volunteer Overview</h1>
        <p class="text-gray-500 mb-6">Ringkasan data volunteer, pendaftaran, dan statistik profil.</p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="flex items-center p-4 bg-[#F0F4FF] rounded-2xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#DBEAFE] mr-3 sm:mr-4 flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-sm"></i>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-semibold text-gray-900">{{ $totalVolunteers }}</p>
                    <p class="text-gray-500 text-xs sm:text-sm">Total Volunteer</p>
                    <p class="text-gray-400 text-[11px] mt-0.5">Semua akun terdaftar</p>
                </div>
            </div>

            <div class="flex items-center p-4 bg-[#F0FDF4] rounded-2xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#D1FAE5] mr-3 sm:mr-4 flex items-center justify-center">
                    <i class="fas fa-id-card text-emerald-600 text-sm"></i>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-semibold text-gray-900">{{ $withProfile }}</p>
                    <p class="text-gray-500 text-xs sm:text-sm">Profil Lengkap</p>
                    <p class="text-gray-400 text-[11px] mt-0.5">Kelengkapan &gt; 75%</p>
                </div>
            </div>

            <div class="flex items-center p-4 bg-[#FFFBEB] rounded-2xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#FEF3C7] mr-3 sm:mr-4 flex items-center justify-center">
                    <i class="fas fa-user-clock text-amber-600 text-sm"></i>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-semibold text-gray-900">{{ $incompleteProfile }}</p>
                    <p class="text-gray-500 text-xs sm:text-sm">Belum Lengkap</p>
                    <p class="text-gray-400 text-[11px] mt-0.5">Kelengkapan &le; 75%</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Search & Filter --}}
    @php
        $filterOptions = [
            '' => 'Semua Profil',
            'complete' => 'Profil Lengkap',
            'incomplete' => 'Profil Belum Lengkap',
        ];
        $currentFilter = (string) request('filter', '');
        $currentFilterLabel = $filterOptions[$currentFilter] ?? 'Semua Profil';

        $sortOptions = [
            'latest' => 'Terbaru',
            'oldest' => 'Terlama',
            'name' => 'Nama A-Z',
        ];
        $currentSort = (string) request('sort', 'latest');
        $currentSortLabel = $sortOptions[$currentSort] ?? 'Terbaru';
    @endphp
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
        <form method="GET" action="{{ route('super-admin.volunteers.index') }}" id="volunteer-filter-form" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau username..."
                       class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
            </div>
            <div class="flex gap-2 flex-wrap">
                {{-- Custom Dropdown: Filter Profil --}}
                <div class="relative vol-custom-dropdown" data-dropdown="filter" style="min-width: 185px;">
                    <input type="hidden" name="filter" value="{{ $currentFilter }}" class="vol-dropdown-input">
                    <button type="button"
                            class="vol-dropdown-btn w-full flex items-center justify-between gap-2 px-4 py-2.5 border border-gray-200 rounded-xl bg-white hover:bg-gray-50 text-sm font-medium text-gray-700 shadow-sm transition-all cursor-pointer"
                            aria-expanded="false">
                        <span class="flex items-center gap-2 truncate">
                            <i class="fas fa-filter text-blue-500 text-xs shrink-0"></i>
                            <span class="vol-dropdown-label truncate">{{ $currentFilterLabel }}</span>
                        </span>
                        <i class="fas fa-chevron-down text-xs text-gray-400 vol-dropdown-chevron transition-transform duration-200 shrink-0"></i>
                    </button>
                    <div class="vol-dropdown-menu hidden absolute left-0 right-0 top-full mt-2 bg-white rounded-xl border border-gray-100 shadow-xl p-2 space-y-1 z-50">
                        @foreach($filterOptions as $val => $label)
                            @php $active = $currentFilter === $val; @endphp
                            <button type="button"
                                    class="vol-dropdown-option w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-sm transition-colors cursor-pointer {{ $active ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-50 font-medium' }}"
                                    data-value="{{ $val }}"
                                    data-label="{{ $label }}">
                                <span class="truncate">{{ $label }}</span>
                                <i class="fas fa-check text-xs vol-dropdown-check {{ $active ? '' : 'hidden' }}"></i>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Custom Dropdown: Urutkan --}}
                <div class="relative vol-custom-dropdown" data-dropdown="sort" style="min-width: 145px;">
                    <input type="hidden" name="sort" value="{{ $currentSort }}" class="vol-dropdown-input">
                    <button type="button"
                            class="vol-dropdown-btn w-full flex items-center justify-between gap-2 px-4 py-2.5 border border-gray-200 rounded-xl bg-white hover:bg-gray-50 text-sm font-medium text-gray-700 shadow-sm transition-all cursor-pointer"
                            aria-expanded="false">
                        <span class="flex items-center gap-2 truncate">
                            <i class="fas fa-sort text-gray-400 text-xs shrink-0"></i>
                            <span class="vol-dropdown-label truncate">{{ $currentSortLabel }}</span>
                        </span>
                        <i class="fas fa-chevron-down text-xs text-gray-400 vol-dropdown-chevron transition-transform duration-200 shrink-0"></i>
                    </button>
                    <div class="vol-dropdown-menu hidden absolute right-0 top-full mt-2 bg-white rounded-xl border border-gray-100 shadow-xl p-2 space-y-1 z-50" style="min-width: 160px;">
                        @foreach($sortOptions as $val => $label)
                            @php $active = $currentSort === $val; @endphp
                            <button type="button"
                                    class="vol-dropdown-option w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-sm transition-colors cursor-pointer {{ $active ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-50 font-medium' }}"
                                    data-value="{{ $val }}"
                                    data-label="{{ $label }}">
                                <span class="truncate">{{ $label }}</span>
                                <i class="fas fa-check text-xs vol-dropdown-check {{ $active ? '' : 'hidden' }}"></i>
                            </button>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition-colors text-sm cursor-pointer">
                    <i class="fas fa-search mr-1"></i> Cari
                </button>
                @if(request()->hasAny(['search','filter','sort']))
                    <a href="{{ route('super-admin.volunteers.index') }}" class="px-4 py-2.5 border border-gray-200 rounded-xl text-gray-700 hover:bg-gray-50 font-semibold transition-colors text-sm flex items-center">
                        <i class="fas fa-times mr-1"></i> Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if(session('status'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('status') }}
        </div>
    @endif

    {{-- Volunteer Table --}}
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Daftar Volunteer <span class="text-sm font-normal text-gray-500 ml-1">({{ $volunteers->total() }} data)</span></h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Volunteer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profil</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lamaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bergabung</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($volunteers as $volunteer)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-[#DBEAFE] flex items-center justify-center mr-3 flex-shrink-0 overflow-hidden">
                                        @if($volunteer->profile?->profile_photo)
                                            <img src="{{ asset('storage/' . $volunteer->profile->profile_photo) }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-blue-700 font-semibold text-sm">{{ strtoupper(substr($volunteer->name,0,2)) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">{{ $volunteer->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $volunteer->username }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm text-gray-600">{{ $volunteer->email }}</p>
                                <p class="text-xs text-gray-500">{{ $volunteer->profile?->phone ?? '—' }}</p>
                                @if($volunteer->profile?->nik)
                                    <p class="text-[11px] font-mono text-emerald-700 font-semibold mt-0.5"><i class="fas fa-id-card text-[10px] mr-1"></i>NIK: {{ $volunteer->profile->nik }}</p>
                                @elseif(($volunteer->profile?->nationality_type ?? '') === 'wna')
                                    <span class="text-[10px] text-gray-500 bg-gray-100 rounded px-1.5 py-0.5 mt-0.5 inline-block">WNA</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php $c = $volunteer->profile_completion; @endphp
                                <div class="flex items-center space-x-2">
                                    <div class="w-20 h-2 bg-gray-200 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all {{ $c>=80?'bg-emerald-500':($c>=50?'bg-yellow-500':'bg-red-400') }}" style="width:{{ $c }}%"></div>
                                    </div>
                                    <span class="text-xs font-medium {{ $c>=80?'text-emerald-600':($c>=50?'text-yellow-600':'text-red-500') }}">{{ $c }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @php $ac = $volunteer->applications->count(); @endphp
                                @if($ac > 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        {{ $ac }} lamaran
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-600">
                                        Belum ada
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $volunteer->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('super-admin.volunteers.show', $volunteer) }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                                    <i class="fas fa-eye mr-1"></i> View
                                </a>
                                <a href="{{ route('super-admin.volunteers.edit', $volunteer) }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('super-admin.volunteers.delete', $volunteer) }}" class="inline-block" onsubmit="return confirm('Hapus volunteer ini? Aksi ini tidak bisa dibatalkan.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">
                                        <i class="fas fa-trash mr-1"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-3xl mb-2"></i>
                                <p class="text-sm">Tidak ada volunteer ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($volunteers->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $volunteers->links() }}</div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdowns = document.querySelectorAll('.vol-custom-dropdown');
    const form = document.getElementById('volunteer-filter-form');

    const closeAll = (except = null) => {
        dropdowns.forEach(dd => {
            if (dd === except) return;
            dd.querySelector('.vol-dropdown-menu')?.classList.add('hidden');
            dd.querySelector('.vol-dropdown-btn')?.setAttribute('aria-expanded', 'false');
            dd.querySelector('.vol-dropdown-chevron')?.classList.remove('rotate-180');
        });
    };

    dropdowns.forEach(dd => {
        const btn = dd.querySelector('.vol-dropdown-btn');
        const menu = dd.querySelector('.vol-dropdown-menu');
        const chevron = dd.querySelector('.vol-dropdown-chevron');
        const input = dd.querySelector('.vol-dropdown-input');
        const labelEl = dd.querySelector('.vol-dropdown-label');
        const options = dd.querySelectorAll('.vol-dropdown-option');

        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const isHidden = menu.classList.contains('hidden');
            closeAll(dd);
            menu.classList.toggle('hidden', !isHidden);
            btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            if (chevron) chevron.classList.toggle('rotate-180', isHidden);
        });

        options.forEach(opt => {
            opt.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (input) input.value = opt.dataset.value ?? '';
                if (labelEl) labelEl.textContent = opt.dataset.label ?? opt.textContent.trim();

                options.forEach(o => {
                    const active = o === opt;
                    o.classList.toggle('bg-blue-50', active);
                    o.classList.toggle('text-blue-600', active);
                    o.classList.toggle('font-semibold', active);
                    o.classList.toggle('text-gray-700', !active);
                    o.classList.toggle('hover:bg-gray-50', !active);
                    o.classList.toggle('font-medium', !active);
                    o.querySelector('.vol-dropdown-check')?.classList.toggle('hidden', !active);
                });

                closeAll();
                if (form) form.submit();
            });
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.vol-custom-dropdown')) {
            closeAll();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeAll();
    });
});
</script>
@endpush
