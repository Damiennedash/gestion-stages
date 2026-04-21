{{-- resources/views/tuteur/dashboard/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Espace Tuteur')
@section('page-title', 'Tableau de bord tuteur')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(27,79,216,.1); color:#1B4FD8;"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="stat-val">{{ $stages->count() }}</div>
                <div class="stat-label">Étudiants encadrés</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(16,185,129,.1); color:#10B981;"><i class="bi bi-calendar3"></i></div>
            <div>
                <div class="stat-val">{{ $visites->count() }}</div>
                <div class="stat-label">Visites à venir</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(245,158,11,.1); color:#F59E0B;"><i class="bi bi-file-earmark-check"></i></div>
            <div>
                <div class="stat-val">{{ $rapports->count() }}</div>
                <div class="stat-label">Rapports à évaluer</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Mes étudiants --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-people me-2 text-primary"></i>Mes étudiants en stage</div>
            <div class="card-body p-0">
                @forelse($stages as $stage)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="avatar-btn" style="width:40px; height:40px; border-radius:50%; background:#EFF6FF; color:#1B4FD8; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0;">
                        {{ strtoupper(substr($stage->etudiant->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-500" style="font-size:.875rem">{{ $stage->etudiant->user->name }}</div>
                        <div class="text-muted" style="font-size:.75rem">
                            {{ $stage->sujet }} · <strong>{{ $stage->entreprise->nom }}</strong>
                        </div>
                        <div class="mt-1">
                            <div class="progress" style="height:4px">
                                <div class="progress-bar" style="width:{{ $stage->getProgressionPercent() }}%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-{{ $stage->getBadgeClass() }}">{{ ucfirst(str_replace('_',' ',$stage->statut)) }}</span>
                        <div class="text-muted mt-1" style="font-size:.72rem">{{ $stage->getProgressionPercent() }}%</div>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted" style="font-size:.85rem">Aucun étudiant assigné</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Prochaines visites + rapports à évaluer --}}
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar3 me-2 text-info"></i>Prochaines visites</span>
                <a href="{{ route('tuteur.visites.create') }}" class="btn btn-sm btn-outline-info">
                    <i class="bi bi-plus-lg me-1"></i>Planifier
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($visites as $v)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="text-center" style="min-width:40px; background:#F0FDF4; border-radius:8px; padding:.35rem;">
                        <div style="font-size:.95rem; font-weight:700; color:#10B981">{{ $v->date_visite->format('d') }}</div>
                        <div style="font-size:.6rem; color:#64748B; text-transform:uppercase">{{ $v->date_visite->format('M') }}</div>
                    </div>
                    <div>
                        <div style="font-size:.82rem; font-weight:500">{{ $v->stage->etudiant->user->name }}</div>
                        <div class="text-muted" style="font-size:.75rem">{{ $v->date_visite->format('H:i') }} · {{ $v->lieu ?? 'Lieu à définir' }}</div>
                    </div>
                </div>
                @empty
                <div class="text-center py-3 text-muted" style="font-size:.82rem">Aucune visite planifiée</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-check me-2 text-warning"></i>Rapports à évaluer</span>
                <a href="{{ route('tuteur.rapports') }}" class="btn btn-sm btn-outline-warning">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @forelse($rapports as $r)
                <div class="d-flex align-items-center gap-2 p-3 border-bottom">
                    <i class="bi bi-file-earmark-pdf text-danger"></i>
                    <div class="flex-grow-1">
                        <div style="font-size:.82rem; font-weight:500">{{ $r->titre }}</div>
                        <div class="text-muted" style="font-size:.72rem">{{ $r->etudiant->user->name }}</div>
                    </div>
                    <a href="{{ route('tuteur.rapports.show', $r) }}" class="btn btn-sm btn-outline-primary">Évaluer</a>
                </div>
                @empty
                <div class="text-center py-3 text-muted" style="font-size:.82rem">Aucun rapport en attente</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
