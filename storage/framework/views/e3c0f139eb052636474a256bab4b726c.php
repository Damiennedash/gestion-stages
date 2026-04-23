
<div class="nav-section">Mon espace</div>
<a href="<?php echo e(route('etudiant.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('etudiant.dashboard') ? 'active' : ''); ?>">
    <i class="bi bi-grid"></i> Tableau de bord
</a>
<a href="<?php echo e(route('etudiant.offres')); ?>" class="nav-link <?php echo e(request()->routeIs('etudiant.offres*') ? 'active' : ''); ?>">
    <i class="bi bi-search"></i> Offres de stage
</a>
<a href="<?php echo e(route('etudiant.candidatures')); ?>" class="nav-link <?php echo e(request()->routeIs('etudiant.candidatures*') ? 'active' : ''); ?>">
    <i class="bi bi-send"></i> Mes candidatures
</a>
<a href="<?php echo e(route('etudiant.rapports')); ?>" class="nav-link <?php echo e(request()->routeIs('etudiant.rapports*') ? 'active' : ''); ?>">
    <i class="bi bi-file-earmark-text"></i> Mes rapports
</a>
<a href="<?php echo e(route('etudiant.chat')); ?>" class="nav-link <?php echo e(request()->routeIs('etudiant.chat*') ? 'active' : ''); ?>">
    <i class="bi bi-chat-dots-fill"></i> Mon tuteur & Chat
    <?php
        $nbMsgNonLus = auth()->check()
            ? \App\Models\Message::where('receiver_id', auth()->id())->where('lu', false)->count()
            : 0;
    ?>
    <?php if($nbMsgNonLus > 0): ?><span class="badge-notif"><?php echo e($nbMsgNonLus); ?></span><?php endif; ?>
</a>
<div class="nav-section">Compte</div>
<a href="<?php echo e(route('etudiant.profil')); ?>" class="nav-link <?php echo e(request()->routeIs('etudiant.profil*') ? 'active' : ''); ?>">
    <i class="bi bi-person-circle"></i> Mon profil
</a>
<?php /**PATH C:\gestion-stages\resources\views/layouts/partials/nav-etudiant.blade.php ENDPATH**/ ?>