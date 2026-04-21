@extends('layouts.app')
@section('title', 'Créer un tuteur')
@section('page-title', 'Créer un tuteur')
@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
  <div class="card-header fw-600"><i class="bi bi-person-badge me-2 text-primary"></i>Nouveau tuteur</div>
  <div class="card-body">
    <form action="{{ route('admin.tuteurs.store') }}" method="POST">
      @csrf
      <div class="row g-3">
        <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Nom *</label>
          <input type="text" name="name" class="form-control form-control-sm" value="{{ old('name') }}" required></div>
        <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Email *</label>
          <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email') }}" required></div>
        <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Mot de passe *</label>
          <input type="password" name="password" class="form-control form-control-sm" value="password" required></div>
        <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Téléphone</label>
          <input type="text" name="phone" class="form-control form-control-sm" value="{{ old('phone') }}"></div>
        <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Spécialité</label>
          <input type="text" name="specialite" class="form-control form-control-sm" value="{{ old('specialite') }}"></div>
        <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Département</label>
          <input type="text" name="departement" class="form-control form-control-sm" value="{{ old('departement') }}"></div>
        <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Bureau</label>
          <input type="text" name="bureau" class="form-control form-control-sm" value="{{ old('bureau') }}"></div>
      </div>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Créer</button>
        <a href="{{ route('admin.tuteurs') }}" class="btn btn-outline-secondary">Annuler</a>
      </div>
    </form>
  </div>
</div>
</div>
</div>
@endsection
