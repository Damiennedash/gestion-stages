{{-- resources/views/admin/rapports/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Détail Rapport')
@section('page-title', 'Évaluation du rapport')

@push('styles')
<style>
    .rapport-header { background:linear-gradient(135deg,#1B4FD8,#4F46E5); color:#fff; border-radius:12px; padding:1.5rem; margin-bottom:1.25rem; }
    .info-chip { background:rgba(255,255,255,.15); border-radius:6px; padding:.3rem .7rem; font-size:.78rem; display:inline-flex; align-items:center; gap:.4rem; }
    .pdf-viewer { width:100%; height:680px; border:none; border-radius:8px; }
    .no-file { background:#F8FAFF; border:2px dashed #E2E8F0; border-radius:12px; padding:3rem; text-align:center; }
    .eval-card { border:none; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,.06); }
    .eval-card .card-header { border-radius:12px 12px 0 0; font-weight:600; font-size:.875rem; }
    .statut-banner { border-radius:10px; padding:1rem 1.25rem; margin-bottom:1rem; display:flex; align-items:center; gap:.75rem; }
</style>
@endpush

@section('content')
<div class="row g-3">

    {{-- Colonne principale --}}
    <div class="col-lg-8">

        {{-- En-tête --}}
        <div class="rapport-header">
            <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                <div>
                    <div style="font-size:.75rem; opacity:.75; margin-bottom:.35rem">
                        <i class="bi bi-file-earmark-text me-1"></i>RAPPORT DE STAGE
                    </div>
                    <h5 class="mb-2 fw-700" style="font-size:1.1rem">{{ $rapport->titre }}</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="info-chip"><i class="bi bi-person"></i>{{ $rapport->etudiant->user->name }}</span>
                        <span class="info-chip"><i class="bi bi-person-badge"></i>{{ $rapport->stage->tuteur?->user->name ?? 'Sans tuteur' }}</span>
                        <span class="info-chip"><i class="bi bi-building"></i>{{ $rapport->stage->entreprise->nom }}</span>
                        <span class="info-chip"><i class="bi bi-calendar"></i>{{ $rapport->date_soumission->format('d/m/Y à H:i') }}</span>
                    </div>
                </div>
                <span class="badge bg-{{ $rapport->getBadgeClass() }} align-self-start" style="font-size:.82rem!important">
                    {{ $rapport->getLibelleStatut() }}
                </span>
            </div>
        </div>

        {{-- Bandeau statut si déjà traité --}}
        @if(in_array($rapport->statut, ['valide_final','refuse_final']))
        <div class="statut-banner @if($rapport->statut === 'valide_final') bg-success bg-opacity-10 border border-success border-opacity-25 @else bg-danger bg-opacity-10 border border-danger border-opacity-25 @endif">
            <i class="bi @if($rapport->statut === 'valide_final') bi-check-circle-fill text-success @else bi-x-circle-fill text-danger @endif fs-5"></i>
            <div>
                <div class="fw-600" style="font-size:.875rem">
                    @if($rapport->statut === 'valide_final') Validé définitivement par l'administration @else Refusé par l'administration @endif
                </div>
                @if($rapport->commentaire_admin)
                    <div style="font-size:.82rem; color:#475569; margin-top:.2rem">{{ $rapport->commentaire_admin }}</div>
                @endif
            </div>
        </div>
        @endif

        {{-- Avis tuteur --}}
        @if($rapport->commentaire_tuteur)
        <div class="alert mb-3 d-flex gap-2" style="background:#F0FDF4; border:1px solid #86EFAC; border-radius:10px;">
            <i class="bi bi-chat-quote-fill text-success flex-shrink-0 mt-1"></i>
            <div>
                <div class="fw-600" style="font-size:.8rem; color:#166534;">Avis du tuteur
                    @if($rapport->note !== null)
                        — <span class="badge bg-primary">{{ number_format($rapport->note,1) }}/20 · {{ $rapport->mention }}</span>
                    @endif
                </div>
                <div style="font-size:.85rem; color:#166534;">{{ $rapport->commentaire_tuteur }}</div>
            </div>
        </div>
        @endif

        {{-- Visualiseur PDF --}}
        <div class="card eval-card mb-3">
            <div class="card-header bg-white d-flex align-items-center justify-content-between">
                <span><i class="bi bi-file-earmark-pdf text-danger me-2"></i>Document soumis</span>
                @if($rapport->fichier_path)
                <a href="{{ asset('storage/'.$rapport->fichier_path) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-download me-1"></i>Télécharger
                </a>
                @endif
            </div>
            <div class="card-body p-2">
                @if($rapport->fichier_path)
                    @php $ext = strtolower(pathinfo($rapport->fichier_path, PATHINFO_EXTENSION)); @endphp
                    @if($ext === 'pdf')
                        <iframe class="pdf-viewer"
                            src="{{ asset('storage/'.$rapport->fichier_path) }}#toolbar=1&navpanes=0"
                            title="Rapport PDF"></iframe>
                    @else
                        <div class="no-file">
                            <i class="bi bi-file-earmark-word text-primary" style="font-size:3rem"></i>
                            <div class="fw-600 mt-2">Fichier {{ strtoupper($ext) }}</div>
                            <div class="text-muted small mb-3">La prévisualisation n'est pas disponible pour ce format.</div>
                            <a href="{{ asset('storage/'.$rapport->fichier_path) }}" class="btn btn-primary" download>
                                <i class="bi bi-download me-2"></i>Télécharger pour lire
                            </a>
                        </div>
                    @endif
                @else
                    <div class="no-file">
                        <i class="bi bi-file-earmark-x text-muted" style="font-size:3rem"></i>
                        <div class="fw-600 mt-2 text-muted">Aucun fichier joint</div>
                        <div class="text-muted small">L'étudiant n'a pas joint de document à ce rapport.</div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Formulaires validation/refus admin --}}
        @if(in_array($rapport->statut, ['soumis','en_revision','valide_tuteur','refuse_tuteur']))

        <div class="card eval-card mb-3">
            <div class="card-header bg-success bg-opacity-10" style="color:#166534">
                <i class="bi bi-check-all me-2"></i>Validation finale (Admin)
            </div>
            <div class="card-body">
                <form action="{{ route('admin.rapports.valider', $rapport) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Commentaire <span class="text-muted fw-400">(optionnel)</span></label>
                        <textarea name="commentaire" class="form-control" rows="3"
                                  placeholder="Remarques finales, appréciation générale..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-all me-2"></i>Valider définitivement
                    </button>
                </form>
            </div>
        </div>

        <div class="card eval-card">
            <div class="card-header bg-danger bg-opacity-10" style="color:#991B1B">
                <i class="bi bi-x-circle me-2"></i>Refuser le rapport
            </div>
            <div class="card-body">
                <form action="{{ route('admin.rapports.refuser', $rapport) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Motif du refus <span class="text-danger">*</span></label>
                        <textarea name="commentaire" class="form-control" rows="3" required
                                  placeholder="Expliquez pourquoi ce rapport est refusé..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-x-circle me-2"></i>Refuser
                    </button>
                </form>
            </div>
        </div>

        @endif
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">

        {{-- Stage --}}
        <div class="card eval-card mb-3">
            <div class="card-header bg-white fw-600" style="font-size:.875rem">
                <i class="bi bi-briefcase me-2 text-primary"></i>Stage associé
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <div class="text-muted" style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em">Sujet</div>
                    <div style="font-size:.875rem; font-weight:500">{{ $rapport->stage->sujet }}</div>
                </div>
                <div class="mb-2">
                    <div class="text-muted" style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em">Entreprise</div>
                    <div style="font-size:.875rem; font-weight:500">{{ $rapport->stage->entreprise->nom }}</div>
                </div>
                <div class="mb-2">
                    <div class="text-muted" style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em">Période</div>
                    <div style="font-size:.82rem">{{ $rapport->stage->date_debut->format('d/m/Y') }} → {{ $rapport->stage->date_fin->format('d/m/Y') }}</div>
                </div>
                <div>
                    <div class="text-muted mb-1" style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em">Progression</div>
                    <div class="progress" style="height:8px; border-radius:4px;">
                        <div class="progress-bar bg-primary" style="width:{{ $rapport->stage->getProgressionPercent() }}%"></div>
                    </div>
                    <div class="text-end mt-1" style="font-size:.72rem; color:#64748B">{{ $rapport->stage->getProgressionPercent() }}%</div>
                </div>
            </div>
        </div>

        {{-- Étudiant --}}
        <div class="card eval-card mb-3">
            <div class="card-header bg-white fw-600" style="font-size:.875rem">
                <i class="bi bi-person me-2 text-primary"></i>Étudiant
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:42px;height:42px;font-size:1.1rem;color:#1B4FD8;">
                        {{ strtoupper(substr($rapport->etudiant->user->name,0,1)) }}
                    </div>
                    <div>
                        <div class="fw-600" style="font-size:.875rem">{{ $rapport->etudiant->user->name }}</div>
                        <div class="text-muted" style="font-size:.78rem">{{ $rapport->etudiant->filiere }} — {{ $rapport->etudiant->niveau }}</div>
                    </div>
                </div>
                <div style="font-size:.78rem; color:#64748B"><i class="bi bi-hash me-1"></i>{{ $rapport->etudiant->numero_etudiant }}</div>
                <div style="font-size:.78rem; color:#64748B; margin-top:.2rem"><i class="bi bi-envelope me-1"></i>{{ $rapport->etudiant->user->email }}</div>
            </div>
        </div>

        {{-- Note tuteur si dispo --}}
        @if($rapport->note !== null)
        <div class="card eval-card mb-3 border-0" style="background:linear-gradient(135deg,#1B4FD8,#4F46E5);">
            <div class="card-body text-white text-center">
                <div style="font-size:.75rem; opacity:.8; margin-bottom:.5rem">NOTE TUTEUR</div>
                <div style="font-size:3rem; font-weight:800; line-height:1">{{ number_format($rapport->note,1) }}</div>
                <div style="font-size:.9rem; opacity:.9">/20 — {{ $rapport->mention }}</div>
            </div>
        </div>
        @endif

        {{-- PDF admin --}}
        <div class="card eval-card mb-3">
            <div class="card-header bg-white fw-600" style="font-size:.875rem">
                <i class="bi bi-file-pdf me-2 text-danger"></i>Documents PDF
            </div>
            <div class="card-body d-grid gap-2">
                @foreach(['attestation'=>'Attestation de stage','fiche_suivi'=>'Fiche de suivi','validation'=>'Fiche de validation'] as $type => $label)
                <a href="{{ route('admin.stages.pdf', [$rapport->stage, $type]) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1 text-danger"></i>{{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        <a href="{{ route('admin.rapports') }}" class="btn btn-outline-secondary w-100">
            <i class="bi bi-arrow-left me-2"></i>Retour aux rapports
        </a>
    </div>
</div>
@endsection
