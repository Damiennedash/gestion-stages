{{-- resources/views/layouts/partials/nav-etudiant.blade.php --}}
<div class="nav-section">Mon espace</div>
<a href="{{ route('etudiant.dashboard') }}" class="nav-link {{ request()->routeIs('etudiant.dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid"></i> Tableau de bord
</a>
<a href="{{ route('etudiant.offres') }}" class="nav-link {{ request()->routeIs('etudiant.offres*') ? 'active' : '' }}">
    <i class="bi bi-search"></i> Offres de stage
</a>
<a href="{{ route('etudiant.candidatures') }}" class="nav-link {{ request()->routeIs('etudiant.candidatures*') ? 'active' : '' }}">
    <i class="bi bi-send"></i> Mes candidatures
</a>
<a href="{{ route('etudiant.rapports') }}" class="nav-link {{ request()->routeIs('etudiant.rapports*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-text"></i> Mes rapports
</a>
<a href="{{ route('etudiant.chat') }}" class="nav-link {{ request()->routeIs('etudiant.chat*') ? 'active' : '' }}">
    <i class="bi bi-chat-dots-fill"></i> Mon tuteur & Chat
    @php
        $nbMsgNonLus = auth()->check()
            ? \App\Models\Message::where('receiver_id', auth()->id())->where('lu', false)->count()
            : 0;
    @endphp
    @if($nbMsgNonLus > 0)<span class="badge-notif">{{ $nbMsgNonLus }}</span>@endif
</a>
<div class="nav-section">Compte</div>
<a href="{{ route('etudiant.profil') }}" class="nav-link {{ request()->routeIs('etudiant.profil*') ? 'active' : '' }}">
    <i class="bi bi-person-circle"></i> Mon profil
</a>
