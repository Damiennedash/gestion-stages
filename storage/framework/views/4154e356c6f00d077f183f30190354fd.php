<?php $__env->startSection('title', 'Candidatures'); ?>
<?php $__env->startSection('page-title', 'Candidatures reçues'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Candidat</th>
                    <th>Offre</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Entretien</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $candidatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3">
                            <div class="fw-500" style="font-size:.875rem"><?php echo e($c->etudiant->user->name); ?></div>
                            <div class="text-muted" style="font-size:.75rem"><?php echo e($c->etudiant->filiere); ?> · <?php echo e($c->etudiant->niveau); ?></div>
                        </td>
                        <td style="font-size:.85rem"><?php echo e($c->offre->titre); ?></td>
                        <td style="font-size:.82rem"><?php echo e($c->date_postulation->format('d/m/Y')); ?></td>
                        <td>
                            <span class="badge bg-<?php echo e($c->getBadgeClass()); ?>"><?php echo e(ucfirst(str_replace('_',' ',$c->statut))); ?></span>
                        </td>
                        <td style="font-size:.78rem">
                            <?php if($c->date_entretien): ?>
                                <div class="fw-500 text-success"><i class="bi bi-calendar-check me-1"></i><?php echo e($c->date_entretien->format('d/m/Y H:i')); ?></div>
                                <div class="text-muted"><?php echo e($c->lieu_entretien); ?></div>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="<?php echo e(route('entreprise.candidatures.show', $c)); ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <?php if($c->statut === 'en_attente'): ?>
                                    <button class="btn btn-sm btn-outline-success" title="Accepter & programmer entretien"
                                            data-bs-toggle="modal" data-bs-target="#modalAccepter"
                                            onclick="setCandidat(<?php echo e($c->id); ?>, '<?php echo e(addslashes($c->etudiant->user->name)); ?>', '<?php echo e(addslashes($c->offre->titre)); ?>')">
                                        <i class="bi bi-calendar-plus"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Refuser"
                                            data-bs-toggle="modal" data-bs-target="#modalRefuser"
                                            onclick="setRefus(<?php echo e($c->id); ?>, '<?php echo e(addslashes($c->etudiant->user->name)); ?>')">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                <?php endif; ?>

                                <?php if($c->statut === 'acceptee'): ?>
                                    <form action="<?php echo e(route('entreprise.candidatures.selectionner', $c)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-success"
                                                onclick="return confirm('Sélectionner <?php echo e(addslashes($c->etudiant->user->name)); ?> ? L\'offre sera fermée pour tous les autres candidats.')">
                                            <i class="bi bi-person-check me-1"></i>Sélectionner
                                        </button>
                                    </form>
                                    <button class="btn btn-sm btn-outline-danger" title="Refuser"
                                            data-bs-toggle="modal" data-bs-target="#modalRefuser"
                                            onclick="setRefus(<?php echo e($c->id); ?>, '<?php echo e(addslashes($c->etudiant->user->name)); ?>')">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>Aucune candidature reçue
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($candidatures->hasPages()): ?><div class="card-footer"><?php echo e($candidatures->withQueryString()->links()); ?></div><?php endif; ?>
</div>


<div class="modal fade" id="modalAccepter" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-calendar-plus me-2 text-success"></i>Accepter & programmer l'entretien</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-accepter" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="alert alert-success py-2 mb-3" style="font-size:.82rem">
                        <i class="bi bi-person-check me-1"></i>
                        Candidat : <strong id="label-candidat-nom"></strong><br>
                        Offre : <strong id="label-offre-titre"></strong>
                    </div>
                    <p class="text-muted mb-3" style="font-size:.82rem">
                        L'étudiant recevra une notification avec les détails de l'entretien.
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Date & heure de l'entretien *</label>
                        <input type="datetime-local" name="date_entretien" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Lieu *</label>
                        <input type="text" name="lieu_entretien" class="form-control" placeholder="Ex: Siège social, Lomé — Salle de réunion 2" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Lien de visioconférence <span class="text-muted fw-400">(optionnel)</span></label>
                        <input type="url" name="lien_entretien" class="form-control" placeholder="https://meet.google.com/...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-send me-1"></i>Accepter & envoyer la convocation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalRefuser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="bi bi-x-circle me-2"></i>Refuser la candidature</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-refuser" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <p style="font-size:.85rem">Vous allez refuser la candidature de <strong id="label-refus-nom"></strong>.</p>
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Motif du refus <span class="text-muted fw-400">(optionnel)</span></label>
                        <textarea name="motif" class="form-control" rows="3" placeholder="Ex: Profil ne correspond pas aux critères..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-x-circle me-1"></i>Confirmer le refus</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function setCandidat(id, nom, offre) {
    document.getElementById('form-accepter').action = '/entreprise/candidatures/' + id + '/accepter';
    document.getElementById('label-candidat-nom').textContent = nom;
    document.getElementById('label-offre-titre').textContent = offre;
    // Pré-remplir avec la date de demain à 9h
    const demain = new Date(); demain.setDate(demain.getDate()+1); demain.setHours(9,0,0,0);
    const fmt = d => d.toISOString().slice(0,16);
    document.querySelector('#form-accepter [name=date_entretien]').value = fmt(demain);
}
function setRefus(id, nom) {
    document.getElementById('form-refuser').action = '/entreprise/candidatures/' + id + '/refuser';
    document.getElementById('label-refus-nom').textContent = nom;
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/entreprise/candidatures/index.blade.php ENDPATH**/ ?>