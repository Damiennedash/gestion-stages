{{-- resources/views/entreprise/dashboard/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Espace Entreprise')
@section('page-title', 'Tableau de bord entreprise')

@section('content')
@php $entreprise = auth()->user()->entreprise; @endphp

@if(!$entreprise->verified)
<div class="alert d-flex align-items-center gap-2 mb-4"
     style="background:#FFFBEB; border:1px solid #FDE68A; border-radius:10px; color:#92400E;">
    <i class="bi bi-hourglass-split fs-5"></i>
    <div>
        Votre compte est en attente de <strong>validation par l'administrateur</strong>.
        Vous pourrez publier des offres une fois validé.
    </div>
</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(27,79,216,.1); color:#1B4FD8;">
                <i class="bi bi-briefcase-fill"></i>
            </div>
            <div>
                <div class="stat-val">{{ $offres->count() }}</div>
                <div class="stat-label">Offres publiées</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(245,158,11,.1); color:#F59E0B;">
                <i class="bi bi-inbox-fill"></i>
            </div>
            <div>
                <div class="stat-val">{{ $candidatures->count() }}</div>
                <div class="stat-label">Candidatures en attente</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(16,185,129,.1); color:#10B981;">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="stat-val">{{ $stagiaires->count() }}</div>
                <div class="stat-label">Stagiaires actifs</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Offres récentes --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-briefcase me-2 text-primary"></i>Mes offres</span>
                <a href="{{ route('entreprise.offres.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Nouvelle offre
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($offres as $offre)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="flex-grow-1">
                        <div class="fw-500" style="font-size:.875rem">{{ $offre->titre }}</div>
                        <div class="text-muted" style="font-size:.75rem">
                            {{ $offre->candidatures_count }} candidature(s) · Expire {{ $offre->date_limite->format('d/m/Y') }}
                        </div>
                    </div>
                    <span class="badge bg-{{ $offre->statut === 'ouverte' ? 'success' : 'secondary' }}">
                        {{ ucfirst($offre->statut) }}
                    </span>
                    <a href="{{ route('entreprise.offres') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                @empty
                <div class="text-center py-4 text-muted" style="font-size:.85rem">Aucune offre publiée</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Candidatures récentes --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-inbox me-2 text-warning"></i>Nouvelles candidatures</span>
                <a href="{{ route('entreprise.candidatures') }}" class="btn btn-sm btn-outline-warning">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @forelse($candidatures as $c)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="avatar-btn" style="width:36px; height:36px; background:#EFF6FF; color:#1B4FD8; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.85rem; flex-shrink:0;">
                        {{ strtoupper(substr($c->etudiant->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-500" style="font-size:.875rem">{{ $c->etudiant->user->name }}</div>
                        <div class="text-muted" style="font-size:.75rem">{{ $c->offre->titre }}</div>
                    </div>
                    <a href="{{ route('entreprise.candidatures.show', $c) }}" class="btn btn-sm btn-outline-primary">
                        Voir
                    </a>
                </div>
                @empty
                <div class="text-center py-4 text-muted" style="font-size:.85rem">Aucune nouvelle candidature</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
