{{-- resources/views/layouts/partials/nav-admin.blade.php --}}
<div class="nav-section">Principal</div>
<a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid"></i> Tableau de bord
</a>

<div class="nav-section">Utilisateurs</div>
<a href="{{ route('admin.etudiants') }}" class="nav-link {{ request()->routeIs('admin.etudiants*') ? 'active' : '' }}">
    <i class="bi bi-people"></i> Étudiants
</a>
<a href="{{ route('admin.tuteurs') }}" class="nav-link {{ request()->routeIs('admin.tuteurs*') ? 'active' : '' }}">
    <i class="bi bi-person-badge"></i> Tuteurs
</a>
<a href="{{ route('admin.entreprises') }}" class="nav-link {{ request()->routeIs('admin.entreprises*') ? 'active' : '' }}">
    <i class="bi bi-building"></i> Entreprises
    @php $nbNonVerif = \App\Models\Entreprise::where('verified', false)->count(); @endphp
    @if($nbNonVerif > 0)<span class="badge-notif">{{ $nbNonVerif }}</span>@endif
</a>

<div class="nav-section">Stages</div>
<a href="{{ route('admin.stages') }}" class="nav-link {{ request()->routeIs('admin.stages*') ? 'active' : '' }}">
    <i class="bi bi-briefcase"></i> Stages
</a>
<a href="{{ route('admin.rapports') }}" class="nav-link {{ request()->routeIs('admin.rapports*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-text"></i> Rapports
    @php $nbRap = \App\Models\Rapport::whereIn('statut', ['soumis','valide_tuteur'])->count(); @endphp
    @if($nbRap > 0)<span class="badge-notif">{{ $nbRap }}</span>@endif
</a>
