{{-- resources/views/admin/etudiants/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Modifier étudiant')
@section('page-title', 'Modifier un étudiant')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header fw-600"><i class="bi bi-pencil me-2 text-warning"></i>Modifier : {{ $etudiant->user->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.etudiants.update', $etudiant) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Nom complet *</label>
                    <input type="text" name="name" class="form-control form-control-sm" value="{{ old('name', $etudiant->user->name) }}" required></div>
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Email *</label>
                    <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email', $etudiant->user->email) }}" required></div>
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Téléphone</label>
                    <input type="text" name="phone" class="form-control form-control-sm" value="{{ old('phone', $etudiant->user->phone) }}"></div>
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Filière *</label>
                    <input type="text" name="filiere" class="form-control form-control-sm" value="{{ old('filiere', $etudiant->filiere) }}" required></div>
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Niveau *</label>
                    <select name="niveau" class="form-select form-select-sm" required>
                        @foreach(['B1','B2','B3','M1','M2'] as $n)
                        <option value="{{ $n }}" {{ $etudiant->niveau==$n?'selected':'' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning"><i class="bi bi-save me-2"></i>Mettre à jour</button>
                <a href="{{ route('admin.etudiants') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
