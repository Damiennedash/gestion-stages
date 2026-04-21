@extends('layouts.app')
@section('title','Planning Visites')
@section('page-title','Planning des visites')
@section('content')
<div class="d-flex justify-content-end mb-3">
  <a href="{{ route('tuteur.visites.create') }}" class="btn btn-primary">
    <i class="bi bi-calendar-plus me-2"></i>Planifier une visite
  </a>
</div>
<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th class="ps-3">Étudiant</th><th>Date</th><th>Lieu</th><th>Objectif</th><th>Statut</th><th>Actions</th>
        </tr></thead>
        <tbody>
        @forelse($visites as $v)
        <tr>
          <td class="ps-3">
            <div class="fw-500" style="font-size:.875rem">{{ $v->stage->etudiant->user->name }}</div>
            <div class="text-muted" style="font-size:.75rem">{{ $v->stage->entreprise->nom }}</div>
          </td>
          <td style="font-size:.85rem; white-space:nowrap">{{ $v->date_visite->format('d/m/Y H:i') }}</td>
          <td style="font-size:.85rem">{{ $v->lieu ?? '—' }}</td>
          <td style="font-size:.82rem; max-width:180px"><div class="text-truncate">{{ $v->objectif ?? '—' }}</div></td>
          <td><span class="badge bg-{{ $v->getBadgeClass() }}">{{ ucfirst($v->statut) }}</span></td>
          <td>
            <a href="{{ route('tuteur.visites.edit', $v) }}" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-pencil"></i>
            </a>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted py-5">
          <i class="bi bi-calendar3 fs-3 d-block mb-2"></i>Aucune visite planifiée
        </td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($visites->hasPages())<div class="card-footer">{{ $visites->links() }}</div>@endif
</div>
@endsection
