
<div class="nav-section">Mon espace</div>
<a href="<?php echo e(route('entreprise.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('entreprise.dashboard') ? 'active' : ''); ?>">
    <i class="bi bi-grid"></i> Tableau de bord
</a>
<a href="<?php echo e(route('entreprise.offres')); ?>" class="nav-link <?php echo e(request()->routeIs('entreprise.offres*') ? 'active' : ''); ?>">
    <i class="bi bi-briefcase"></i> Mes offres
</a>
<a href="<?php echo e(route('entreprise.candidatures')); ?>" class="nav-link <?php echo e(request()->routeIs('entreprise.candidatures*') ? 'active' : ''); ?>">
    <i class="bi bi-inbox"></i> Candidatures
    <?php
        $nbCand = \App\Models\Candidature::whereHas('offre', fn($q) => $q->where('entreprise_id', auth()->user()->entreprise?->id))
                    ->where('statut','en_attente')->count();
    ?>
    <?php if($nbCand > 0): ?><span class="badge-notif"><?php echo e($nbCand); ?></span><?php endif; ?>
</a>
<?php /**PATH C:\gestion-stages\resources\views/layouts/partials/nav-entreprise.blade.php ENDPATH**/ ?>