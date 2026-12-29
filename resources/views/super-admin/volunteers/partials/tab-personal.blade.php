{{-- Tab 2: Personal Info --}}
@php
    $profile = $user->profile;
    $isWna = ($profile?->nationality_type ?? '') === 'wna';

    $normalizeSocialUrl = function (?string $raw, string $baseUrl = ''): ?string {
        $val = trim((string) $raw);
        if ($val === '') return null;
        if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://')) {
            return $val;
        }
        if ($baseUrl !== '') {
            return rtrim($baseUrl, '/') . '/' . ltrim($val, '@/');
        }
        return 'https://' . ltrim($val, '/');
    };

    $addressParts = $isWna
        ? array_filter([
            ['label' => 'City', 'value' => $profile?->city_regency],
            ['label' => 'State / Region', 'value' => $profile?->state_region],
            ['label' => 'Country', 'value' => $profile?->country],
            ['label' => 'Postal Code', 'value' => $profile?->postal_code, 'mono' => true],
        ], fn($p) => !empty($p['value']))
        : array_filter([
            ['label' => 'RT / RW', 'value' => ($profile?->rt || $profile?->rw) ? ($profile->rt ?: '-') . ' / ' . ($profile->rw ?: '-') : null],
            ['label' => 'Kelurahan', 'value' => $profile?->village],
            ['label' => 'Kecamatan', 'value' => $profile?->district],
            ['label' => 'Kota / Kab.', 'value' => $profile?->city_regency],
            ['label' => 'Provinsi', 'value' => $profile?->province],
            ['label' => 'Kode Pos', 'value' => $profile?->postal_code, 'mono' => true],
        ], fn($p) => !empty($p['value']));

    $socials = [
        ['icon' => 'fab fa-linkedin-in', 'name' => 'LinkedIn', 'value' => $profile?->linkedin, 'iconBg' => 'bg-blue-50 text-blue-600', 'url' => $normalizeSocialUrl($profile?->linkedin)],
        ['icon' => 'fab fa-instagram', 'name' => 'Instagram', 'value' => $profile?->instagram, 'iconBg' => 'bg-pink-50 text-pink-600', 'url' => $normalizeSocialUrl($profile?->instagram, 'https://instagram.com')],
        ['icon' => 'fab fa-twitter', 'name' => 'Twitter / X', 'value' => $profile?->twitter, 'iconBg' => 'bg-sky-50 text-sky-500', 'url' => $normalizeSocialUrl($profile?->twitter, 'https://twitter.com')],
        ['icon' => 'fab fa-tiktok', 'name' => 'TikTok', 'value' => $profile?->tiktok, 'iconBg' => 'bg-gray-100 text-gray-800', 'url' => $normalizeSocialUrl($profile?->tiktok, 'https://tiktok.com/@')],
        ['icon' => 'fas fa-globe', 'name' => 'Website', 'value' => $profile?->website, 'iconBg' => 'bg-emerald-50 text-emerald-600', 'url' => $normalizeSocialUrl($profile?->website)],
    ];
    $activeSocials = array_filter($socials, fn($s) => !empty(trim((string) $s['value'])));
@endphp

