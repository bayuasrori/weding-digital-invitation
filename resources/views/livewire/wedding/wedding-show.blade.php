@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $primaryColor = $wedding->primary_color ?? '#C08F4F';
    $secondaryColor = $wedding->secondary_color ?? '#F7E7CE';
    $heroImage = $wedding->hero_image_path ? Storage::url($wedding->hero_image_path) : null;
    $audioTrack = $wedding->audio_track_path ? Storage::url($wedding->audio_track_path) : null;
    $partnerHeading = $wedding->partners
        ->map(fn ($partner) => $partner->nickname ?: $partner->full_name)
        ->implode(' & ');
    $primaryEventTimezoneName = $primaryEvent?->timezone ?? $wedding->timezone;
    $primaryEventTime = $primaryEvent?->start_at?->copy()->setTimezone($primaryEventTimezoneName)->translatedFormat('H:i');
    $primaryEventTimezoneLabel = $primaryEventTimezoneName ? Str::upper(Str::afterLast($primaryEventTimezoneName, '/')) : null;
    $primaryEventVenue = $primaryEvent?->venue?->name;
@endphp

<div class="min-h-screen bg-slate-50">
    <section class="relative overflow-hidden">
        <div
            class="absolute inset-0 scale-110 bg-gradient-to-br"
            style="background: radial-gradient(circle at 20% -10%, {{ $secondaryColor }} 0%, transparent 55%), radial-gradient(circle at 80% 0%, rgba(148, 163, 184, 0.55) 0%, transparent 60%), linear-gradient(180deg, rgba(255,255,255,0.65) 0%, rgba(255,255,255,0.15) 100%);"
        ></div>

        @if($heroImage)
            <div class="absolute inset-0">
                <img src="{{ $heroImage }}" alt="Foto undangan {{ $partnerHeading }}" class="h-full w-full object-cover opacity-30" />
                <div class="absolute inset-0 bg-gradient-to-b from-white/70 via-white/50 to-white"></div>
            </div>
        @endif

        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="parallax-float mix-blend-overlay" data-speed="slow" style="--size: 18rem; top: 10%; left: 10%;">
                <div class="h-[var(--size)] w-[var(--size)] rounded-full bg-white/20 blur-3xl"></div>
            </div>
            <div class="parallax-float mix-blend-overlay" data-speed="fast" style="--size: 10rem; bottom: 12%; right: 12%;">
                <div class="h-[var(--size)] w-[var(--size)] rounded-full bg-emerald-200/60 blur-3xl"></div>
            </div>
        </div>

        <div class="relative z-10 mx-auto flex min-h-[85vh] max-w-6xl flex-col items-center justify-center px-6 py-24 text-center">
            @if($wedding->tagline)
                <span class="reveal inline-flex items-center justify-center rounded-full border border-white/40 bg-white/70 px-5 py-1 text-[0.7rem] font-semibold uppercase tracking-[0.35em] text-slate-700 shadow-md" style="--delay: .05s">
                    {{ $wedding->tagline }}
                </span>
            @endif

            <h1 class="reveal mt-8 text-4xl font-semibold tracking-tight text-slate-900 sm:text-6xl" style="--delay: .1s">
                {{ $partnerHeading }}
            </h1>

            @if($wedding->wedding_date)
                <p class="reveal mt-4 text-lg text-slate-700 sm:text-xl" style="--delay: .15s">
                    {{ $wedding->wedding_date->translatedFormat('l, d F Y') }}
                    <span class="mx-3">•</span>
                    {{ Str::upper(Str::afterLast($wedding->timezone, '/')) }}
                </p>
            @endif

            @if($wedding->welcome_message)
                <p class="reveal mx-auto mt-6 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg" style="--delay: .2s">
                    {{ $wedding->welcome_message }}
                </p>
            @endif

            @if($primaryEventTime || $primaryEventVenue)
                <div class="reveal mt-12 flex flex-wrap items-center justify-center gap-6" style="--delay: .25s">
                    <div class="glass-panel gradient-border rounded-3xl px-8 py-4 text-sm font-semibold text-slate-700 shadow-xl">
                        <span class="text-xs uppercase tracking-[0.4em] text-slate-500">Acara Utama</span>
                        <div class="mt-2 text-lg text-slate-900">
                            {{ $primaryEvent->title ?? 'Prosesi Pernikahan' }}
                        </div>
                        <div class="mt-4 flex flex-wrap items-center justify-center gap-3 text-sm text-slate-600">
                            @if($primaryEventTime)
                                <span class="inline-flex items-center gap-2 rounded-full bg-slate-900/10 px-3 py-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $primaryEventTime }}
                                    @if($primaryEventTimezoneLabel)
                                        {{ $primaryEventTimezoneLabel }}
                                    @endif
                                </span>
                            @endif
                            @if($primaryEventVenue)
                                <span class="inline-flex items-center gap-2 rounded-full bg-slate-900/10 px-3 py-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21c4.97-4.438 6-7.5 6-9a6 6 0 10-12 0c0 1.5 1.03 4.562 6 9z" />
                                        <circle cx="12" cy="12" r="2" stroke-width="1.5" />
                                    </svg>
                                    {{ $primaryEventVenue }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="reveal mt-16 flex flex-col items-center gap-4 text-sm uppercase tracking-[0.4em] text-slate-500" style="--delay: .3s">
                <span>Gulir untuk mengenal cerita kami</span>
                <span class="inline-flex h-12 w-8 items-center justify-center rounded-full border border-slate-900/20 bg-white/70 shadow-inner">
                    <span class="h-2 w-1 animate-bounce rounded-full bg-slate-900/60"></span>
                </span>
            </div>
        </div>
    </section>

    @if($audioTrack)
        <div class="sticky top-0 z-30 border-b border-white/60 bg-white/75 px-6 py-3 shadow-sm backdrop-blur-md">
            <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
                <div class="flex items-center gap-2 text-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V5l12-2v16l-12 2zm0 0H5m4 0a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Putar musik latar
                </div>
                <audio controls class="w-full max-w-xs">
                    <source src="{{ $audioTrack }}" type="audio/mpeg">
                    Browser anda tidak mendukung elemen audio.
                </audio>
            </div>
        </div>
    @endif

    <section class="relative mx-auto max-w-6xl px-6 py-20">
        <div class="absolute inset-0 -z-10 mx-6 rounded-[3rem] bg-gradient-to-br from-white via-emerald-50/60 to-white blur-2xl"></div>
        <div class="glass-panel gradient-border rounded-[3rem] px-6 py-16 shadow-2xl sm:px-10 lg:px-16">
            <div class="reveal text-center" style="--delay: .1s">
                <h2 class="text-sm font-semibold uppercase tracking-[0.45em] text-emerald-700">Pengantin</h2>
                <p class="mt-4 text-3xl font-semibold text-slate-900 sm:text-4xl">Mereka yang akan mengikat janji</p>
                <p class="mx-auto mt-4 max-w-2xl text-sm text-slate-600 sm:text-base">
                    Dua hati yang dipertemukan oleh takdir, siap membangun kisah baru yang penuh makna.
                </p>
            </div>

            <div class="mt-14 grid gap-10 md:grid-cols-{{ $wedding->partners->count() > 1 ? 2 : 1 }}">
                @foreach($wedding->partners as $index => $partner)
                    @php
                        $photo = $partner->photo_path ? Storage::url($partner->photo_path) : null;
                        $initial = Str::upper(Str::substr($partner->nickname ?? $partner->full_name, 0, 1));
                    @endphp
                    <article class="reveal gradient-border rounded-[2.5rem] bg-white/90 p-10 shadow-xl" style="--delay: {{ 0.2 + ($index * 0.1) }}s">
                        <div class="flex flex-col items-center text-center">
                            <div class="relative">
                                <div class="absolute inset-0 translate-y-3 transform rounded-full bg-emerald-200/40 blur-2xl"></div>
                                @if($photo)
                                    <img src="{{ $photo }}" alt="Foto {{ $partner->full_name }}" class="relative h-40 w-40 rounded-full border-[6px] border-white object-cover shadow-2xl" />
                                @else
                                    <div class="relative flex h-40 w-40 items-center justify-center rounded-full border-[6px] border-white bg-gradient-to-br from-emerald-100 via-white to-emerald-50 text-5xl font-semibold text-emerald-700 shadow-2xl">
                                        {{ $initial }}
                                    </div>
                                @endif
                            </div>

                            <p class="mt-6 text-xs font-semibold uppercase tracking-[0.45em] text-slate-500">
                                {{ Str::headline(str_replace('_', ' ', $partner->role)) }}
                            </p>
                            <h3 class="mt-3 text-3xl font-semibold text-slate-900">{{ $partner->full_name }}</h3>
                            @if($partner->profession)
                                <p class="text-sm text-slate-600">{{ $partner->profession }}</p>
                            @endif

                            @if($partner->bio)
                                <p class="mt-5 max-w-md text-sm leading-relaxed text-slate-600">{{ $partner->bio }}</p>
                            @endif

                            @if($partner->parents->isNotEmpty())
                                <div class="mt-8 w-full rounded-2xl bg-slate-50 p-6 text-left shadow-inner">
                                    <p class="text-xs font-semibold uppercase tracking-[0.4em] text-slate-500">
                                        {{ $partner->honorific ?: 'Putra/Putri dari' }}
                                    </p>
                                    <ul class="mt-3 space-y-2 text-sm text-slate-600">
                                        @foreach($partner->parents as $parent)
                                            <li class="flex items-center gap-2">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                <span class="font-medium text-slate-800">{{ $parent->full_name }}</span>
                                                @if($parent->is_deceased)
                                                    <span class="text-[0.65rem] uppercase tracking-[0.3em] text-slate-400">(Alm./Almh.)</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mt-7 flex flex-wrap items-center justify-center gap-4 text-xs uppercase tracking-[0.4em] text-slate-500">
                                @if($partner->instagram_username)
                                    <a href="https://instagram.com/{{ ltrim($partner->instagram_username, '@') }}" class="inline-flex items-center gap-2 rounded-full bg-emerald-500/10 px-4 py-2 font-semibold text-emerald-600 transition hover:bg-emerald-500/20" target="_blank" rel="noopener noreferrer">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" stroke-width="1.5" />
                                            <path stroke-width="1.5" d="M16 11.37a4 4 0 11-2.832-2.832A4 4 0 0116 11.37z" />
                                            <path d="M17.5 6.5h.01" stroke-width="2" stroke-linecap="round" />
                                        </svg>
                                        {{ '@' . ltrim($partner->instagram_username, '@') }}
                                    </a>
                                @endif
                                @if($partner->facebook_url)
                                    <a href="{{ $partner->facebook_url }}" class="inline-flex items-center gap-2 rounded-full bg-indigo-500/10 px-4 py-2 font-semibold text-indigo-600 transition hover:bg-indigo-500/20" target="_blank" rel="noopener noreferrer">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.293L16 11h-3v-.9c0-.607.493-1.1 1.1-1.1z" />
                                        </svg>
                                        Facebook
                                    </a>
                                @endif
                                @if($partner->twitter_username)
                                    <a href="https://x.com/{{ ltrim($partner->twitter_username, '@') }}" class="inline-flex items-center gap-2 rounded-full bg-slate-900/10 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-900/20" target="_blank" rel="noopener noreferrer">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M18.244 4.489h2.532l-5.54 6.332 6.51 8.69H17.03l-4.06-5.315-4.65 5.315H5.784l5.93-6.776-6.32-8.246h4.39l3.67 4.946 4.79-5.946Zm-.89 15.468h1.402L6.773 5.61H5.27L17.354 19.957Z" />
                                        </svg>
                                        {{ '@' . ltrim($partner->twitter_username, '@') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if($wedding->stories->isNotEmpty())
        <section class="relative overflow-hidden bg-gradient-to-b from-white via-emerald-50/40 to-white py-20">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -left-16 top-16 h-56 w-56 rounded-full bg-emerald-200/35 blur-3xl"></div>
                <div class="absolute right-[-6rem] bottom-[-4rem] h-72 w-72 rounded-full bg-white/60 blur-3xl"></div>
            </div>

            <div class="relative mx-auto max-w-4xl px-6">
                <div class="reveal text-center" style="--delay: .05s">
                    <h2 class="text-sm font-semibold uppercase tracking-[0.45em] text-emerald-600">Perjalanan Cinta</h2>
                    <p class="mt-4 text-3xl font-semibold text-slate-900 sm:text-4xl">Kisah kami menuju pelaminan</p>
                    <p class="mx-auto mt-4 max-w-2xl text-sm text-slate-600 sm:text-base">
                        Setiap momen spesial dari perkenalan hingga hari bahagia kami, terekam dalam jejak waktu berikut.
                    </p>
                </div>

                <div class="relative mt-14">
                    <div class="absolute left-5 top-0 h-full w-px bg-emerald-200"></div>
                    <div class="space-y-10">
                        @foreach($wedding->stories as $index => $story)
                            @php
                                $storyMoment = $story->happened_at?->copy()->setTimezone($wedding->timezone);
                            @endphp
                            <article class="reveal relative rounded-3xl bg-white/80 p-6 pl-12 shadow-lg ring-1 ring-emerald-100/60 backdrop-blur transition hover:-translate-y-1 hover:shadow-2xl" style="--delay: {{ 0.1 + ($index * 0.08) }}s">
                                <div class="absolute left-5 top-7 h-4 w-4 -translate-x-1/2 rounded-full border-[6px] border-white bg-emerald-500 shadow-md"></div>
                                @if($storyMoment)
                                    <time class="text-xs font-semibold uppercase tracking-[0.35em] text-emerald-500">
                                        {{ $storyMoment->translatedFormat('l, d F Y H:i') }}
                                    </time>
                                @endif
                                <h3 class="mt-3 text-2xl font-semibold text-slate-900">{{ $story->title }}</h3>
                                @if($story->description)
                                    <div class="prose prose-slate mt-4 max-w-none text-sm leading-relaxed prose-p:mb-4 prose-p:last:mb-0">
                                        {!! $story->description !!}
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="relative overflow-hidden bg-white py-20">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -left-24 top-24 h-72 w-72 rounded-full bg-emerald-100/60 blur-3xl"></div>
            <div class="absolute right-[-8rem] bottom-[-4rem] h-96 w-96 rounded-full bg-slate-100 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-6xl px-6">
            <div class="reveal text-center" style="--delay: .05s">
                <h2 class="text-sm font-semibold uppercase tracking-[0.45em] text-slate-500">Rangkaian Acara</h2>
                <p class="mt-4 text-3xl font-semibold text-slate-900 sm:text-4xl">Rayakan setiap momennya</p>
                <p class="mx-auto mt-4 max-w-2xl text-sm text-slate-600 sm:text-base">
                    Kami telah menyiapkan informasi lengkap mengenai waktu, lokasi, dan catatan penting untuk membantu perjalanan Anda.
                </p>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($wedding->events as $index => $event)
                    @php
                        $eventTimezoneName = $event->timezone ?? $wedding->timezone;
                        $eventTimezoneLabel = $eventTimezoneName ? Str::upper(Str::afterLast($eventTimezoneName, '/')) : null;
                    @endphp
                    <article class="reveal gradient-border rounded-3xl bg-slate-50/70 p-8 shadow-lg transition hover:-translate-y-1.5 hover:shadow-2xl" style="--delay: {{ 0.15 + ($index * 0.08) }}s">
                        @if($event->is_primary)
                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.35em] text-white">
                                Acara Utama
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.35em] text-slate-500">
                                {{ Str::headline(str_replace('_', ' ', $event->event_type)) }}
                            </span>
                        @endif

                        <h3 class="mt-4 text-2xl font-semibold text-slate-900">{{ $event->title }}</h3>

                        <dl class="mt-6 space-y-4 text-sm text-slate-600">
                            @if($event->start_at)
                                <div class="flex items-start gap-3">
                                    <dt class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-700 shadow">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8h18M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2v-7m4-7V3m10 2V3m-9 9h4l2 2" />
                                        </svg>
                                    </dt>
                                    <dd>
                                        <p class="font-medium text-slate-800">
                                            {{ $event->start_at->copy()->setTimezone($eventTimezoneName)->translatedFormat('l, d F Y') }}
                                        </p>
                                        <p>{{ $event->start_at->copy()->setTimezone($eventTimezoneName)->translatedFormat('H:i') }}
                                            @if($eventTimezoneLabel)
                                                {{ $eventTimezoneLabel }}
                                            @endif
                                        </p>
                                    </dd>
                                </div>
                            @endif
                            @if($event->venue)
                                <div class="flex items-start gap-3">
                                    <dt class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-700 shadow">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21c4.97-4.438 6-7.5 6-9a6 6 0 10-12 0c0 1.5 1.03 4.562 6 9z" />
                                            <circle cx="12" cy="12" r="2" stroke-width="1.5" />
                                        </svg>
                                    </dt>
                                    <dd>
                                        <p class="font-medium text-slate-800">{{ $event->venue->name }}</p>
                                        <p>{{ $event->venue->address_line1 }}</p>
                                        @if($event->venue->city || $event->venue->province)
                                            <p>{{ collect([$event->venue->city, $event->venue->province])->filter()->implode(', ') }}</p>
                                        @endif
                                        @if($event->venue->google_maps_url)
                                            <a href="{{ $event->venue->google_maps_url }}" class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-emerald-600 hover:text-emerald-700" target="_blank" rel="noopener noreferrer">
                                                Buka di Google Maps →
                                            </a>
                                        @endif
                                    </dd>
                                </div>
                            @endif
                            @if($event->dress_code)
                                <div class="flex items-start gap-3">
                                    <dt class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-700 shadow">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 6l-2-2m8 2l2-2m-9 2h7l3 14H6L9 6z" />
                                        </svg>
                                    </dt>
                                    <dd>
                                        <p class="font-medium text-slate-800">Dress Code</p>
                                        <p>{{ $event->dress_code }}</p>
                                    </dd>
                                </div>
                            @endif
                            @if($event->live_stream_url)
                                <div class="flex items-start gap-3">
                                    <dt class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-700 shadow">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m0-4v4m0-4L9 6m6 4l-6 4m0-4L3.447 7.106A1 1 0 002 8v8a1 1 0 001.447.894L9 14m0-4v4" />
                                        </svg>
                                    </dt>
                                    <dd>
                                        <p class="font-medium text-slate-800">Live Stream</p>
                                        <a href="{{ $event->live_stream_url }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-600 hover:text-emerald-700" target="_blank" rel="noopener noreferrer">
                                            Tonton Siaran →
                                        </a>
                                    </dd>
                                </div>
                            @endif
                            @if($event->notes)
                                <div class="flex items-start gap-3">
                                    <dt class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-700 shadow">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 9h2.25M15 12h2.25M15 15h2.25M3 5.25C3 4.007 4.007 3 5.25 3h8.25L21 10.5V18.75A2.25 2.25 0 0118.75 21h-11.5A2.25 2.25 0 015 18.75V5.25Z" />
                                        </svg>
                                    </dt>
                                    <dd>
                                        <p class="font-medium text-slate-800">Catatan</p>
                                        <p>{{ $event->notes }}</p>
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if($wedding->events->contains(fn ($event) => optional($event->venue)->latitude && optional($event->venue)->longitude))
        <section class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-white py-20">
            <div class="mx-auto grid max-w-6xl gap-12 px-6 lg:grid-cols-[1.15fr_1fr] lg:items-center">
                <div class="reveal" style="--delay: .1s">
                    <h2 class="text-sm font-semibold uppercase tracking-[0.45em] text-emerald-600">Petunjuk Lokasi</h2>
                    <p class="mt-4 text-3xl font-semibold text-slate-900 sm:text-4xl">Panduan menuju kebahagiaan kami</p>
                    <p class="mt-4 text-sm text-slate-600 sm:text-base">
                        Silakan gunakan tautan berikut untuk langsung menuju lokasi. Kami juga menyiapkan peta interaktif agar Anda tidak tersesat.
                    </p>

                    <ul class="mt-8 space-y-4">
                        @foreach($wedding->events as $event)
                            @if($event->venue && $event->venue->latitude && $event->venue->longitude)
                                <li class="reveal gradient-border rounded-2xl bg-white/80 p-6 shadow" style="--delay: {{ 0.2 + ($loop->index * 0.05) }}s">
                                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-500">{{ $event->title }}</p>
                                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ $event->venue->name }}</p>
                                    <p class="text-sm text-slate-600">{{ $event->venue->address_line1 }}</p>
                                    @if($event->venue->google_maps_url)
                                        <a href="{{ $event->venue->google_maps_url }}" class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-emerald-600 hover:text-emerald-700" target="_blank" rel="noopener noreferrer">
                                            Buka di Google Maps →
                                        </a>
                                    @endif
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>

                <div class="reveal gradient-border rounded-[2.5rem] shadow-2xl" style="--delay: .2s">
                    @php
                        $mapEvent = $wedding->events->first(fn ($event) => optional($event->venue)->latitude && optional($event->venue)->longitude);
                        $latitude = optional(optional($mapEvent)->venue)->latitude;
                        $longitude = optional(optional($mapEvent)->venue)->longitude;
                    @endphp
                    @if($mapEvent && $latitude && $longitude)
                        <iframe src="https://www.google.com/maps?q={{ $latitude }},{{ $longitude }}&hl=id&z=15&output=embed" class="h-[26rem] w-full rounded-[2.5rem]" allowfullscreen loading="lazy"></iframe>
                    @else
                        <div class="flex h-[26rem] items-center justify-center rounded-[2.5rem] bg-slate-100 text-slate-500">
                            Lokasi peta belum tersedia.
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <footer class="relative overflow-hidden bg-slate-900 py-16 text-slate-200">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute left-1/2 top-[-7rem] h-64 w-64 -translate-x-1/2 rounded-full bg-emerald-400/40 blur-[120px]"></div>
        </div>
        <div class="relative mx-auto flex max-w-4xl flex-col items-center gap-4 px-6 text-center">
            <span class="reveal text-sm uppercase tracking-[0.4em] text-slate-400" style="--delay: .05s">Terima kasih</span>
            <h2 class="reveal text-4xl font-semibold text-white" style="--delay: .1s">{{ $partnerHeading }}</h2>
            @if($wedding->tagline)
                <p class="reveal max-w-xl text-sm text-slate-300" style="--delay: .15s">{{ $wedding->tagline }}</p>
            @endif
            <p class="reveal mt-6 text-xs text-slate-500" style="--delay: .2s">&copy; {{ now()->year }} {{ $wedding->title }}. Dibuat dengan cinta dan rasa syukur.</p>
        </div>
    </footer>
</div>
