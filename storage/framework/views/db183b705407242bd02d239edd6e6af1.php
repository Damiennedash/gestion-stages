
<div class="nav-section">Principal</div>
<a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
    <i class="bi bi-grid"></i> Tableau de bord
</a>

<div class="nav-section">Utilisateurs</div>
<a href="<?php echo e(route('admin.etudiants')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.etudiants*') ? 'active' : ''); ?>">
    <i class="bi bi-people"></i> Étudiants
</a>
<a href="<?php echo e(route('admin.tuteurs')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.tuteurs*') ? 'active' : ''); ?>">
    <i class="bi bi-person-badge"></i> Tuteurs
</a>
<a href="<?php echo e(route('admin.entreprises')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.entreprises*') ? 'active' : ''); ?>">
    <i class="bi bi-building"></i> Entreprises
    <?php $nbNonVerif = \App\Models\Entreprise::where('verified', false)->count(); ?>
    <?php if($nbNonVerif > 0): ?><span class="badge-notif"><?php echo e($nbNonVerif); ?></span><?php endif; ?>
</a>

<div class="nav-section">Stages</div>
<a href="<?php echo e(route('admin.stages')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.stages*') ? 'active' : ''); ?>">
    <i class="bi bi-briefcase"></i> Stages
</a>
<a href="<?php echo e(route('admin.rapports')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.rapports*') ? 'active' : ''); ?>">
    <i class="bi bi-file-earmark-text"></i> Rapports
    <?php $nbRap = \App\Models\Rapport::whereIn('statut', ['soumis','valide_tuteur'])->count(); ?>
    <?php if($nbRap > 0): ?><span class="badge-notif"><?php echo e($nbRap); ?></span><?php endif; ?>
</a>
<?php /**PATH C:\gestion-stages\resources\views/layouts/partials/nav-admin.blade.php ENDPATH**/ ?>