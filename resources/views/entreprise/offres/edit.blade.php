@extends('layouts.app')
@section('title','Modifier l offre')
@section('page-title','Modifier l offre')
@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
  <div class="card-header fw-600"><i class="bi bi-pencil me-2 text-warning"></i>Modifier : {{ $offre->titre }}</div>
  <div class="card-body">
    <form action="{{ route('entreprise.offres.update', $offre) }}" method="POST">
      @csrf @method('PUT')
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Titre *</label>
          <input type="text" name="titre" class="form-control" value="{{ old('titre',$offre->titre) }}" required>
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Description *</label>
          <textarea name="description" class="form-control" rows="5" required>{{ old('description',$offre->description) }}</textarea>
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Compétences</label>
          <input type="text" name="competences" class="form-control" value="{{ old('competences',$offre->competences) }}">
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Durée *</label>
          <input type="text" name="duree" class="form-control" value="{{ old('duree',$offre->duree) }}" required>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Lieu</label>
          <input type="text" name="lieu" class="form-control" value="{{ old('lieu',$offre->lieu) }}">
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Date limite *</label>
          <input type="date" name="date_limite" class="form-control" value="{{ old('date_limite',$offre->date_limite->format('Y-m-d')) }}" required>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Statut</label>
          <select name="statut" class="form-select">
            @foreach(['ouverte'=>'Ouverte','fermee'=>'Fermée','pourvue'=>'Pourvue'] as $v=>$l)
            <option value="{{ $v }}" {{ $offre->statut==$v?'selected':'' }}>{{ $l }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-warning"><i class="bi bi-save me-2"></i>Mettre à jour</button>
        <a href="{{ route('entreprise.offres') }}" class="btn btn-outline-secondary">Annuler</a>
      </div>
    </form>
  </div>
</div>
</div>
</div>
@endsection
