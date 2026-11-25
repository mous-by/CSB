@extends('layouts.site')

@section('content')
    @include('site.partials.page-hero', ['title' => 'Ils nous font confiance', 'crumb' => 'Témoignages', 'intro' => 'Écoles, commerces, entreprises et particuliers racontent leur expérience avec Computer Service Barry.'])

    <section class="section">
        <div class="container">
            {{-- Satisfaction mesurée dans les applications (rapport publié depuis KalanNet). --}}
            @foreach ($rapports as $rapport)
                <div class="detail-panel satisfaction-app mb-5" id="{{ $rapport->ancre() }}">
                    <div class="block-head">
                        <h2><i class='bx bx-happy-heart-eyes text-orange' aria-hidden="true"></i> Satisfaction des utilisateurs de {{ $rapport->application }}</h2>
                        <span class="text-muted small">
                            Avis recueillis dans l'application
                            @if ($rapport->depuis) du {{ $rapport->depuis->format('d/m/Y') }} @endif
                            au {{ ($rapport->jusqua ?? $rapport->publie_at)->format('d/m/Y') }}
                        </span>
                    </div>
                    <div class="row g-3 text-center">
                        <div class="col-6 col-md-3">
                            <div class="satisfaction-chiffre">{{ $rapport->moyenne !== null ? number_format($rapport->moyenne, 1, ',', '') : '—' }}<small> / 5</small></div>
                            @if ($rapport->moyenne)
                                <div class="stars" aria-label="Note moyenne : {{ $rapport->moyenne }} sur 5">@for ($i = 1; $i <= 5; $i++)<i class='bx {{ $i <= round($rapport->moyenne) ? 'bxs-star' : 'bx-star' }}' aria-hidden="true"></i>@endfor</div>
                            @endif
                            <div class="text-muted small">note moyenne</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="satisfaction-chiffre">{{ $rapport->pct_satisfaits !== null ? $rapport->pct_satisfaits.' %' : '—' }}</div>
                            <div class="text-muted small">d'utilisateurs satisfaits</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="satisfaction-chiffre">{{ $rapport->total }}</div>
                            <div class="text-muted small">avis</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="satisfaction-chiffre">{{ $rapport->nb_ecoles }}</div>
                            <div class="text-muted small">écoles</div>
                        </div>
                    </div>
                    @if ($rapport->points_forts)
                        <p class="mt-3 mb-0 text-center">
                            <span class="text-muted">Ce qu'ils apprécient le plus :</span>
                            @foreach ($rapport->points_forts as $point)
                                <span class="badge rounded-pill bg-light text-dark border ms-1">{{ $point }}</span>
                            @endforeach
                        </p>
                    @endif
                </div>
            @endforeach
            <style>
                .satisfaction-app .satisfaction-chiffre { font-size: 2.2rem; font-weight: 800; line-height: 1.1; }
                .satisfaction-app .satisfaction-chiffre small { font-size: 1rem; font-weight: 600; opacity: .6; }
            </style>

            @if ($videos->isEmpty() && $ecrits->isEmpty() && $rapports->isEmpty())
                <div class="detail-panel text-center py-5">
                    <i class='bx bx-video display-4 text-muted' aria-hidden="true"></i>
                    <h2 class="h4 mt-3">Les premiers témoignages arrivent bientôt</h2>
                    <p class="text-muted">Vous êtes client de CSB ? Soyez le premier à partager votre expérience.</p>
                </div>
            @endif

            @if ($videos->isNotEmpty())
                <div class="block-head">
                    <h2><i class='bx bx-video text-orange' aria-hidden="true"></i> En vidéo</h2>
                    <span class="text-muted small">{{ $videos->count() }} témoignage(s)</span>
                </div>
                <div class="row g-4 mb-5">
                    @foreach ($videos as $temoignage)
                        <div class="col-md-6 col-lg-4">@include('site.temoignages._video-card')</div>
                    @endforeach
                </div>
            @endif

            @if ($ecrits->isNotEmpty())
                <div class="block-head">
                    <h2><i class='bx bx-message-square-dots text-orange' aria-hidden="true"></i> Ils l'ont écrit</h2>
                </div>
                <div class="row g-4">
                    @foreach ($ecrits as $temoignage)
                        <div class="col-md-6 col-lg-4">@include('site.temoignages._text-card')</div>
                    @endforeach
                </div>
            @endif

            <div class="share-cta mt-5">
                <div>
                    <h2 class="h3 mb-1">Vous êtes client de CSB ?</h2>
                    <p class="mb-0">Racontez votre expérience en vidéo (même filmée au téléphone) ou en quelques lignes. Nous la publions avec votre accord.</p>
                </div>
                <a href="{{ route('site.temoignages.create') }}" class="btn btn-accent btn-lg"><i class='bx bx-video-recording' aria-hidden="true"></i> Partager mon expérience</a>
            </div>
        </div>
    </section>
@endsection
