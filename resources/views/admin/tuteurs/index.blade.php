{{-- resources/views/admin/tuteurs/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Tuteurs')
@section('page-title', 'Gestion des tuteurs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    @if($stagesSanstuteur->isNotEmpty())
    <div class="alert alert-warning py-2 px-3 mb-0 d-flex align-items-center gap-2" style="font-size:.82rem; border-radius:8px;">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <strong>{{ $stagesSanstuteur->count() }}</strong> stage(s) sans tuteur assigné
    </div>
    @else
    <div></div>
    @endif
    <a href="{{ route('admin.tuteurs.create') }}" class="btn btn-primary">
        <i class="bi bi-person-badge me-2"></i>Nouveau tuteur
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3" style="width:35px"></th>
                    <th>Tuteur</th>
                    <th>Spécialité</th>
                    <th>Département</th>
                    <th>Étudiants assignés</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($tuteurs as $t)
                    {{-- Ligne tuteur --}}
                    <tr style="cursor:pointer" onclick="toggleEtudiants({{ $t->id }})">
                        <td class="ps-3 text-muted">
                            <i class="bi bi-chevron-right" id="icon-{{ $t->id }}" style="transition:transform .2s; font-size:.75rem"></i>
                        </td>
                        <td>
                            <div class="fw-600" style="font-size:.875rem">{{ $t->user->name }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ $t->user->email }}</div>
                        </td>
                        <td style="font-size:.85rem">{{ $t->specialite ?? '—' }}</td>
                        <td style="font-size:.85rem">{{ $t->departement ?? '—' }}</td>
                        <td>
                            <span class="badge bg-primary rounded-pill">{{ $t->stages_count }}</span>
                            @if($t->stages_count > 0)
                                <span class="text-muted ms-1" style="font-size:.75rem">étudiant(s)</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1" onclick="event.stopPropagation()">
                                <button class="btn btn-sm btn-outline-success"
                                        data-bs-toggle="modal" data-bs-target="#modalAffecter"
                                        onclick="setTuteur({{ $t->id }}, '{{ $t->user->name }}')"
                                        title="Affecter un étudiant">
                                    <i class="bi bi-person-plus"></i>
                                </button>
                                <form action="{{ route('admin.users.destroy', $t->user) }}" method="POST"
                                      onsubmit="return confirm('Supprimer ce tuteur ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- Ligne étudiants (masquée par défaut) --}}
                    <tr id="etudiants-{{ $t->id }}" style="display:none; background:#F8FAFC">
                        <td colspan="6" class="py-0 px-0">
                            @if($t->stages->isEmpty())
                                <div class="text-center text-muted py-3" style="font-size:.82rem">
                                    <i class="bi bi-inbox me-2"></i>Aucun étudiant assigné à ce tuteur
                                </div>
                            @else
                            <table class="table table-sm mb-0" style="font-size:.82rem">
                                <thead style="background:#EFF6FF">
                                    <tr>
                                        <th class="ps-5 py-2">Étudiant</th>
                                        <th>N° Étudiant</th>
                                        <th>Entreprise</th>
                                        <th>Sujet</th>
                                        <th>Période</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($t->stages as $stage)
                                <tr>
                                    <td class="ps-5">
                                        <div class="fw-600">{{ $stage->etudiant->user->name }}</div>
                                        <div class="text-muted" style="font-size:.72rem">{{ $stage->etudiant->filiere }} — {{ $stage->etudiant->niveau }}</div>
                                    </td>
                                    <td class="text-muted">{{ $stage->etudiant->numero_etudiant }}</td>
                                    <td>{{ $stage->entreprise->nom }}</td>
                                    <td style="max-width:150px"><div class="text-truncate">{{ $stage->sujet }}</div></td>
                                    <td style="white-space:nowrap">
                                        {{ $stage->date_debut->format('d/m/Y') }}<br>
                                        <span class="text-muted">→ {{ $stage->date_fin->format('d/m/Y') }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $stage->getBadgeClass() }}">
                                            {{ ucfirst(str_replace('_',' ',$stage->statut)) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                            @endif
                        </td>
                    </tr>

                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-person-badge fs-3 d-block mb-2"></i>Aucun tuteur enregistré
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tuteurs->hasPages())<div class="card-footer">{{ $tuteurs->links() }}</div>@endif
</div>

{{-- Modal Affecter un étudiant --}}
<div class="modal fade" id="modalAffecter" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Affecter un étudiant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.stages.affecter') }}" method="POST">
                @csrf
                <input type="hidden" name="tuteur_id" id="input-tuteur-id">
                <div class="modal-body">
                    <p class="text-muted mb-3" style="font-size:.85rem">
                        Tuteur : <strong id="label-tuteur-nom"></strong>
                    </p>

                    @if($stagesSanstuteur->isEmpty())
                        <div class="alert alert-info" style="font-size:.82rem">
                            <i class="bi bi-info-circle me-2"></i>
                            Tous les stages ont déjà un tuteur assigné.
                        </div>
                    @else
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Stage à affecter *</label>
                        <select name="stage_id" class="form-control" required>
                            <option value="">-- Sélectionner un stage --</option>
                            @foreach($stagesSanstuteur as $stage)
                            <option value="{{ $stage->id }}">
                                {{ $stage->etudiant->user->name }} — {{ $stage->entreprise->nom }} ({{ $stage->sujet }})
                            </option>
                            @endforeach
                        </select>
                        <div class="form-text">Seuls les stages sans tuteur sont affichés.</div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    @if($stagesSanstuteur->isNotEmpty())
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Affecter</button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleEtudiants(id) {
    const row  = document.getElementById('etudiants-' + id);
    const icon = document.getElementById('icon-' + id);
    const open = row.style.display === 'none';
    row.style.display  = open ? 'table-row' : 'none';
    icon.style.transform = open ? 'rotate(90deg)' : 'rotate(0deg)';
}
function setTuteur(id, nom) {
    document.getElementById('input-tuteur-id').value = id;
    document.getElementById('label-tuteur-nom').textContent = nom;
}
</script>
@endpush
