{{-- resources/views/admin/rapports/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Détail Rapport')
@section('page-title', 'Évaluation du rapport')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header fw-600">
                <i class="bi bi-file-earmark-pdf me-2 text-danger"></i>{{ $rapport->titre }}
                <span class="badge bg-{{ $rapport->getBadgeClass() }} ms-2">{{ $rapport->getLibelleStatut() }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-sm-4">
                        <div class="text-muted" style="font-size:.75rem">Étudiant</div>
                        <div class="fw-500">{{ $rapport->etudiant->user->name }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted" style="font-size:.75rem">Tuteur</div>
                        <div class="fw-500">{{ $rapport->stage->tuteur?->user->name ?? '—' }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted" style="font-size:.75rem">Entreprise</div>
                        <div class="fw-500">{{ $rapport->stage->entreprise->nom }}</div>
                    </div>
                </div>
                @if($rapport->commentaire_tuteur)
                <div class="alert mb-2" style="background:#F0FDF4; border-left:4px solid #10B981; font-size:.82rem;">
                    <strong>Commentaire tuteur :</strong> {{ $rapport->commentaire_tuteur }}
                </div>
                @endif
                @if($rapport->fichier_path)
                <a href="{{ asset('storage/'.$rapport->fichier_path) }}" target="_blank" class="btn btn-outline-danger">
                    <i class="bi bi-download me-2"></i>Télécharger le rapport
                </a>
                @endif
            </div>
        </div>

        @if(in_array($rapport->statut, ['soumis','valide_tuteur']))
        <div class="card mb-3">
            <div class="card-header fw-600 text-success"><i class="bi bi-check-all me-2"></i>Validation finale</div>
            <div class="card-body">
                <form action="{{ route('admin.rapports.valider', $rapport) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Commentaire admin (optionnel)</label>
                        <textarea name="commentaire" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-all me-2"></i>Valider définitivement
                    </button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header fw-600 text-danger"><i class="bi bi-x-circle me-2"></i>Refuser le rapport</div>
            <div class="card-body">
                <form action="{{ route('admin.rapports.refuser', $rapport) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Motif du refus *</label>
                        <textarea name="commentaire" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-x-circle me-2"></i>Refuser</button>
                </form>
            </div>
        </div>
        @endif
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header fw-600"><i class="bi bi-briefcase me-2"></i>Stage associé</div>
            <div class="card-body">
                <div class="mb-2"><div class="text-muted" style="font-size:.75rem">Sujet</div><div style="font-size:.875rem">{{ $rapport->stage->sujet }}</div></div>
                <div class="mb-2"><div class="text-muted" style="font-size:.75rem">Période</div>
                    <div style="font-size:.82rem">{{ $rapport->stage->date_debut->format('d/m/Y') }} → {{ $rapport->stage->date_fin->format('d/m/Y') }}</div>
                </div>
                <div><div class="text-muted" style="font-size:.75rem">Progression</div>
                    <div class="progress mt-1"><div class="progress-bar" style="width:{{ $rapport->stage->getProgressionPercent() }}%"></div></div>
                </div>
                <div class="mt-3">
                    @foreach(['attestation'=>'Attestation','fiche_suivi'=>'Fiche suivi','validation'=>'Validation'] as $type => $label)
                    <a href="{{ route('admin.stages.pdf', [$rapport->stage, $type]) }}" class="btn btn-sm btn-outline-secondary w-100 mb-1" target="_blank">
                        <i class="bi bi-file-pdf me-1"></i>{{ $label }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
