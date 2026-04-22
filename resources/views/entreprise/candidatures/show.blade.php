@extends('layouts.app')
@section('title','Candidature')
@section('page-title','Détail candidature')

@section('content')
<div class="row g-3">
<div class="col-lg-8">

  {{-- Profil candidat --}}
  <div class="card mb-3">
    <div class="card-header fw-600"><i class="bi bi-person-circle me-2 text-primary"></i>Profil du candidat</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-sm-6">
          <div class="text-muted" style="font-size:.75rem">Nom complet</div>
          <div class="fw-500">{{ $candidature->etudiant->user->name }}</div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted" style="font-size:.75rem">Email</div>
          <div>{{ $candidature->etudiant->user->email }}</div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted" style="font-size:.75rem">Filière</div>
          <div>{{ $candidature->etudiant->filiere }}</div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted" style="font-size:.75rem">Niveau</div>
          <div><span class="badge bg-primary">{{ $candidature->etudiant->niveau }}</span></div>
        </div>
        @if($candidature->etudiant->bio)
        <div class="col-12">
          <div class="text-muted" style="font-size:.75rem">Bio</div>
          <div style="font-size:.875rem">{{ $candidature->etudiant->bio }}</div>
        </div>
        @endif
      </div>
      <div class="d-flex gap-2 mt-3">
        @if($candidature->cv_path)
        <a href="{{ asset('storage/'.$candidature->cv_path) }}" target="_blank" class="btn btn-outline-primary btn-sm">
          <i class="bi bi-file-person me-1"></i>CV
        </a>
        @endif
        @if($candidature->lettre_path)
        <a href="{{ asset('storage/'.$candidature->lettre_path) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-file-text me-1"></i>Lettre de motivation
        </a>
        @endif
      </div>
    </div>
  </div>

  @if($candidature->message)
  <div class="card mb-3">
    <div class="card-header fw-600"><i class="bi bi-chat-text me-2"></i>Message de candidature</div>
    <div class="card-body" style="font-size:.875rem; line-height:1.7">{{ $candidature->message }}</div>
  </div>
  @endif

  {{-- Entretien programmé --}}
  @if($candidature->date_entretien)
  <div class="card mb-3 border-success">
    <div class="card-header fw-600 text-success"><i class="bi bi-calendar-check me-2"></i>Entretien programmé</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-sm-4">
          <div class="text-muted" style="font-size:.75rem">Date & heure</div>
          <div class="fw-600">{{ $candidature->date_entretien->format('d/m/Y à H:i') }}</div>
        </div>
        <div class="col-sm-4">
          <div class="text-muted" style="font-size:.75rem">Lieu</div>
          <div>{{ $candidature->lieu_entretien }}</div>
        </div>
        @if($candidature->lien_entretien)
        <div class="col-sm-4">
          <div class="text-muted" style="font-size:.75rem">Lien visio</div>
          <a href="{{ $candidature->lien_entretien }}" target="_blank" class="btn btn-sm btn-outline-info">
            <i class="bi bi-camera-video me-1"></i>Rejoindre
          </a>
        </div>
        @endif
      </div>
    </div>
  </div>
  @endif

  {{-- Actions selon statut --}}
  @if($candidature->statut === 'en_attente')
  <div class="card">
    <div class="card-body d-flex gap-2 flex-wrap">
      <button type="button" class="btn btn-success"
              data-bs-toggle="modal" data-bs-target="#modalAccepter">
        <i class="bi bi-calendar-plus me-2"></i>Accepter & programmer l'entretien
      </button>
      <button type="button" class="btn btn-outline-danger"
              data-bs-toggle="modal" data-bs-target="#modalRefuser">
        <i class="bi bi-x-circle me-2"></i>Refuser
      </button>
    </div>
  </div>

  @elseif($candidature->statut === 'acceptee')
  <div class="card border-info">
    <div class="card-body">
      <p class="mb-3" style="font-size:.875rem">
        <i class="bi bi-info-circle text-info me-2"></i>
        L'entretien est programmé. Après l'entretien, sélectionnez le candidat ou refusez sa candidature.
      </p>
      <div class="d-flex gap-2 flex-wrap">
        <form action="{{ route('entreprise.candidatures.selectionner', $candidature) }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-primary"
                  onclick="return confirm('Sélectionner ce candidat ? L\'offre sera fermée pour tous les autres.')">
            <i class="bi bi-person-check me-2"></i>Sélectionner comme stagiaire
          </button>
        </form>
        <button type="button" class="btn btn-outline-danger"
                data-bs-toggle="modal" data-bs-target="#modalRefuser">
          <i class="bi bi-x-circle me-2"></i>Ne pas retenir
        </button>
      </div>
    </div>
  </div>

  @elseif($candidature->statut === 'selectionnee')
  <div class="card border-success">
    <div class="card-body text-center py-4">
      <i class="bi bi-trophy-fill text-warning fs-2 d-block mb-2"></i>
      <span class="badge bg-success fs-6 mb-2">Candidat sélectionné</span>
      <p class="text-muted mb-0" style="font-size:.82rem">L'offre a été fermée. Ce candidat a été retenu pour le stage.</p>
    </div>
  </div>

  @elseif($candidature->statut === 'refusee')
  <div class="card border-danger">
    <div class="card-body">
      <span class="badge bg-danger mb-2">Candidature refusée</span>
      @if($candidature->motif_refus)
      <p class="text-muted mb-0" style="font-size:.85rem"><i class="bi bi-chat-text me-1"></i>{{ $candidature->motif_refus }}</p>
      @endif
    </div>
  </div>
  @endif

