{{-- resources/views/admin/tuteurs/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Tuteurs')
@section('page-title', 'Gestion des tuteurs')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.tuteurs.create') }}" class="btn btn-primary">
        <i class="bi bi-person-badge me-2"></i>Nouveau tuteur
    </a>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Tuteur</th>
                    <th>Spécialité</th>
                    <th>Département</th>
                    <th>Bureau</th>
                    <th>Stages en cours</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($tuteurs as $t)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-500" style="font-size:.875rem">{{ $t->user->name }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ $t->user->email }}</div>
                        </td>
                        <td style="font-size:.85rem">{{ $t->specialite ?? '—' }}</td>
                        <td style="font-size:.85rem">{{ $t->departement ?? '—' }}</td>
                        <td style="font-size:.85rem">{{ $t->bureau ?? '—' }}</td>
                        <td><span class="badge bg-primary rounded-pill">{{ $t->stages_count }}</span></td>
                        <td>
                            <form action="{{ route('admin.users.destroy', $t->user) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce tuteur ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">Aucun tuteur enregistré</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tuteurs->hasPages())<div class="card-footer">{{ $tuteurs->links() }}</div>@endif
</div>
@endsection
