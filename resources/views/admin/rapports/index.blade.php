{{-- resources/views/admin/rapports/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Gestion des Rapports')
@section('page-title', 'Gestion des rapports')

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form class="d-flex gap-2">
            <select name="statut" class="form-select form-select-sm" style="max-width:200px">
                <option value="">Tous les statuts</option>
                @foreach(['soumis','en_revision','valide_tuteur','refuse_tuteur','valide_final','refuse_final'] as $s)
                <option value="{{ $s }}" {{ request('statut')==$s?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-primary">Filtrer</button>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Rapport</th>
                    <th>Étudiant</th>
                    <th>Entreprise</th>
                    <th>Note tuteur</th>
                    <th>Soumis le</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($rapports as $r)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-500" style="font-size:.875rem">{{ $r->titre }}</div>
                            @if($r->fichier_path)
                            <a href="{{ asset('storage/'.$r->fichier_path) }}" target="_blank" style="font-size:.75rem; color:#64748B">
                                <i class="bi bi-file-earmark-pdf me-1 text-danger"></i>Voir le fichier
                            </a>
                            @endif
                        </td>
                        <td style="font-size:.85rem">{{ $r->etudiant->user->name }}</td>
                        <td style="font-size:.82rem">{{ $r->stage->entreprise->nom }}</td>
                        <td>
                            @if($r->note !== null)
                                <span class="badge bg-primary">{{ number_format($r->note,1) }}/20</span>
                                <div style="font-size:.72rem; color:#64748B">{{ $r->mention }}</div>
                            @else
                                <span class="text-muted" style="font-size:.78rem">—</span>
                            @endif
                        </td>
                        <td style="font-size:.82rem">{{ $r->date_soumission->format('d/m/Y') }}</td>
                        <td><span class="badge bg-{{ $r->getBadgeClass() }}">{{ $r->getLibelleStatut() }}</span></td>
                        <td>
                            <a href="{{ route('admin.rapports.show', $r) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye me-1"></i>Voir
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">Aucun rapport trouvé</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($rapports->hasPages())<div class="card-footer">{{ $rapports->links() }}</div>@endif
</div>
@endsection
