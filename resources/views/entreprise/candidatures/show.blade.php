@extends('layouts.app')
@section('title','Candidature')
@section('page-title','Détail candidature')
@section('content')
<div class="row g-3">
<div class="col-lg-8">
<div class="card mb-3">
  <div class="card-header fw-600"><i class="bi bi-person-circle me-2 text-primary"></i>Profil du candidat</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-sm-6">
        <div class="text-muted" style="font-size:.75rem">Nom</div>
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
      <a href="{{ asset('storage/'.$candidature->cv_path) }}" target="_blank" class="btn btn-outline-primary">
        <i class="bi bi-file-person me-2"></i>Télécharger le CV
      </a>
      @endif
      @if($candidature->lettre_path)
      <a href="{{ asset('storage/'.$candidature->lettre_path) }}" target="_blank" class="btn btn-outline-secondary">
        <i class="bi bi-file-text me-2"></i>Lettre de motivation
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
@if($candidature->statut === 'en_attente')
<div class="card">
  <div class="card-body">
    <div class="d-flex gap-2 flex-wrap">
      <form action="{{ route('entreprise.candidatures.accepter', $candidature) }}" method="POST">
        @csrf
        <button class="btn btn-success"><i class="bi bi-check-circle me-2"></i>Accepter</button>
      </form>
      <button class="btn btn-danger" onclick="document.getElementById('refus-form').classList.toggle('d-none')">
        <i class="bi bi-x-circle me-2"></i>Refuser
      </button>
    </div>
    <div id="refus-form" class="d-none mt-3">
      <form action="{{ route('entreprise.candidatures.refuser', $candidature) }}" method="POST">
        @csrf
        <textarea name="motif" class="form-control mb-2" rows="2" placeholder="Motif du refus..."></textarea>
        <button type="submit" class="btn btn-danger btn-sm">Confirmer le refus</button>
      </form>
    </div>
  </div>
</div>
@elseif($candidature->statut === 'acceptee')
<div class="card">
  <div class="card-body">
    <form action="{{ route('entreprise.candidatures.selectionner', $candidature) }}" method="POST">
      @csrf
      <button class="btn btn-primary">
        <i class="bi bi-person-check me-2"></i>Sélectionner comme stagiaire
      </button>
    </form>
  </div>
</div>
@endif
</div>
<div class="col-lg-4">
  <div class="card">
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
  <div class="mt-3">
    <a href="{{ route('entreprise.candidatures') }}" class="btn btn-outline-secondary w-100">
      <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
  </div>
</div>
</div>
@endsection
