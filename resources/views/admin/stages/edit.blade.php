@extends('layouts.app')
@section('title','Modifier Stage')
@section('page-title','Modifier le stage')
@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card mb-3" style="border-left:4px solid var(--primary)">
  <div class="card-body py-2">
    <div class="d-flex justify-content-between mb-1" style="font-size:.82rem">
      <span class="text-muted">Avancement — <strong>{{ $stage->sujet }}</strong></span>
      <span class="fw-600">{{ $stage->getProgressionPercent() }}%</span>
    </div>
    <div class="progress"><div class="progress-bar" style="width:{{ $stage->getProgressionPercent() }}%"></div></div>
  </div>
</div>
<div class="card">
  <div class="card-header fw-600"><i class="bi bi-pencil me-2 text-warning"></i>Modifier</div>
  <div class="card-body">
    <form action="{{ route('admin.stages.update', $stage) }}" method="POST">
      @csrf @method('PUT')
      <div class="row g-3">
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Étudiant</label>
          <select name="etudiant_id" class="form-select form-select-sm" required>
            @foreach($etudiants as $e)
            <option value="{{ $e->id }}" {{ $stage->etudiant_id==$e->id?'selected':'' }}>
              {{ $e->user->name }} ({{ $e->numero_etudiant }})
            </option>
            @endforeach
          </select>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Entreprise</label>
          <select name="entreprise_id" class="form-select form-select-sm" required>
            @foreach($entreprises as $e)
            <option value="{{ $e->id }}" {{ $stage->entreprise_id==$e->id?'selected':'' }}>{{ $e->nom }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Tuteur</label>
          <select name="tuteur_id" class="form-select form-select-sm">
            <option value="">— Non assigné —</option>
            @foreach($tuteurs as $t)
            <option value="{{ $t->id }}" {{ $stage->tuteur_id==$t->id?'selected':'' }}>{{ $t->user->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Statut</label>
          <select name="statut" class="form-select form-select-sm" required>
            @foreach(['en_cours'=>'En cours','termine'=>'Terminé','valide'=>'Validé','refuse'=>'Refusé'] as $v=>$l)
            <option value="{{ $v }}" {{ $stage->statut==$v?'selected':'' }}>{{ $l }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Sujet *</label>
          <input type="text" name="sujet" class="form-control form-control-sm" value="{{ old('sujet',$stage->sujet) }}" required>
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Description</label>
          <textarea name="description" class="form-control form-control-sm" rows="3">{{ old('description',$stage->description) }}</textarea>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Date début</label>
          <input type="date" name="date_debut" class="form-control form-control-sm" value="{{ $stage->date_debut->format('Y-m-d') }}" required>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Date fin</label>
          <input type="date" name="date_fin" class="form-control form-control-sm" value="{{ $stage->date_fin->format('Y-m-d') }}" required>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Lieu</label>
          <input type="text" name="lieu" class="form-control form-control-sm" value="{{ old('lieu',$stage->lieu) }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Observation admin</label>
          <textarea name="observation_admin" class="form-control form-control-sm" rows="2">{{ old('observation_admin',$stage->observation_admin) }}</textarea>
        </div>
      </div>
      <div class="d-flex gap-2 mt-4 flex-wrap">
        <button type="submit" class="btn btn-warning"><i class="bi bi-save me-2"></i>Enregistrer</button>
        <a href="{{ route('admin.stages') }}" class="btn btn-outline-secondary">Annuler</a>
        @if($stage->statut !== 'valide')
        <form action="{{ route('admin.stages.valider', $stage) }}" method="POST" class="ms-auto">
          @csrf
          <button class="btn btn-success"><i class="bi bi-check-circle me-2"></i>Valider ce stage</button>
        </form>
        @endif
      </div>
    </form>
  </div>
</div>
<div class="card mt-3">
  <div class="card-header fw-600"><i class="bi bi-filetype-pdf me-2 text-danger"></i>Générer des PDF</div>
  <div class="card-body">
    <div class="row g-2">
      <div class="col-sm-6">
        <a href="{{ route('admin.stages.pdf',[$stage,'attestation']) }}" target="_blank" class="btn btn-outline-primary w-100">
          <i class="bi bi-award me-2"></i>Attestation
        </a>
      </div>
      <div class="col-sm-6">
        <a href="{{ route('admin.stages.pdf',[$stage,'validation']) }}" target="_blank" class="btn btn-outline-success w-100">
          <i class="bi bi-patch-check me-2"></i>Validation
        </a>
      </div>
      <div class="col-sm-6">
        <a href="{{ route('admin.stages.pdf',[$stage,'fiche_suivi']) }}" target="_blank" class="btn btn-outline-info w-100">
          <i class="bi bi-clipboard-check me-2"></i>Fiche de suivi
        </a>
      </div>
      <div class="col-sm-6">
        <a href="{{ route('admin.stages.pdf',[$stage,'rapport_final']) }}" target="_blank" class="btn btn-outline-danger w-100">
          <i class="bi bi-file-earmark-pdf me-2"></i>Rapport final
        </a>
      </div>
    </div>
  </div>
</div>
</div>
</div>
@endsection
