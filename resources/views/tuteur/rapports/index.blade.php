@extends('layouts.app')
@section('title','Rapports à évaluer')
@section('page-title','Rapports de stage')
@section('content')
<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th class="ps-3">Rapport</th><th>Étudiant</th><th>Entreprise</th>
          <th>Soumis le</th><th>Statut</th><th>Actions</th>
        </tr></thead>
        <tbody>
        @forelse($rapports as $r)
        <tr>
          <td class="ps-3">
            <div class="fw-500" style="font-size:.875rem">{{ $r->titre }}</div>
            @if($r->fichier_path)
            <a href="{{ asset('storage/'.$r->fichier_path) }}" target="_blank" style="font-size:.75rem">
              <i class="bi bi-download me-1"></i>Télécharger
            </a>
            @endif
          </td>
          <td style="font-size:.85rem">{{ $r->etudiant->user->name }}</td>
          <td style="font-size:.85rem">{{ $r->stage->entreprise->nom }}</td>
          <td style="font-size:.82rem">{{ $r->date_soumission->format('d/m/Y') }}</td>
          <td><span class="badge bg-{{ $r->getBadgeClass() }}">{{ $r->getLibelleStatut() }}</span></td>
          <td>
            <a href="{{ route('tuteur.rapports.show', $r) }}" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-eye me-1"></i>Évaluer
            </a>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted py-5">
          <i class="bi bi-file-earmark-check fs-3 d-block mb-2"></i>Aucun rapport
        </td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($rapports->hasPages())<div class="card-footer">{{ $rapports->links() }}</div>@endif
</div>
@endsection