</div>

{{-- Sidebar --}}
<div class="col-lg-4">
  <div class="card mb-3">
    <div class="card-header fw-600"><i class="bi bi-briefcase me-2"></i>Offre concernée</div>
    <div class="card-body">
      <div class="fw-500 mb-2">{{ $candidature->offre->titre }}</div>
      <div class="text-muted" style="font-size:.82rem">
        <div><i class="bi bi-clock me-1"></i>{{ $candidature->offre->duree }}</div>
        @if($candidature->offre->lieu)<div><i class="bi bi-geo-alt me-1"></i>{{ $candidature->offre->lieu }}</div>@endif
        <div class="mt-2"><span class="badge bg-{{ $candidature->getBadgeClass() }}">{{ ucfirst(str_replace('_',' ',$candidature->statut)) }}</span></div>
      </div>
    </div>
  </div>
  <a href="{{ route('entreprise.candidatures') }}" class="btn btn-outline-secondary w-100">
    <i class="bi bi-arrow-left me-2"></i>Retour
  </a>
</div>
</div>

{{-- Modal Accepter --}}
<div class="modal fade" id="modalAccepter" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-calendar-plus me-2 text-success"></i>Programmer l'entretien</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('entreprise.candidatures.accepter', $candidature) }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="alert alert-success py-2 mb-3" style="font-size:.82rem">
            <i class="bi bi-person-check me-1"></i>
            Candidat : <strong>{{ $candidature->etudiant->user->name }}</strong>
          </div>
          <p class="text-muted mb-3" style="font-size:.82rem">
            L'étudiant recevra une notification avec tous les détails de l'entretien.
          </p>
          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:.82rem">Date & heure *</label>
            <input type="datetime-local" name="date_entretien" class="form-control" required
                   min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
          </div>
          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:.82rem">Lieu *</label>
            <input type="text" name="lieu_entretien" class="form-control" required
                   placeholder="Ex: Siège social — Salle de réunion">
          </div>
          <div class="mb-0">
            <label class="form-label fw-600" style="font-size:.82rem">Lien visioconférence <span class="text-muted fw-400">(optionnel)</span></label>
            <input type="url" name="lien_entretien" class="form-control" placeholder="https://meet.google.com/...">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-success"><i class="bi bi-send me-1"></i>Envoyer la convocation</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Modal Refuser --}}
<div class="modal fade" id="modalRefuser" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-danger"><i class="bi bi-x-circle me-2"></i>Refuser la candidature</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('entreprise.candidatures.refuser', $candidature) }}" method="POST">
        @csrf
        <div class="modal-body">
          <p style="font-size:.85rem">Vous allez refuser la candidature de <strong>{{ $candidature->etudiant->user->name }}</strong>.</p>
          <div>
            <label class="form-label fw-600" style="font-size:.82rem">Motif <span class="text-muted fw-400">(optionnel)</span></label>
            <textarea name="motif" class="form-control" rows="3" placeholder="Ex: Profil ne correspond pas aux critères..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-danger"><i class="bi bi-x-circle me-1"></i>Confirmer le refus</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
