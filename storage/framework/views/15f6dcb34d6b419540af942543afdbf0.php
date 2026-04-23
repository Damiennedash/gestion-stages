<?php $__env->startSection('title', 'Mes étudiants'); ?>
<?php $__env->startSection('page-title', 'Mes étudiants'); ?>

<?php $__env->startSection('content'); ?>


<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#EFF6FF; color:#1B4FD8"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="stat-val"><?php echo e($stages->count()); ?></div>
                <div class="stat-label">Total étudiants</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#F0FDF4; color:#10B981"><i class="bi bi-play-circle-fill"></i></div>
            <div>
                <div class="stat-val"><?php echo e($stages->where('statut','en_cours')->count()); ?></div>
                <div class="stat-label">En cours</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#FFF7ED; color:#F59E0B"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="stat-val"><?php echo e($stages->whereIn('statut',['termine','valide'])->count()); ?></div>
                <div class="stat-label">Terminés</div>
            </div>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-people me-2"></i>Liste de mes étudiants</span>
        <span class="badge bg-primary rounded-pill"><?php echo e($stages->count()); ?></span>
    </div>
    <div class="card-body p-0">
        <?php $__empty_1 = true; $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="p-3 border-bottom" style="transition:background .15s" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background=''">
            <div class="row align-items-center g-3">
                
                <div class="col-md-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:44px; height:44px; border-radius:50%; background:#EFF6FF; color:#1B4FD8; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:1.1rem; flex-shrink:0">
                            <?php echo e(strtoupper(substr($stage->etudiant->user->name, 0, 1))); ?>

                        </div>
                        <div>
                            <div class="fw-600" style="font-size:.875rem"><?php echo e($stage->etudiant->user->name); ?></div>
                            <div class="text-muted" style="font-size:.75rem"><?php echo e($stage->etudiant->numero_etudiant); ?></div>
                            <div class="text-muted" style="font-size:.72rem"><?php echo e($stage->etudiant->filiere); ?> — <?php echo e($stage->etudiant->niveau); ?></div>
                        </div>
                    </div>
                </div>

                
                <div class="col-md-3">
                    <div style="font-size:.78rem; color:#64748B; text-transform:uppercase; letter-spacing:.04em; font-weight:600">Entreprise</div>
                    <div style="font-size:.875rem; font-weight:500"><?php echo e($stage->entreprise->nom); ?></div>
                    <div class="text-muted text-truncate" style="font-size:.78rem; max-width:180px"><?php echo e($stage->sujet); ?></div>
                </div>

                
                <div class="col-md-3">
                    <div style="font-size:.78rem; color:#64748B; text-transform:uppercase; letter-spacing:.04em; font-weight:600">Période</div>
                    <div style="font-size:.82rem"><?php echo e($stage->date_debut->format('d/m/Y')); ?> → <?php echo e($stage->date_fin->format('d/m/Y')); ?></div>
                    <?php if($stage->statut === 'en_cours'): ?>
                    <div class="mt-1">
                        <div class="d-flex justify-content-between mb-1">
                            <span style="font-size:.72rem; color:#64748B">Progression</span>
                            <span style="font-size:.72rem; font-weight:600; color:#1B4FD8"><?php echo e($stage->getProgressionPercent()); ?>%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width:<?php echo e($stage->getProgressionPercent()); ?>%"></div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                
                <div class="col-md-3 text-md-end">
                    <span class="badge bg-<?php echo e($stage->getBadgeClass()); ?> mb-2"><?php echo e(ucfirst(str_replace('_',' ',$stage->statut))); ?></span>
                    <div class="d-flex gap-2 justify-content-md-end">
                        <?php
                            $nbRapports = $stage->rapports()->whereIn('statut',['soumis'])->count();
                        ?>
                        <a href="<?php echo e(route('tuteur.chat', $stage)); ?>" class="btn btn-sm btn-outline-primary position-relative" title="Chat">
                            <i class="bi bi-chat-dots"></i> Chat
                            <?php $nbMsgs = \App\Models\Message::where('stage_id',$stage->id)->where('receiver_id',auth()->id())->where('lu',false)->count(); ?>
                            <?php if($nbMsgs > 0): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem"><?php echo e($nbMsgs); ?></span><?php endif; ?>
                        </a>
                        <a href="<?php echo e(route('tuteur.rapports')); ?>" class="btn btn-sm btn-outline-secondary position-relative" title="Rapports">
                            <i class="bi bi-file-earmark-text"></i>
                            <?php if($nbRapports > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem"><?php echo e($nbRapports); ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="<?php echo e(route('tuteur.visites.create')); ?>" class="btn btn-sm btn-outline-secondary" title="Planifier une visite">
                            <i class="bi bi-calendar-plus"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-people fs-2 d-block mb-2"></i>
            Aucun étudiant ne vous est assigné pour l'instant.
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/tuteur/etudiants/index.blade.php ENDPATH**/ ?>