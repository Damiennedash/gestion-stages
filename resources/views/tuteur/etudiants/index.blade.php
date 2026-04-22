{{-- resources/views/tuteur/etudiants/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Mes étudiants')
@section('page-title', 'Mes étudiants')

@section('content')

{{-- Stats rapides --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#EFF6FF; color:#1B4FD8"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="stat-val">{{ $stages->count() }}</div>
                <div class="stat-label">Total étudiants</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#F0FDF4; color:#10B981"><i class="bi bi-play-circle-fill"></i></div>
            <div>
                <div class="stat-val">{{ $stages->where('statut','en_cours')->count() }}</div>
                <div class="stat-label">En cours</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#FFF7ED; color:#F59E0B"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="stat-val">{{ $stages->whereIn('statut',['termine','valide'])->count() }}</div>
                <div class="stat-label">Terminés</div>
            </div>
        </div>
    </div>
</div>

{{-- Liste --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-people me-2"></i>Liste de mes étudiants</span>
        <span class="badge bg-primary rounded-pill">{{ $stages->count() }}</span>
    </div>
    <div class="card-body p-0">
        @forelse($stages as $stage)
        <div class="p-3 border-bottom" style="transition:background .15s" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background=''">
            <div class="row align-items-center g-3">
                {{-- Avatar + nom --}}
                <div class="col-md-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:44px; height:44px; border-radius:50%; background:#EFF6FF; color:#1B4FD8; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:1.1rem; flex-shrink:0">
                            {{ strtoupper(substr($stage->etudiant->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-600" style="font-size:.875rem">{{ $stage->etudiant->user->name }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ $stage->etudiant->numero_etudiant }}</div>
                            <div class="text-muted" style="font-size:.72rem">{{ $stage->etudiant->filiere }} — {{ $stage->etudiant->niveau }}</div>
                        </div>
                    </div>
                </div>

                {{-- Entreprise + sujet --}}
                <div class="col-md-3">
                    <div style="font-size:.78rem; color:#64748B; text-transform:uppercase; letter-spacing:.04em; font-weight:600">Entreprise</div>
                    <div style="font-size:.875rem; font-weight:500">{{ $stage->entreprise->nom }}</div>
                    <div class="text-muted text-truncate" style="font-size:.78rem; max-width:180px">{{ $stage->sujet }}</div>
                </div>

                {{-- Période + progression --}}
                <div class="col-md-3">
                    <div style="font-size:.78rem; color:#64748B; text-transform:uppercase; letter-spacing:.04em; font-weight:600">Période</div>
                    <div style="font-size:.82rem">{{ $stage->date_debut->format('d/m/Y') }} → {{ $stage->date_fin->format('d/m/Y') }}</div>
                    @if($stage->statut === 'en_cours')
                    <div class="mt-1">
                        <div class="d-flex justify-content-between mb-1">
                            <span style="font-size:.72rem; color:#64748B">Progression</span>
                            <span style="font-size:.72rem; font-weight:600; color:#1B4FD8">{{ $stage->getProgressionPercent() }}%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width:{{ $stage->getProgressionPercent() }}%"></div>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Statut + actions --}}
                <div class="col-md-3 text-md-end">
                    <span class="badge bg-{{ $stage->getBadgeClass() }} mb-2">{{ ucfirst(str_replace('_',' ',$stage->statut)) }}</span>
                    <div class="d-flex gap-2 justify-content-md-end">
                        @php
                            $nbRapports = $stage->rapports()->whereIn('statut',['soumis'])->count();
                        @endphp
                        <a href="{{ route('tuteur.chat', $stage) }}" class="btn btn-sm btn-outline-primary position-relative" title="Chat">
                            <i class="bi bi-chat-dots"></i> Chat
                            @php $nbMsgs = \App\Models\Message::where('stage_id',$stage->id)->where('receiver_id',auth()->id())->where('lu',false)->count(); @endphp
                            @if($nbMsgs > 0)<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem">{{ $nbMsgs }}</span>@endif
                        </a>
                        <a href="{{ route('tuteur.rapports') }}" class="btn btn-sm btn-outline-secondary position-relative" title="Rapports">
                            <i class="bi bi-file-earmark-text"></i>
                            @if($nbRapports > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem">{{ $nbRapports }}</span>
                            @endif
                        </a>
                        <a href="{{ route('tuteur.visites.create') }}" class="btn btn-sm btn-outline-secondary" title="Planifier une visite">
                            <i class="bi bi-calendar-plus"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5 text-muted">
            <i class="bi bi-people fs-2 d-block mb-2"></i>
            Aucun étudiant ne vous est assigné pour l'instant.
        </div>
        @endforelse
    </div>
</div>
@endsection
