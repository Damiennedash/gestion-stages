{{-- resources/views/layouts/partials/nav-entreprise.blade.php --}}
<div class="nav-section">Mon espace</div>
<a href="{{ route('entreprise.dashboard') }}" class="nav-link {{ request()->routeIs('entreprise.dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid"></i> Tableau de bord
</a>
<a href="{{ route('entreprise.offres') }}" class="nav-link {{ request()->routeIs('entreprise.offres*') ? 'active' : '' }}">
    <i class="bi bi-briefcase"></i> Mes offres
</a>
<a href="{{ route('entreprise.candidatures') }}" class="nav-link {{ request()->routeIs('entreprise.candidatures*') ? 'active' : '' }}">
    <i class="bi bi-inbox"></i> Candidatures
    @php
        $nbCand = \App\Models\Candidature::whereHas('offre', fn($q) => $q->where('entreprise_id', auth()->user()->entreprise?->id))
                    ->where('statut','en_attente')->count();
    @endphp
    @if($nbCand > 0)<span class="badge-notif">{{ $nbCand }}</span>@endif
</a>
