{{-- resources/views/etudiant/candidatures/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Mes Candidatures')
@section('page-title', 'Mes candidatures')

@section('content')
@if($candidatures->isEmpty())
<div class="text-center py-5">
    <i class="bi bi-send text-muted" style="font-size:3rem"></i>
    <p class="mt-3 text-muted">Vous n'avez encore postulé à aucune offre.</p>
    <a href="{{ route('etudiant.offres') }}" class="btn btn-primary">Parcourir les offres</a>
</div>
@else
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Offre</th>
                    <th>Entreprise</th>
                    <th>Date candidature</th>
                    <th>Statut</th>
                    <th>Documents</th>
                </tr></thead>
                <tbody>
                    @foreach($candidatures as $c)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-500" style="font-size:.875rem">{{ $c->offre->titre }}</div>
                            <div class="text-muted" style="font-size:.75rem">Durée : {{ $c->offre->duree }}</div>
                        </td>
                        <td style="font-size:.875rem">{{ $c->offre->entreprise->nom }}</td>
                        <td style="font-size:.82rem">{{ $c->date_postulation->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $c->getBadgeClass() }}">
                                {{ ucfirst(str_replace('_',' ',$c->statut)) }}
                            </span>
                            @if($c->motif_refus)
                            <div class="text-muted mt-1" style="font-size:.72rem" title="{{ $c->motif_refus }}">
                                <i class="bi bi-info-circle me-1"></i>Voir motif
                            </div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                @if($c->cv_path)
                                <a href="{{ asset('storage/'.$c->cv_path) }}" target="_blank"
                                   class="btn btn-sm btn-outline-secondary" title="CV">
                                    <i class="bi bi-file-person"></i> CV
                                </a>
                                @endif
                                @if($c->lettre_path)
                                <a href="{{ asset('storage/'.$c->lettre_path) }}" target="_blank"
                                   class="btn btn-sm btn-outline-secondary" title="Lettre">
                                    <i class="bi bi-file-text"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($candidatures->hasPages())
    <div class="card-footer">{{ $candidatures->links() }}</div>
    @endif
</div>
@endif
@endsection
