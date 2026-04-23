
<div class="nav-section">Mon espace</div>
<a href="<?php echo e(route('tuteur.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('tuteur.dashboard') ? 'active' : ''); ?>">
    <i class="bi bi-grid"></i> Tableau de bord
</a>
<a href="<?php echo e(route('tuteur.etudiants')); ?>" class="nav-link <?php echo e(request()->routeIs('tuteur.etudiants*') ? 'active' : ''); ?>">
    <i class="bi bi-people-fill"></i> Mes étudiants
    <?php $nbEtudiants = auth()->user()->tuteur?->stages()->count() ?? 0; ?>
    <?php if($nbEtudiants > 0): ?><span class="badge-notif"><?php echo e($nbEtudiants); ?></span><?php endif; ?>
</a>
<a href="<?php echo e(route('tuteur.visites')); ?>" class="nav-link <?php echo e(request()->routeIs('tuteur.visites*') ? 'active' : ''); ?>">
    <i class="bi bi-calendar3"></i> Planning visites
</a>
<a href="<?php echo e(route('tuteur.rapports')); ?>" class="nav-link <?php echo e(request()->routeIs('tuteur.rapports*') ? 'active' : ''); ?>">
    <i class="bi bi-file-earmark-check"></i> Rapports à évaluer
    <?php
        $nbRapTuteur = \App\Models\Rapport::whereHas('stage', fn($q) => $q->where('tuteur_id', auth()->user()->tuteur?->id))
                        ->where('statut','soumis')->count();
    ?>
    <?php if($nbRapTuteur > 0): ?><span class="badge-notif"><?php echo e($nbRapTuteur); ?></span><?php endif; ?>
</a>
<?php /**PATH C:\gestion-stages\resources\views/layouts/partials/nav-tuteur.blade.php ENDPATH**/ ?>