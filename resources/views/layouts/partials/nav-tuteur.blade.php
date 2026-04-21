{{-- resources/views/layouts/partials/nav-tuteur.blade.php --}}
<div class="nav-section">Mon espace</div>
<a href="{{ route('tuteur.dashboard') }}" class="nav-link {{ request()->routeIs('tuteur.dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid"></i> Tableau de bord
</a>
<a href="{{ route('tuteur.visites') }}" class="nav-link {{ request()->routeIs('tuteur.visites*') ? 'active' : '' }}">
    <i class="bi bi-calendar3"></i> Planning visites
</a>
<a href="{{ route('tuteur.rapports') }}" class="nav-link {{ request()->routeIs('tuteur.rapports*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-check"></i> Rapports à évaluer
    @php
        $nbRapTuteur = \App\Models\Rapport::whereHas('stage', fn($q) => $q->where('tuteur_id', auth()->user()->tuteur?->id))
                        ->where('statut','soumis')->count();
    @endphp
    @if($nbRapTuteur > 0)<span class="badge-notif">{{ $nbRapTuteur }}</span>@endif
</a>
