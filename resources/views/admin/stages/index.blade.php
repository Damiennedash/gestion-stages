{{-- resources/views/admin/stages/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Gestion des Stages')
@section('page-title', 'Gestion des Stages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('admin.stages.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Nouveau stage
    </a>
</div>

{{-- Filtres --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form class="row g-2 align-items-end">
            <div class="col-sm-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher étudiant, sujet..." value="{{ request('search') }}">
            </div>
            <div class="col-sm-3">
                <select name="statut" class="form-control form-control-sm">
                    <option value="">Tous les statuts</option>
                    @foreach(['en_cours','termine','valide','refuse'] as $s)
                        <option value="{{ $s }}" {{ request('statut')==$s?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-outline-primary">Filtrer</button>
                <a href="{{ route('admin.stages') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Étudiant</th>
                    <th>Entreprise</th>
                    <th>Sujet</th>
                    <th>Tuteur</th>
                    <th>Période</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($stages as $stage)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-500" style="font-size:.85rem">{{ $stage->etudiant->user->name }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ $stage->etudiant->numero_etudiant }}</div>
                        </td>
                        <td style="font-size:.85rem">{{ $stage->entreprise->nom }}</td>
                        <td style="font-size:.85rem; max-width:200px;">
                            <div class="text-truncate">{{ $stage->sujet }}</div>
                        </td>
                        <td style="font-size:.85rem">{{ $stage->tuteur?->user->name ?? '<span class="text-muted">Non assigné</span>' }}</td>
                        <td style="font-size:.78rem; white-space:nowrap">
                            {{ $stage->date_debut->format('d/m/Y') }} → {{ $stage->date_fin->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge bg-{{ $stage->getBadgeClass() }}">{{ ucfirst(str_replace('_',' ',$stage->statut)) }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.stages.edit', $stage) }}" class="btn btn-sm btn-outline-primary" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($stage->statut !== 'valide')
                                <form action="{{ route('admin.stages.valider', $stage) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-success" title="Valider"><i class="bi bi-check-lg"></i></button>
                                </form>
                                @endif
                                {{-- PDF --}}
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" title="PDF">
                                        <i class="bi bi-filetype-pdf"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        @foreach(['attestation'=>'Attestation','validation'=>'Validation','fiche_suivi'=>'Fiche suivi','rapport_final'=>'Rapport final'] as $type => $label)
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.stages.pdf', [$stage, $type]) }}" target="_blank">
                                                <i class="bi bi-file-pdf me-2"></i>{{ $label }}
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <form action="{{ route('admin.stages.destroy', $stage) }}" method="POST" onsubmit="return confirm('Supprimer ce stage ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>Aucun stage trouvé
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($stages->hasPages())
    <div class="card-footer">{{ $stages->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
