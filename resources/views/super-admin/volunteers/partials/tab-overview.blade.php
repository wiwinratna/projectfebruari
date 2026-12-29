{{-- Tab 1: Overview --}}
@php $completion = $user->profile_completion; @endphp
<div class="space-y-5">
    {{-- Row 1: Photo Card + Summary (sejajar tinggi) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Left: Photo Card --}}
        <div class="text-center p-6 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col items-center justify-center">
            <div class="relative group w-24 h-24 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-3 overflow-hidden shadow-inner">
                @if($user->profile?->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile->profile_photo) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    <a href="{{ route('super-admin.volunteers.download-photo', $user) }}" class="absolute inset-0 bg-black/40 text-white opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity" title="Download Foto: {{ $user->name }}">
                        <i class="fas fa-download text-xl"></i>
                    </a>
                @else
                    <span class="text-emerald-700 text-3xl font-bold">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                @endif
            </div>
            <div class="flex items-center justify-center gap-2">
                <h3 class="font-bold text-gray-900 text-lg">{{ $user->name }}</h3>
                @if($user->profile?->profile_photo)
                    <a href="{{ route('super-admin.volunteers.download-photo', $user) }}" class="w-7 h-7 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-600 flex items-center justify-center transition-colors border border-emerald-200 shadow-sm" title="Download Foto: {{ $user->name }}">
                        <i class="fas fa-download text-xs"></i>
                    </a>
                @endif
            </div>
            <p class="text-sm text-gray-500">{{ $user->profile?->professional_headline ?? '—' }}</p>
            <div class="mt-3 flex items-center justify-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $completion >= 80 ? 'bg-emerald-100 text-emerald-700' : ($completion >= 50 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                    {{ $completion }}% Complete
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                    {{ $user->applications->count() }} Applications
                </span>
            </div>
        </div>

        {{-- Right: Summary (maksimal setinggi card foto, scroll jika panjang) --}}
        <div class="lg:col-span-2 p-5 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 shrink-0"><i class="fas fa-align-left mr-1"></i> Summary</p>
            <div class="flex-1 overflow-y-auto pr-1" style="max-height: 175px;">
                @if($user->profile?->summary)
                    <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $user->profile->summary }}</p>
                @else
                    <p class="text-sm text-gray-400 italic">No summary provided</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Row 2: Contact & Identitas + Stats & Account Info (sejajar rapi) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Left: Contact Quick View --}}
        <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col justify-center space-y-2.5">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Contact &amp; Identitas</p>
            @if($user->profile?->nik)
                <div class="flex items-center text-sm text-gray-700 font-mono font-medium"><i class="fas fa-id-card w-5 text-emerald-600 mr-2 shrink-0"></i><span class="truncate">NIK: {{ $user->profile->nik }}</span></div>
            @endif
            <div class="flex items-center text-sm text-gray-700"><i class="fas fa-envelope w-5 text-gray-400 mr-2 shrink-0"></i><span class="truncate">{{ $user->email }}</span></div>
            <div class="flex items-center text-sm text-gray-700"><i class="fas fa-phone w-5 text-gray-400 mr-2 shrink-0"></i><span>{{ $user->profile?->phone ?? '—' }}</span></div>
            <div class="flex items-center text-sm text-gray-700"><i class="fas fa-map-marker-alt w-5 text-gray-400 mr-2 shrink-0"></i><span class="truncate" title="{{ $user->profile?->address }}">{{ $user->profile?->address ? Str::limit($user->profile->address, 40) : '—' }}</span></div>
        </div>

        {{-- Right: Stats Grid + Account Info --}}
        <div class="lg:col-span-2 flex flex-col justify-between gap-3">
            {{-- Stats Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 flex-1">
                <div class="p-4 bg-emerald-50 rounded-xl flex flex-col items-center justify-center text-center">
                    <p class="text-2xl font-bold text-emerald-700">{{ $completion }}%</p>
                    <p class="text-xs text-emerald-600 mt-0.5">Profile</p>
                </div>
                <div class="p-4 bg-purple-50 rounded-xl flex flex-col items-center justify-center text-center">
                    <p class="text-2xl font-bold text-purple-700">{{ $user->applications->count() }}</p>
                    <p class="text-xs text-purple-600 mt-0.5">Applications</p>
                </div>
                <div class="p-4 bg-green-50 rounded-xl flex flex-col items-center justify-center text-center">
                    <p class="text-2xl font-bold text-green-700">{{ $user->applications->whereIn('status', ['accepted', 'approved'])->count() }}</p>
                    <p class="text-xs text-green-600 mt-0.5">Accepted</p>
                </div>
                <div class="p-4 bg-blue-50 rounded-xl flex flex-col items-center justify-center text-center">
                    <p class="text-2xl font-bold text-blue-700">{{ $user->certificates?->count() ?? 0 }}</p>
                    <p class="text-xs text-blue-600 mt-0.5">Certificates</p>
                </div>
            </div>

            {{-- Account Info --}}
            <div class="grid grid-cols-2 gap-3">
                <div class="px-4 py-3 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs text-gray-500">Registered</p>
                    <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $user->created_at->format('M d, Y') }}</p>
                </div>
                <div class="px-4 py-3 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs text-gray-500">Last Updated</p>
                    <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $user->updated_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
