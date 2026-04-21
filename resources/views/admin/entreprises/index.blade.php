@extends('layouts.app')
@section('title', 'Entreprises')
@section('page-title', 'Gestion des entreprises')
@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.entreprises', ['non_verifiees'=>1]) }}"
       class="btn btn-sm btn-outline-warning me-2">
        <i class="bi bi-hourglass-split me-1"></i>En attente
    </a>
    <a href="{{ route('admin.entreprises') }}" class="btn btn-sm btn-outline-secondary">Toutes</a>
</div>
<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th class="ps-3">Entreprise</th><th>Secteur</th><th>Ville</th>
          <th>Offres</th><th>Statut</th><th>Actions</th>
        </tr></thead>
        <tbody>
        @forelse($entreprises as $ent)
        <tr>
          <td class="ps-3">
            <div class="fw-500" style="font-size:.875rem">{{ $ent->nom }}</div>
            <div class="text-muted" style="font-size:.75rem">{{ $ent->user->email }}</div>
          </td>
          <td style="font-size:.85rem">{{ $ent->secteur ?? '—' }}</td>
          <td style="font-size:.85rem">{{ $ent->ville ?? '—' }}</td>
          <td><span class="badge bg-primary rounded-pill">{{ $ent->offres()->count() }}</span></td>
          <td>
            @if($ent->verified)
              <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Validée</span>
            @else
              <span class="badge bg-warning text-dark"><i class="bi bi-hourglass me-1"></i>En attente</span>
            @endif
          </td>
          <td>
            <div class="d-flex gap-1">
              @if(!$ent->verified)
              <form action="{{ route('admin.entreprises.valider', $ent) }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-success"><i class="bi bi-check-lg me-1"></i>Valider</button>
              </form>
              @endif
              <form action="{{ route('admin.users.destroy', $ent->user) }}" method="POST"
                    onsubmit="return confirm('Supprimer ?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted py-5">Aucune entreprise</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($entreprises->hasPages())<div class="card-footer">{{ $entreprises->withQueryString()->links() }}</div>@endif
</div>
@endsection
