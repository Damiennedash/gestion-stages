{{-- resources/views/etudiant/rapports/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Modifier le rapport')
@section('page-title', 'Modifier mon rapport')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header fw-600"><i class="bi bi-pencil me-2 text-warning"></i>Modifier : {{ $rapport->titre }}</div>
    <div class="card-body">
        @if($rapport->commentaire_tuteur)
        <div class="alert mb-3" style="background:#FEF3C7; border:1px solid #FDE68A; border-radius:8px; font-size:.82rem; color:#92400E;">
            <i class="bi bi-chat-dots me-2"></i>
            <strong>Commentaire tuteur :</strong> {{ $rapport->commentaire_tuteur }}
        </div>
        @endif
        @if($rapport->commentaire_admin)
        <div class="alert mb-3" style="background:#FEF2F2; border:1px solid #FECACA; border-radius:8px; font-size:.82rem; color:#991B1B;">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Commentaire admin :</strong> {{ $rapport->commentaire_admin }}
        </div>
        @endif
        <form action="{{ route('etudiant.rapports.update', $rapport) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-600" style="font-size:.82rem">Titre du rapport *</label>
                <input type="text" name="titre" class="form-control" value="{{ old('titre', $rapport->titre) }}" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-600" style="font-size:.82rem">Nouveau fichier (laisser vide pour garder l'actuel)</label>
                @if($rapport->fichier_path)
                <div class="mb-2">
                    <a href="{{ asset('storage/'.$rapport->fichier_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-download me-1"></i>Fichier actuel
                    </a>
                </div>
                @endif
                <input type="file" name="fichier" class="form-control" accept=".pdf,.doc,.docx">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save me-2"></i>Mettre à jour
                </button>
                <a href="{{ route('etudiant.rapports') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
