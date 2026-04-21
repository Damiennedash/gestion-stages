{{-- resources/views/entreprise/candidatures/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Candidatures')
@section('page-title', 'Candidatures reçues')

@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Candidat</th>
                    <th>Offre</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Documents</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($candidatures as $c)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-500" style="font-size:.875rem">{{ $c->etudiant->user->name }}</div>
                            <div class="text-muted" style="font-size:.75rem">
                                {{ $c->etudiant->filiere }} · {{ $c->etudiant->niveau }}
                            </div>
                        </td>
                        <td style="font-size:.85rem">{{ $c->offre->titre }}</td>
                        <td style="font-size:.82rem">{{ $c->date_postulation->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $c->getBadgeClass() }}">{{ ucfirst(str_replace('_',' ',$c->statut)) }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                @if($c->cv_path)
                                <a href="{{ asset('storage/'.$c->cv_path) }}" target="_blank"
                                   class="btn btn-sm btn-outline-secondary" title="Télécharger CV">
                                    <i class="bi bi-file-person"></i> CV
                                </a>
                                @endif
                                @if($c->lettre_path)
                                <a href="{{ asset('storage/'.$c->lettre_path) }}" target="_blank"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-file-text"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('entreprise.candidatures.show', $c) }}"
                                   class="btn btn-sm btn-outline-primary">Voir</a>
                                @if($c->statut === 'en_attente')
                                <form action="{{ route('entreprise.candidatures.accepter', $c) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-success" title="Accepter">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <button class="btn btn-sm btn-outline-danger" title="Refuser"
                                        onclick="document.getElementById('refus-{{ $c->id }}').classList.toggle('d-none')">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                                @endif
                                @if($c->statut === 'acceptee')
                                <form action="{{ route('entreprise.candidatures.selectionner', $c) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-success" title="Sélectionner comme stagiaire">
                                        <i class="bi bi-person-check me-1"></i>Sélectionner
                                    </button>
                                </form>
                                @endif
                            </div>
                            {{-- Formulaire refus inline --}}
                            @if($c->statut === 'en_attente')
                            <div id="refus-{{ $c->id }}" class="d-none mt-2">
                                <form action="{{ route('entreprise.candidatures.refuser', $c) }}" method="POST" class="d-flex gap-1">
                                    @csrf
                                    <input type="text" name="motif" class="form-control form-control-sm" placeholder="Motif du refus...">
                                    <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                                </form>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>Aucune candidature reçue
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($candidatures->hasPages())<div class="card-footer">{{ $candidatures->links() }}</div>@endif
</div>
@endsection
