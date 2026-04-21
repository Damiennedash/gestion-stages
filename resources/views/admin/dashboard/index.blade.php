{{-- resources/views/admin/dashboard/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Tableau de bord')

@section('content')
{{-- ── Stat cards ──────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(27,79,216,.1); color:#1B4FD8;">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="stat-val">{{ $stats['total_etudiants'] }}</div>
                <div class="stat-label">Étudiants</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(16,185,129,.1); color:#10B981;">
                <i class="bi bi-building-fill"></i>
            </div>
            <div>
                <div class="stat-val">{{ $stats['total_entreprises'] }}</div>
                <div class="stat-label">Entreprises</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(245,158,11,.1); color:#F59E0B;">
                <i class="bi bi-briefcase-fill"></i>
            </div>
            <div>
                <div class="stat-val">{{ $stats['stages_en_cours'] }}</div>
                <div class="stat-label">Stages en cours</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(239,68,68,.1); color:#EF4444;">
                <i class="bi bi-file-earmark-text-fill"></i>
            </div>
            <div>
                <div class="stat-val">{{ $stats['rapports_en_attente'] }}</div>
                <div class="stat-label">Rapports à valider</div>
            </div>
        </div>
    </div>
</div>

{{-- ── Alertes rapides ─────────────────────────────────────────────── --}}
@if($stats['entreprises_non_verifiees'] > 0)
<div class="alert alert-warning d-flex align-items-center gap-2 mb-4" style="border-radius:10px; border:none; background:#FFFBEB; color:#92400E;">
    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
    <div>
        <strong>{{ $stats['entreprises_non_verifiees'] }} entreprise(s)</strong> en attente de validation.
        <a href="{{ route('admin.entreprises', ['non_verifiees' => 1]) }}" class="ms-2 fw-600" style="color:#B45309">Voir →</a>
    </div>
</div>
@endif

<div class="row g-3">
    {{-- Stages récents --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-briefcase me-2 text-primary"></i>Stages récents</span>
                <a href="{{ route('admin.stages') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr>
                            <th class="ps-3">Étudiant</th>
                            <th>Entreprise</th>
                            <th>Tuteur</th>
                            <th>Statut</th>
                            <th></th>
                        </tr></thead>
                        <tbody>
                            @forelse($stagesRecents as $stage)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-500" style="font-size:.85rem">{{ $stage->etudiant->user->name }}</div>
                                    <div class="text-muted" style="font-size:.75rem">{{ $stage->etudiant->filiere }}</div>
                                </td>
                                <td style="font-size:.85rem">{{ $stage->entreprise->nom }}</td>
                                <td style="font-size:.85rem">{{ $stage->tuteur?->user->name ?? '—' }}</td>
                                <td>
                                    <span class="badge bg-{{ $stage->getBadgeClass() }}">{{ ucfirst(str_replace('_',' ',$stage->statut)) }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.stages.edit', $stage) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Aucun stage pour le moment</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Rapports à valider --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-check me-2 text-warning"></i>Rapports à valider</span>
                <a href="{{ route('admin.rapports') }}" class="btn btn-sm btn-outline-warning">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($rapportsRecents as $rapport)
                    <a href="{{ route('admin.rapports.show', $rapport) }}" class="list-group-item list-group-item-action py-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-500" style="font-size:.85rem">{{ $rapport->titre }}</div>
                                <div class="text-muted" style="font-size:.75rem">{{ $rapport->etudiant->user->name }}</div>
                            </div>
                            <span class="badge bg-{{ $rapport->getBadgeClass() }}" style="font-size:.7rem">{{ $rapport->getLibelleStatut() }}</span>
                        </div>
                    </a>
                    @empty
                    <div class="text-center text-muted py-4" style="font-size:.85rem">Aucun rapport en attente</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Stats rapides --}}
        <div class="card mt-3">
            <div class="card-header"><i class="bi bi-bar-chart me-2"></i>Statistiques globales</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2" style="font-size:.82rem">
                    <span>Stages validés</span>
                    <strong>{{ $stats['stages_valides'] }} / {{ $stats['total_stages'] }}</strong>
                </div>
                @if($stats['total_stages'] > 0)
                <div class="progress mb-3">
                    <div class="progress-bar bg-success" style="width:{{ intval(($stats['stages_valides']/$stats['total_stages'])*100) }}%"></div>
                </div>
                @endif
                <div class="d-flex justify-content-between mb-2" style="font-size:.82rem">
                    <span>Offres ouvertes</span>
                    <strong class="text-primary">{{ $stats['offres_ouvertes'] }}</strong>
                </div>
                <div class="d-flex justify-content-between" style="font-size:.82rem">
                    <span>Total candidatures</span>
                    <strong>{{ $stats['candidatures_total'] }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
