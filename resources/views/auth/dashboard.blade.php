@extends('layouts.app')

@section('title', 'Mon espace')

@section('content')
@php
    $profileFields = [
        !empty($user->name),
        !empty($user->prenom),
        !empty($user->email),
        !empty($user->phone),
    ];

    $profileCompletion = (int) round((array_sum($profileFields) / count($profileFields)) * 100);
    $missingCount = count($profileFields) - array_sum($profileFields);

    $kpiCards = [
        [
            'label' => 'Profil complété',
            'value' => $profileCompletion . '%',
            'meta' => $missingCount > 0 ? $missingCount . ' information(s) manquante(s)' : 'Profil complet',
            'icon' => 'fa-user-circle-o',
            'url' => route('profile.edit'),
        ],
        [
            'label' => 'Documents à vérifier',
            'value' => $missingCount,
            'meta' => $missingCount > 0 ? 'Action recommandée aujourd\'hui' : 'Aucune action urgente',
            'icon' => 'fa-folder-open-o',
            'url' => route('account.documents'),
        ],
        [
            'label' => 'Offres soumises',
            'value' => $offersCount,
            'meta' => $offersCount > 0 ? 'Historique de vos enchérissements' : 'Aucune offre soumise pour le moment',
            'icon' => 'fa-bell-o',
            'url' => route('account.offers'),
        ],
        [
            'label' => 'Actions du jour',
            'value' => $missingCount > 0 ? 1 : 0,
            'meta' => $missingCount > 0 ? 'Compléter le profil' : 'Tout est à jour',
            'icon' => 'fa-check-square-o',
            'url' => route('account.actions'),
        ],
    ];

    $activities = [
        [
            'title' => 'Compte créé',
            'status' => 'Validé',
            'date' => optional($user->created_at)->format('d/m/Y à H:i') ?: 'N/A',
        ],
        [
            'title' => 'Dernière mise à jour du profil',
            'status' => 'À compléter',
            'date' => optional($user->updated_at)->format('d/m/Y à H:i') ?: 'N/A',
        ],
        [
            'title' => 'Relecture des informations',
            'status' => $missingCount > 0 ? 'En attente' : 'Validé',
            'date' => now()->format('d/m/Y'),
        ],
    ];

    $deadlines = [
        [
            'label' => 'Mise à jour de votre profil',
            'date' => now()->addDays(7)->format('d/m/Y'),
            'status' => $missingCount > 0 ? 'À faire' : 'Terminé',
        ],
        [
            'label' => 'Vérification des coordonnées',
            'date' => now()->addDays(15)->format('d/m/Y'),
            'status' => 'Planifié',
        ],
    ];
@endphp

