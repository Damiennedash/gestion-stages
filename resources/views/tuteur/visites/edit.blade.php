@extends('layouts.app')
@section('title','Modifier la visite')
@section('page-title','Modifier la visite')
@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
  <div class="card-header fw-600"><i class="bi bi-pencil me-2 text-warning"></i>Modifier la visite</div>
  <div class="card-body">
    <form action="{{ route('tuteur.visites.update', $visite) }}" method="POST">
      @csrf @method('PUT')
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Stage</label>
          <select name="stage_id" class="form-select form-select-sm" required>
            @foreach($stages as $s)
            <option value="{{ $s->id }}" {{ $visite->stage_id==$s->id?'selected':'' }}>
              {{ $s->etudiant->user->name }} — {{ $s->entreprise->nom }}
            </option>
            @endforeach
          </select>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Date et heure *</label>
          <input type="datetime-local" name="date_visite" class="form-control"
                 value="{{ $visite->date_visite->format('Y-m-d\TH:i') }}" required>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Statut</label>
          <select name="statut" class="form-select form-select-sm" required>
            @foreach(['planifiee'=>'Planifiée','effectuee'=>'Effectuée','annulee'=>'Annulée'] as $v=>$l)
            <option value="{{ $v }}" {{ $visite->statut==$v?'selected':'' }}>{{ $l }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Lieu</label>
          <input type="text" name="lieu" class="form-control" value="{{ old('lieu',$visite->lieu) }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Objectif</label>
          <textarea name="objectif" class="form-control" rows="2">{{ old('objectif',$visite->objectif) }}</textarea>
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Commentaire (après visite)</label>
          <textarea name="commentaire" class="form-control" rows="3"
            placeholder="Vos observations après la visite...">{{ old('commentaire',$visite->commentaire) }}</textarea>
        </div>
      </div>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-warning"><i class="bi bi-save me-2"></i>Enregistrer</button>
        <a href="{{ route('tuteur.visites') }}" class="btn btn-outline-secondary">Annuler</a>
      </div>
    </form>
  </div>
</div>
</div>
</div>
@endsection
