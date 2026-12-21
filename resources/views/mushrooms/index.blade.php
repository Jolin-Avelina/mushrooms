@extends('layouts.app')

@section('title', 'Mushrooms')
@section('content')
    <div class="catalog-wrap">
        @if (session('pesan'))
            <div class="alert alert-success alert-dismissible catalog-alert" role="alert">
                {{ session('pesan') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @include('mushrooms.searchtry')

        <div class="catalog-meta">
            <span>{{ $mushrooms->count() }} mushroom{{ $mushrooms->count() === 1 ? '' : 's' }} found</span>
        </div>

        <div class="catalog-grid">
            @forelse ($mushrooms as $mushroom)
                <article class="catalog-card">
                    <img
                        src="{{ $mushroom->image_link }}"
                        class="catalog-card__img"
                        alt="{{ $mushroom->name }}"
                    >
                    <div class="catalog-card__body">
                        <h5 class="catalog-card__title">
                            @if ($mushroom->edibility == 'e')
                                <span class="badge bg-primary rounded-pill">{{ $mushroom->edibility }}</span>
                            @elseif ($mushroom->edibility == 'p')
                                <span class="badge bg-danger rounded-pill">{{ $mushroom->edibility }}</span>
                            @elseif ($mushroom->edibility == 'i')
                                <span class="badge bg-secondary rounded-pill">{{ $mushroom->edibility }}</span>
                            @endif
                            <span>{{ $mushroom->name }}</span>
                        </h5>

                        <small class="catalog-card__sci">
                            {{ $mushroom->genus_name }} {{ $mushroom->specific_name }}
                        </small>

                        <p class="catalog-card__notes">{{ $mushroom->edibility_notes }}</p>

                        <a href="{{ route('mushrooms.info', $mushroom->slug) }}" class="catalog-card__cta">
                            More info
                        </a>
                    </div>
                </article>
            @empty
                <div class="alert catalog-alert" style="grid-column: 1 / -1;">
                    No mushrooms match these filters.
                </div>
            @endforelse
        </div>
    </div>
@endsection
