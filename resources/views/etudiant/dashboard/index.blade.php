{{-- resources/views/etudiant/dashboard/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Mon Espace')
@section('page-title', 'Mon espace étudiant')

@section('content')
{{-- ── Mon stage en cours ──────────────────────────────────────────── --}}
@if($stage)
<div class="card mb-4" style="border-left: 4px solid var(--primary);">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h5 class="mb-1">{{ $stage->sujet }}</h5>
                <p class="text-muted mb-1" style="font-size:.875rem">
                    <i class="bi bi-building me-1"></i>{{ $stage->entreprise->nom }} &nbsp;·&nbsp;
                    <i class="bi bi-geo-alt me-1"></i>{{ $stage->lieu ?? 'Togo' }}
                </p>
                <p class="text-muted mb-2" style="font-size:.82rem">
                    <i class="bi bi-calendar3 me-1"></i>{{ $stage->date_debut->format('d/m/Y') }} → {{ $stage->date_fin->format('d/m/Y') }}
                    <span class="ms-2 fw-500">· {{ $stage->getDureeJours() }} jours</span>
                </p>
                @if($stage->tuteur)
                <p class="mb-0" style="font-size:.82rem">
                    <i class="bi bi-person-badge me-1 text-primary"></i>
                    Tuteur : <strong>{{ $stage->tuteur->user->name }}</strong>
                </p>
                @endif
            </div>
            <span class="badge bg-{{ $stage->getBadgeClass() }} fs-6">{{ ucfirst(str_replace('_',' ',$stage->statut)) }}</span>
        </div>
        <div class="mt-3">
            <div class="d-flex justify-content-between mb-1" style="font-size:.78rem">
                <span class="text-muted">Progression</span>
                <span class="fw-600">{{ $stage->getProgressionPercent() }}%</span>
            </div>
            <div class="progress"><div class="progress-bar" style="width:{{ $stage->getProgressionPercent() }}%"></div></div>
        </div>
    </div>
</div>
@else
<div class="alert alert-info d-flex align-items-center gap-2 mb-4">
    <i class="bi bi-info-circle-fill"></i>
    <div>Vous n'avez pas encore de stage en cours. <a href="{{ route('etudiant.offres') }}">Parcourir les offres →</a></div>
</div>
@endif

<div class="row g-3">
    {{-- Planning visites --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-calendar3 me-2 text-info"></i>Planning des visites</div>
            <div class="card-body p-0">
                @forelse($visites as $visite)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="text-center" style="min-width:44px; background:#EFF6FF; border-radius:8px; padding:.4rem;">
                        <div style="font-size:1rem; font-weight:700; color:#1B4FD8">{{ $visite->date_visite->format('d') }}</div>
                        <div style="font-size:.65rem; color:#64748B; text-transform:uppercase">{{ $visite->date_visite->format('M') }}</div>
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-size:.85rem; font-weight:500">{{ $visite->objectif ?? 'Visite tuteur' }}</div>
                        <div class="text-muted" style="font-size:.75rem">
                            <i class="bi bi-clock me-1"></i>{{ $visite->date_visite->format('H:i') }}
                            @if($visite->lieu) · <i class="bi bi-geo-alt me-1"></i>{{ $visite->lieu }} @endif
                        </div>
                    </div>
                    <span class="badge bg-{{ $visite->getBadgeClass() }}">{{ ucfirst($visite->statut) }}</span>
                </div>
                @empty
                <div class="text-center text-muted py-4" style="font-size:.85rem">Aucune visite planifiée</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Mes candidatures récentes --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-send me-2 text-success"></i>Mes candidatures</span>
                <a href="{{ route('etudiant.candidatures') }}" class="btn btn-sm btn-outline-success">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @forelse($candidatures as $c)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="flex-grow-1">
                        <div style="font-size:.85rem; font-weight:500">{{ $c->offre->titre }}</div>
                        <div class="text-muted" style="font-size:.75rem">{{ $c->offre->entreprise->nom }}</div>
                    </div>
                    <span class="badge bg-{{ $c->getBadgeClass() }}">{{ ucfirst(str_replace('_',' ',$c->statut)) }}</span>
                </div>
                @empty
                <div class="text-center text-muted py-4" style="font-size:.85rem">
                    Aucune candidature. <a href="{{ route('etudiant.offres') }}">Voir les offres</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Rapports --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-text me-2 text-warning"></i>Mes rapports</span>
                @if($stage)
                <a href="{{ route('etudiant.rapports.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Déposer un rapport
                </a>
                @endif
            </div>
            <div class="card-body p-0">
                @forelse($rapports as $r)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <i class="bi bi-file-earmark-pdf text-danger fs-4"></i>
                    <div class="flex-grow-1">
                        <div style="font-size:.85rem; font-weight:500">{{ $r->titre }}</div>
                        <div class="text-muted" style="font-size:.75rem">Soumis le {{ $r->date_soumission->format('d/m/Y') }}</div>
                    </div>
                    <span class="badge bg-{{ $r->getBadgeClass() }}">{{ $r->getLibelleStatut() }}</span>
                    @if($r->commentaire_tuteur)
                    <span title="{{ $r->commentaire_tuteur }}"><i class="bi bi-chat-dots text-info"></i></span>
                    @endif
                </div>
                @empty
                <div class="text-center text-muted py-4" style="font-size:.85rem">Aucun rapport déposé</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