<style>
    .dashboard-v2 {
        padding: 45px 0 70px;
    }

    .dashboard-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 10px;
        padding: 22px;
        box-shadow: 0 6px 18px rgba(18, 52, 77, 0.06);
        margin-bottom: 20px;
    }

    .dashboard-hero {
        background: linear-gradient(120deg, #0f4c81, #1f7a8c);
        color: #fff;
        border: 0;
    }

    .dashboard-hero h1,
    .dashboard-hero h2,
    .dashboard-hero h3,
    .dashboard-hero p,
    .dashboard-hero strong,
    .dashboard-hero span {
        color: #ffffff !important;
    }

    .dashboard-hero .hero-subtitle {
        opacity: .98;
        margin-bottom: 12px;
    }

    .progress.dashboard-progress {
        height: 10px;
        margin: 8px 0 0;
        background-color: rgba(255, 255, 255, 0.25);
        border-radius: 999px;
    }

    .progress.dashboard-progress .progress-bar {
        background: #f5c441;
    }

    .dashboard-kpi {
        position: relative;
        min-height: 140px;
    }

    .dashboard-kpi i {
        position: absolute;
        top: 20px;
        right: 20px;
        color: #d0dbe6;
        font-size: 24px;
    }

    .dashboard-kpi .kpi-value {
        font-size: 30px;
        font-weight: 700;
        color: #12344d;
        line-height: 1.1;
    }

    .dashboard-kpi .kpi-label {
        font-weight: 600;
        color: #3a5266;
        margin-bottom: 6px;
    }

    .dashboard-kpi .kpi-meta {
        color: #73879a;
        font-size: 13px;
    }

    .dashboard-kpi .kpi-open {
        display: inline-block;
        margin-top: 10px;
        color: #285b7e;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .dashboard-kpi .kpi-open:hover,
    .dashboard-kpi .kpi-open:focus {
        text-decoration: underline;
        color: #12344d;
    }

    .dashboard-title {
        margin: 0 0 16px;
        color: #12344d;
        font-size: 20px;
        font-weight: 700;
    }

    .activity-list,
    .action-list,
    .deadline-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .activity-list li,
    .action-list li,
    .deadline-list li {
        border: 1px solid #edf2f7;
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 10px;
        background: #fbfdff;
    }

    .activity-list li:last-child,
    .action-list li:last-child,
    .deadline-list li:last-child {
        margin-bottom: 0;
    }

    .activity-title {
        font-weight: 600;
        color: #22384b;
    }

    .activity-date {
        color: #8094a8;
        font-size: 12px;
    }

    .status-badge {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        text-transform: uppercase;
        letter-spacing: .02em;
    }

    .status-badge.waiting {
        color: #8a6100;
        background: #fff5db;
    }

    .status-badge.done {
        color: #116149;
        background: #dcfaef;
    }

    .status-badge.todo {
        color: #8f2f10;
        background: #ffebdf;
    }

    .quick-link {
        display: block;
        color: #285b7e;
        font-weight: 600;
        text-decoration: none;
    }

    .quick-link:hover,
    .quick-link:focus {
        text-decoration: underline;
        color: #12344d;
    }

    .empty-state {
        color: #7a8ea1;
        font-size: 14px;
        margin: 0;
    }

    @media (max-width: 991px) {
        .dashboard-v2 {
            padding-top: 30px;
        }

        .dashboard-kpi {
            min-height: auto;
        }
    }
</style>

<div class="dashboard-v2">
    <div class="container">
        <div class="dashboard-card dashboard-hero">
            <div class="panel-heading" style="background: transparent; border: 0; padding: 0 0 12px;">
                <h3 style="margin: 0; color: #fff;">
                    <a href="{{ route('home') }}" onclick="if (window.history.length > 1) { event.preventDefault(); window.history.back(); }" style="display: inline-block; color: #fff; margin-right: 10px;" aria-label="Retour" title="Retour">
                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                    </a>
                    Mon espace
                </h3>
            </div>
            <div class="row">
                <div class="col-sm-8">
                    <h2 style="margin-top: 0; margin-bottom: 8px;">Bonjour {{ trim(($user->prenom ?? '') . ' ' . ($user->name ?? '')) ?: 'Utilisateur' }}</h2>
                    <p class="hero-subtitle">Bienvenue dans votre espace personnel. Suivez vos informations et agissez rapidement en un clic.</p>
                    <p style="margin: 0;"><strong>Inscrit le :</strong> {{ optional($user->created_at)->format('d/m/Y') ?: 'N/A' }}</p>
                </div>
                <div class="col-sm-4">
                    <p style="margin: 0;"><strong>Profil complété à {{ $profileCompletion }}%</strong></p>
                    <div class="progress dashboard-progress" role="progressbar" aria-valuenow="{{ $profileCompletion }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: {{ $profileCompletion }}%;"></div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-warning" style="margin-top: 14px; width: 100%;">Compléter mon profil</a>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach ($kpiCards as $card)
                <div class="col-sm-6 col-md-3">
                    <div class="dashboard-card dashboard-kpi">
                        <i class="fa {{ $card['icon'] }}" aria-hidden="true"></i>
                        <p class="kpi-label">{{ $card['label'] }}</p>
                        <div class="kpi-value">{{ $card['value'] }}</div>
                        <p class="kpi-meta">{{ $card['meta'] }}</p>
                        @if (!empty($card['url']))
                            <a href="{{ $card['url'] }}" class="kpi-open">Ouvrir</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="dashboard-card">
                    <h3 class="dashboard-title">Activité récente</h3>
                    @if (count($activities))
                        <ul class="activity-list">
                            @foreach ($activities as $activity)
                                @php
                                    $statusClass = 'todo';
                                    if ($activity['status'] === 'Validé') {
                                        $statusClass = 'done';
                                    } elseif ($activity['status'] === 'En attente') {
                                        $statusClass = 'waiting';
                                    }
                                @endphp
                                <li>
                                    <div class="row">
                                        <div class="col-sm-8">
                                            <div class="activity-title">{{ $activity['title'] }}</div>
                                            <div class="activity-date">{{ $activity['date'] }}</div>
                                        </div>
                                        <div class="col-sm-4 text-right" style="margin-top: 6px;">
                                            <span class="status-badge {{ $statusClass }}">{{ $activity['status'] }}</span>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="empty-state">Aucune activité récente pour le moment.</p>
                    @endif
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-card">
                    <h3 class="dashboard-title">Actions rapides</h3>
                    <ul class="action-list">
                        <li><a class="quick-link" href="{{ route('profile.edit') }}">Modifier mon profil</a></li>
                        <li><a class="quick-link" href="{{ route('account.offers') }}">Voir mes offres de Disposal</a></li>
                        @if (strtolower((string) $user->email) === 'julius.kouame@rescue.org' || strtolower((string) $user->email) === 'aichaceline.bamba@rescue.org')
                            <li><a class="quick-link" href="{{ route('account.article-rankings') }}">Voir le classement des enchérisseurs</a></li>
                        @endif
                        @if (strtolower((string) $user->email) === 'julius.kouame@rescue.org')
                            <li><a class="quick-link" href="{{ route('tirage-disposal.index') }}">Tirage au sort Disposal</a></li>
                        @endif
                        <li><a class="quick-link" href="{{ route('disposal-categorie.index') }}">Voir les catégories de Disposal</a></li>
                        <li><a class="quick-link" href="{{ route('contacts.index') }}">Contacter le support</a></li>
                    </ul>
                </div>

                <div class="dashboard-card">
                    <h3 class="dashboard-title">Prochaines échéances</h3>
                    <ul class="deadline-list">
                        @foreach ($deadlines as $deadline)
                            <li>
                                <div class="activity-title">{{ $deadline['label'] }}</div>
                                <div class="activity-date">{{ $deadline['date'] }} · {{ $deadline['status'] }}</div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="dashboard-card">
                    <h3 class="dashboard-title">Aide & FAQ</h3>
                    <p class="empty-state" style="margin-bottom: 12px;">Besoin d'assistance ? Notre équipe peut vous accompagner.</p>
                    <a href="{{ route('contacts.index') }}" class="btn btn-default btn-block">Accéder à l'assistance</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
