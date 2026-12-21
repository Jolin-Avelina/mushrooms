@push('styles')
    @vite('resources/css/specimen.css')
@endpush

@extends('layouts.app')
@section('title', 'Mushroom Info')

@section('content')
    <div class="specimen-wrap">
        @if ($mushroom)
            @if (session('pesan'))
                <div class="alert alert-success alert-dismissible catalog-alert" role="alert">
                    {{ session('pesan') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="specimen-panel">
                <div class="specimen-hero">
                    <img
                        src="{{ $mushroom->image_link }}"
                        class="specimen-photo"
                        alt="{{ $mushroom->name }}"
                    >

                    <div>
                        <div class="specimen-title-row">
                            <h1 class="specimen-title">{{ $mushroom->name }}</h1>
                            @if ($mushroom->edibility == 'p')
                                <span class="specimen-tag specimen-tag--toxic">Poisonous</span>
                            @elseif($mushroom->edibility == 'e')
                                <span class="specimen-tag specimen-tag--edible">Edible</span>
                            @elseif($mushroom->edibility == 'i')
                                <span class="specimen-tag">Inedible</span>
                            @endif
                        </div>

                        <p class="specimen-sci">{{ $mushroom->genus_name }} {{ $mushroom->specific_name }}</p>
                        <p class="specimen-copy">{{ $mushroom->edibility_notes }}</p>

                        <div class="specimen-meta-line">
                            <span>Available during:</span>
                            @foreach ($mushroom->season as $season)
                                @if ($season == 's')
                                    <span class="specimen-tag specimen-tag--edible">Spring</span>
                                @elseif ($season == 'u')
                                    <span class="specimen-tag">Summer</span>
                                @elseif ($season == 'a')
                                    <span class="specimen-tag specimen-tag--toxic">Autumn</span>
                                @elseif ($season == 'w')
                                    <span class="specimen-tag">Winter</span>
                                @endif
                            @endforeach
                        </div>

                        <div class="specimen-meta-line">
                            <span>Habitats include:</span>
                            @foreach ($mushroom->habitat as $habitat)
                                <span class="specimen-tag">{{ $habitats[$habitat] }}</span>
                            @endforeach
                        </div>

                        <p class="specimen-copy">
                            Produces
                            @foreach ($mushroom->spore_print as $sp)
                                {{ $available_colors[$sp] }}@if (!$loop->last), @endif
                            @endforeach
                            coloured spores.
                        </p>

                        <div class="specimen-actions">
                            <a class="specimen-btn" href="{{ $mushroom->wikipedia_link }}">More information</a>

                            @auth
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('mushrooms.edit', $mushroom) }}" class="specimen-btn specimen-btn--ghost">Edit</a>
                                    <form method="POST" action="{{ route('mushrooms.destroy', $mushroom) }}" onsubmit="return confirm('Delete this mushroom?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="specimen-btn specimen-btn--danger">Delete</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>

                <div class="specimen-notes-grid">
                    @if ($mushroom->cap)
                        <section class="specimen-card">
                            <h2>Cap Notes</h2>
                            <div class="specimen-field">
                                <span class="specimen-field__value">
                                    @if ($mushroom->cap->cap_size == '[?]')
                                        Cap does not have a determinate diameter.
                                    @elseif(count($mushroom->cap->cap_size) == 1)
                                        Cap diameter is {{ $mushroom->cap->cap_size[0] }}cm.
                                    @else
                                        Cap diameter ranges from {{ $mushroom->cap->cap_size[0] }} to {{ $mushroom->cap->cap_size[1] }} cm.
                                    @endif
                                </span>
                            </div>
                            <div class="specimen-field">
                                <span class="specimen-field__label">Shape may be</span>
                                <div class="specimen-tags">
                                    @foreach ($mushroom->cap->cap_shape as $cap_shape)
                                        <span class="specimen-tag">{{ $capshape[$cap_shape] }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="specimen-field">
                                <span class="specimen-field__label">Surface texture</span>
                                <div class="specimen-tags">
                                    @foreach ($mushroom->cap->cap_suriace as $caps)
                                        <span class="specimen-tag">{{ $capsurface[$caps] }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @endif

                    @if ($mushroom->gill)
                        <section class="specimen-card">
                            <h2>Gill Notes</h2>
                            <div class="specimen-field">
                                <span class="specimen-field__label">Gill colour may be</span>
                                <div class="specimen-tags">
                                    @foreach ($mushroom->gill->gill_color as $gc)
                                        <span class="specimen-tag">{{ $available_colors[$gc] }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="specimen-field">
                                <span class="specimen-field__label">Gill attachment</span>
                                <div class="specimen-tags">
                                    @foreach ($mushroom->gill->gill_attachment as $ga)
                                        <span class="specimen-tag">{{ $gillA[$ga] }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="specimen-field">
                                <span class="specimen-field__label">Gill spacing is</span>
                                <div class="specimen-tags">
                                    @foreach ($mushroom->gill->gill_spacing as $gs)
                                        <span class="specimen-tag">{{ $gillSpacing[$gs] }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @endif

                    @if ($mushroom->stem)
                        <section class="specimen-card">
                            <h2>Stem Notes</h2>
                            <div class="specimen-field">
                                <span class="specimen-field__value">
                                    @if ($mushroom->stem->stem_height == '[?]')
                                        Stem does not have a determinate height.
                                    @elseif(count($mushroom->stem->stem_height) == 1)
                                        Height averages around {{ $mushroom->stem->stem_height[0] }}mm.
                                    @else
                                        Height ranges from {{ $mushroom->stem->stem_height[0] }} mm to {{ $mushroom->stem->stem_height[1] }}mm.
                                    @endif
                                </span>
                            </div>
                            <div class="specimen-field">
                                <span class="specimen-field__value">
                                    @if (empty($mushroom->stem->stem_width))
                                        Stem does not have a determinate Width.
                                    @elseif(count($mushroom->stem->stem_width) == 1)
                                        Width averages around {{ $mushroom->stem->stem_width[0] }}mm.
                                    @else
                                        Width ranges from {{ $mushroom->stem->stem_width[0] }} mm to {{ $mushroom->stem->stem_width[1] }} mm.
                                    @endif
                                </span>
                            </div>
                            <div class="specimen-field">
                                <span class="specimen-field__label">Root traits</span>
                                <div class="specimen-tags">
                                    @foreach ($mushroom->stem->stem_root as $sr)
                                        <span class="specimen-tag">{{ $stemRoot[$sr] }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="specimen-field">
                                <span class="specimen-field__label">Stem surface is</span>
                                @if ($mushroom->stem->stem_surface == 'f')
                                    <span class="specimen-field__value">This mushroom has no surface.</span>
                                @else
                                    <div class="specimen-tags">
                                        @foreach ($mushroom->stem->stem_surface as $su)
                                            <span class="specimen-tag">{{ $capsurface[$su] }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="specimen-field">
                                <span class="specimen-field__label">Stem colour may be</span>
                                <div class="specimen-tags">
                                    @foreach ($mushroom->stem->stem_color as $ga)
                                        <span class="specimen-tag">{{ $available_colors[trim($ga)] }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @endif

                    @if ($mushroom->veil)
                        <section class="specimen-card">
                            <h2>Veil Notes</h2>
                            <div class="specimen-field">
                                <span class="specimen-field__value">
                                    This mushroom has a {{ $veilType[$mushroom->veil->veil_type] }} veil.
                                </span>
                                <div class="specimen-tags">
                                    @foreach ($mushroom->veil->veil_color as $ga)
                                        <span class="specimen-tag">{{ $available_colors[$ga] }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @endif

                    @if ($mushroom->ring)
                        <section class="specimen-card">
                            <h2>Ring Notes</h2>
                            @if ($mushroom->ring->has_ring)
                                <div class="specimen-field">
                                    <span class="specimen-field__label">Ring type</span>
                                    <div class="specimen-tags">
                                        @foreach ($mushroom->ring->ring_type as $ga)
                                            <span class="specimen-tag">{{ $ringType[$ga] }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="specimen-field">
                                    <span class="specimen-field__label">Ring colour</span>
                                    <div class="specimen-tags">
                                        @foreach ($mushroom->ring->ring_color as $ga)
                                            <span class="specimen-tag">{{ $available_colors[$ga] }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <span class="specimen-field__value">No ring</span>
                            @endif
                        </section>
                    @endif
                </div>
            </div>
        @else
            <div class="alert alert-danger catalog-alert" role="alert">
                Mushroom not found!
            </div>
        @endif
    </div>
@endsection
