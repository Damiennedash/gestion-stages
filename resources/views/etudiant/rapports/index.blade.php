{{-- resources/views/etudiant/rapports/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Mes Rapports')
@section('page-title', 'Mes rapports de stage')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('etudiant.rapports.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Déposer un rapport
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        @forelse($rapports as $rapport)
        <div class="d-flex align-items-center gap-3 p-3 border-bottom">
            <div style="font-size:2rem; color:#EF4444;"><i class="bi bi-file-earmark-pdf-fill"></i></div>
            <div class="flex-grow-1">
                <div class="fw-600" style="font-size:.9rem">{{ $rapport->titre }}</div>
                <div class="text-muted" style="font-size:.78rem">
                    Stage : {{ $rapport->stage->sujet }}
                    &nbsp;·&nbsp; Soumis le {{ $rapport->date_soumission->format('d/m/Y') }}
                </div>
                @if($rapport->commentaire_tuteur)
                <div class="mt-1 p-2 rounded" style="background:#F0FDF4; border-left:3px solid #10B981; font-size:.78rem">
                    <strong>Commentaire tuteur :</strong> {{ $rapport->commentaire_tuteur }}
                </div>
                @endif
                @if($rapport->commentaire_admin)
                <div class="mt-1 p-2 rounded" style="background:#EFF6FF; border-left:3px solid #1B4FD8; font-size:.78rem">
                    <strong>Commentaire admin :</strong> {{ $rapport->commentaire_admin }}
                </div>
                @endif
            </div>
            <div class="d-flex flex-column align-items-end gap-1">
                <span class="badge bg-{{ $rapport->getBadgeClass() }}">{{ $rapport->getLibelleStatut() }}</span>
                <div class="d-flex gap-1 mt-1">
                    @if($rapport->fichier_path)
                    <a href="{{ asset('storage/'.$rapport->fichier_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Télécharger">
                        <i class="bi bi-download"></i>
                    </a>
                    @endif
                    @if(in_array($rapport->statut, ['soumis','refuse_tuteur','refuse_final']))
                    <a href="{{ route('etudiant.rapports.edit', $rapport) }}" class="btn btn-sm btn-outline-primary" title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <i class="bi bi-file-earmark-text text-muted" style="font-size:3rem"></i>
            <p class="mt-3 text-muted">Aucun rapport déposé. Commencez par déposer votre premier rapport.</p>
            <a href="{{ route('etudiant.rapports.create') }}" class="btn btn-primary">Déposer un rapport</a>
        </div>
        @endforelse
    </div>
</div>
@endsection


{{-- resources/views/etudiant/rapports/create.blade.php --}}
{{-- NOTE : utilisé aussi pour create --}}
