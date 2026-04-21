{{-- resources/views/tuteur/rapports/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Évaluer le rapport')
@section('page-title', 'Évaluation du rapport')

@section('content')
<div class="row g-3">
    {{-- Rapport --}}
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header fw-600">
                <i class="bi bi-file-earmark-pdf me-2 text-danger"></i>{{ $rapport->titre }}
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-sm-4">
                        <div class="text-muted" style="font-size:.75rem">Étudiant</div>
                        <div class="fw-500" style="font-size:.875rem">{{ $rapport->etudiant->user->name }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted" style="font-size:.75rem">Entreprise</div>
                        <div class="fw-500" style="font-size:.875rem">{{ $rapport->stage->entreprise->nom }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted" style="font-size:.75rem">Date de soumission</div>
                        <div class="fw-500" style="font-size:.875rem">{{ $rapport->date_soumission->format('d/m/Y') }}</div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-{{ $rapport->getBadgeClass() }} fs-6">{{ $rapport->getLibelleStatut() }}</span>
                    @if($rapport->fichier_path)
                    <a href="{{ asset('storage/'.$rapport->fichier_path) }}" target="_blank" class="btn btn-outline-danger">
                        <i class="bi bi-download me-2"></i>Télécharger le rapport
                    </a>
                    @else
                    <span class="text-muted" style="font-size:.82rem"><i class="bi bi-info-circle me-1"></i>Aucun fichier joint</span>
                    @endif
                </div>
            </div>
        </div>

        @if(in_array($rapport->statut, ['soumis', 'en_revision']))
        {{-- Formulaire validation --}}
        <div class="card mb-3">
            <div class="card-header fw-600 text-success"><i class="bi bi-check-circle me-2"></i>Valider le rapport</div>
            <div class="card-body">
                <form action="{{ route('tuteur.rapports.valider', $rapport) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Commentaire (optionnel)</label>
                        <textarea name="commentaire" class="form-control" rows="3"
                                  placeholder="Vos remarques positives, points forts du rapport..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-2"></i>Valider le rapport
                    </button>
                </form>
            </div>
        </div>

        {{-- Formulaire refus --}}
        <div class="card">
            <div class="card-header fw-600 text-danger"><i class="bi bi-x-circle me-2"></i>Demander des corrections</div>
            <div class="card-body">
                <form action="{{ route('tuteur.rapports.refuser', $rapport) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Commentaire de refus *</label>
                        <textarea name="commentaire_tuteur" class="form-control" rows="3" required
                                  placeholder="Expliquez clairement les corrections à apporter..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-2"></i>Refuser et demander corrections
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    {{-- Sidebar stage info --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header fw-600"><i class="bi bi-briefcase me-2"></i>Informations du stage</div>
            <div class="card-body">
                <div class="mb-2">
                    <div class="text-muted" style="font-size:.75rem">Sujet</div>
                    <div style="font-size:.875rem">{{ $rapport->stage->sujet }}</div>
                </div>
                <div class="mb-2">
                    <div class="text-muted" style="font-size:.75rem">Entreprise</div>
                    <div style="font-size:.875rem; font-weight:500">{{ $rapport->stage->entreprise->nom }}</div>
                </div>
                <div class="mb-2">
                    <div class="text-muted" style="font-size:.75rem">Période</div>
                    <div style="font-size:.82rem">
                        {{ $rapport->stage->date_debut->format('d/m/Y') }} → {{ $rapport->stage->date_fin->format('d/m/Y') }}
                    </div>
                </div>
                <div>
                    <div class="text-muted" style="font-size:.75rem">Avancement</div>
                    <div class="progress mt-1"><div class="progress-bar" style="width:{{ $rapport->stage->getProgressionPercent() }}%"></div></div>
                    <div class="text-end" style="font-size:.72rem; color:#64748B">{{ $rapport->stage->getProgressionPercent() }}%</div>
                </div>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('tuteur.rapports') }}" class="btn btn-outline-secondary w-100">
                <i class="bi bi-arrow-left me-2"></i>Retour aux rapports
            </a>
        </div>
    </div>
</div>
@endsection
