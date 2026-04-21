{{-- resources/views/admin/etudiants/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Étudiants')
@section('page-title', 'Gestion des étudiants')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher..." value="{{ request('search') }}" style="max-width:250px">
        <select name="niveau" class="form-select form-select-sm" style="max-width:120px">
            <option value="">Niveau</option>
            @foreach(['B1','B2','B3','M1','M2'] as $n)
            <option value="{{ $n }}" {{ request('niveau')==$n?'selected':'' }}>{{ $n }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm btn-outline-primary">Filtrer</button>
        @if(request()->hasAny(['search','niveau']))<a href="{{ route('admin.etudiants') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
    </form>
    <a href="{{ route('admin.etudiants.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-2"></i>Nouvel étudiant
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Étudiant</th>
                    <th>N° Étudiant</th>
                    <th>Filière</th>
                    <th>Niveau</th>
                    <th>Stage actuel</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($etudiants as $etudiant)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;border-radius:50%;background:#EFF6FF;color:#1B4FD8;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;flex-shrink:0;">
                                    {{ strtoupper(substr($etudiant->user->name,0,1)) }}
                                </div>
                                <div>
                                    <div class="fw-500" style="font-size:.875rem">{{ $etudiant->user->name }}</div>
                                    <div class="text-muted" style="font-size:.75rem">{{ $etudiant->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="mono" style="font-size:.82rem">{{ $etudiant->numero_etudiant }}</td>
                        <td style="font-size:.85rem">{{ $etudiant->filiere }}</td>
                        <td><span class="badge bg-primary">{{ $etudiant->niveau }}</span></td>
                        <td style="font-size:.82rem">
                            @php $stageActuel = $etudiant->stageEnCours()->with('entreprise')->first(); @endphp
                            @if($stageActuel)
                                <span class="badge bg-success">En cours</span>
                                <div class="text-muted" style="font-size:.72rem">{{ $stageActuel->entreprise->nom }}</div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.etudiants.edit', $etudiant) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.users.destroy', $etudiant->user) }}" method="POST"
                                      onsubmit="return confirm('Supprimer cet étudiant ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-people fs-3 d-block mb-2"></i>Aucun étudiant trouvé
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($etudiants->hasPages())<div class="card-footer">{{ $etudiants->withQueryString()->links() }}</div>@endif
</div>
@endsection