<div class="space-y-5">
    {{-- Row 1: Account Data + Personal Details --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Account Data --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i class="fas fa-user-circle text-sm"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 leading-tight">Account Data</h3>
                    <p class="text-[11px] text-gray-400">Informasi akun &amp; aktivitas login</p>
                </div>
            </div>

            <dl class="divide-y divide-gray-100">
                <div class="flex items-center justify-between gap-4 py-2.5">
                    <dt class="text-xs font-medium text-gray-500 shrink-0">User ID</dt>
                    <dd class="text-xs font-bold text-gray-900 font-mono bg-gray-100 px-2 py-0.5 rounded-lg">#{{ $user->id }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-2.5">
                    <dt class="text-xs font-medium text-gray-500 shrink-0">Full Name</dt>
                    <dd class="text-sm font-semibold text-gray-900 text-right">{{ $user->name }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-2.5">
                    <dt class="text-xs font-medium text-gray-500 shrink-0">Username</dt>
                    <dd class="text-sm font-medium text-gray-800 text-right">{{ $user->username }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-2.5">
                    <dt class="text-xs font-medium text-gray-500 shrink-0">Email</dt>
                    <dd class="text-sm font-medium text-gray-800 text-right break-all">{{ $user->email }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-2.5">
                    <dt class="text-xs font-medium text-gray-500 shrink-0">Role</dt>
                    <dd><span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ ucfirst($user->role) }}</span></dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-2.5">
                    <dt class="text-xs font-medium text-gray-500 shrink-0">Registered</dt>
                    <dd class="text-xs font-medium text-gray-600 text-right">{{ $user->created_at->format('M d, Y · H:i') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 pt-2.5">
                    <dt class="text-xs font-medium text-gray-500 shrink-0">Last Updated</dt>
                    <dd class="text-xs font-medium text-gray-600 text-right">{{ $user->updated_at->format('M d, Y · H:i') }}</dd>
                </div>
            </dl>
        </div>

        {{-- Personal Details --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm flex flex-col">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i class="fas fa-id-card text-sm"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 leading-tight">Personal Details</h3>
                    <p class="text-[11px] text-gray-400">Identitas &amp; kontak volunteer</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-medium text-gray-400 mb-1">Kewarganegaraan</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $isWna ? 'WNA · Foreign Citizen' : 'WNI · Indonesian Citizen' }}</p>
                </div>

                @if(!$isWna)
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <p class="text-[11px] font-medium text-gray-400 mb-1">NIK</p>
                        <p class="text-sm font-semibold font-mono text-gray-900 break-all">{{ $profile?->nik ?? '—' }}</p>
                    </div>
                @endif

                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-medium text-gray-400 mb-1">Phone</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $profile?->phone ?? '—' }}</p>
                </div>

                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-medium text-gray-400 mb-1">Date of Birth</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $profile?->date_of_birth?->format('M d, Y') ?? '—' }}</p>
                </div>

                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100" style="grid-column: 1 / -1;">
                    <p class="text-[11px] font-medium text-gray-400 mb-1">Headline</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $profile?->professional_headline ?? '—' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 2: Address + Social Media --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Address --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm flex flex-col">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-8 h-8 rounded-xl bg-red-50 text-red-500 flex items-center justify-center shrink-0">
                    <i class="fas fa-map-marker-alt text-sm"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 leading-tight">Address</h3>
                    <p class="text-[11px] text-gray-400">Domisili lengkap volunteer</p>
                </div>
            </div>

            @if($profile?->address || count($addressParts) > 0)
                @if($profile?->address)
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100 mb-3">
                        <p class="text-[11px] font-medium text-gray-400 mb-1">Alamat Jalan</p>
                        <p class="text-sm font-medium text-gray-800 leading-relaxed">{{ $profile->address }}</p>
                    </div>
                @endif

                @if(count($addressParts) > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        @foreach($addressParts as $part)
                            <div class="p-2.5 bg-gray-50 rounded-xl border border-gray-100">
                                <p class="text-[10px] font-medium text-gray-400 uppercase tracking-wide">{{ $part['label'] }}</p>
                                <p class="text-xs font-semibold text-gray-800 mt-0.5 truncate {{ !empty($part['mono']) ? 'font-mono' : '' }}" title="{{ $part['value'] }}">{{ $part['value'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="flex-1 flex items-center justify-center py-6 text-gray-400">
                    <p class="text-sm italic">No address provided</p>
                </div>
            @endif
        </div>

        {{-- Social Media --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                        <i class="fas fa-share-alt text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 leading-tight">Social Media</h3>
                        <p class="text-[11px] text-gray-400">Tautan profil &amp; portofolio</p>
                    </div>
                </div>
                @if(count($activeSocials) > 0)
                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-[11px] font-semibold">{{ count($activeSocials) }}</span>
                @endif
            </div>

            @if(count($activeSocials) > 0)
                @php $socialCount = count($activeSocials); @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($activeSocials as $s)
                        <a href="{{ $s['url'] }}" target="_blank" rel="noopener noreferrer"
                           class="flex items-center gap-2.5 p-2.5 bg-gray-50 hover:bg-white rounded-xl border border-gray-100 hover:border-gray-300 hover:shadow-sm transition-all group min-w-0"
                           @if($loop->last && $socialCount % 2 === 1) style="grid-column: 1 / -1;" @endif>
                            <div class="w-8 h-8 rounded-lg {{ $s['iconBg'] }} flex items-center justify-center shrink-0">
                                <i class="{{ $s['icon'] }} text-sm"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-gray-800 leading-tight">{{ $s['name'] }}</p>
                                <p class="text-[11px] text-gray-400 truncate mt-0.5">{{ $s['value'] }}</p>
                            </div>
                            <i class="fas fa-external-link-alt text-[10px] text-gray-400 group-hover:text-gray-700 shrink-0"></i>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="flex-1 flex items-center justify-center py-6 text-gray-400">
                    <p class="text-sm italic">No social media added</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Row 3: Password Reset --}}
    <div class="bg-amber-50 rounded-2xl border border-amber-200 p-5">
        <div class="flex items-center gap-2.5 mb-3">
            <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <i class="fas fa-lock text-sm"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-gray-900 leading-tight">Reset Password</h3>
                <p class="text-[11px] text-amber-700">Ganti password akun volunteer ini secara manual</p>
            </div>
        </div>
        <form method="POST" action="{{ route('super-admin.volunteers.reset-password', $user) }}" class="flex flex-col sm:flex-row gap-3 sm:items-end">
            @csrf
            <div class="flex-1 w-full">
                <label class="block text-xs font-medium text-gray-700 mb-1">New Password</label>
                <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter"
                       class="w-full px-3.5 py-2.5 bg-white border border-amber-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex-1 w-full">
                <label class="block text-xs font-medium text-gray-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required minlength="8" placeholder="Ulangi password baru"
                       class="w-full px-3.5 py-2.5 bg-white border border-amber-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
            </div>
            <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-semibold text-sm transition-colors whitespace-nowrap cursor-pointer">
                <i class="fas fa-key mr-1"></i> Reset
            </button>
        </form>
    </div>
</div>
