{{-- resources/views/pdf/fiche_suivi.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: DejaVu Sans, sans-serif; color: #1E293B; font-size: 12px; }
    .page { padding: 30px 40px; }
    .header { border-bottom: 3px solid #1B4FD8; padding-bottom: 16px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-end; }
    .school-name { font-size: 16px; font-weight: bold; color: #1B4FD8; }
    .doc-title { text-align: center; margin: 16px 0; }
    .doc-title h1 { font-size: 18px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }
    .divider { width: 50px; height: 3px; background: #F59E0B; margin: 10px auto; }
    table { width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 11px; }
    th { background: #1B4FD8; color: #fff; padding: 8px 10px; text-align: left; font-size: 11px; }
    td { padding: 8px 10px; border-bottom: 1px solid #E2E8F0; }
    tr:nth-child(even) td { background: #F8FAFC; }
    .section-title { font-weight: bold; font-size: 13px; margin: 20px 0 8px; color: #1B4FD8; border-left: 4px solid #1B4FD8; padding-left: 10px; }
    .info-box { background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px; border-radius: 6px; margin: 12px 0; }
    .info-grid { display: flex; flex-wrap: wrap; gap: 6px; }
    .info-item { flex: 1; min-width: 45%; }
    .info-label { color: #64748B; font-size: 10px; margin-bottom: 2px; }
    .info-value { font-weight: bold; font-size: 11px; }
    .progress-bar-bg { background: #E2E8F0; border-radius: 999px; height: 10px; margin-top: 4px; }
    .progress-bar-fill { background: #1B4FD8; border-radius: 999px; height: 10px; }
    .footer { margin-top: 30px; border-top: 1px solid #E2E8F0; padding-top: 10px; text-align: center; font-size: 9px; color: #94A3B8; }
    .badge-success { background: #D1FAE5; color: #065F46; padding: 2px 8px; border-radius: 4px; font-size: 10px; }
    .badge-warning { background: #FEF3C7; color: #92400E; padding: 2px 8px; border-radius: 4px; font-size: 10px; }
    .badge-primary { background: #DBEAFE; color: #1E40AF; padding: 2px 8px; border-radius: 4px; font-size: 10px; }
</style>
</head>
<body>
<div class="page">
    <div class="header">
        <div>
            <div class="school-name">🎓 StagesPro</div>
            <div style="font-size:10px; color:#64748B">Fiche de suivi pédagogique</div>
        </div>
        <div style="text-align:right; font-size:10px; color:#94A3B8">
            Réf : FS-{{ str_pad($stage->id, 5, '0', STR_PAD_LEFT) }}<br>
            Généré le {{ now()->format('d/m/Y') }}
        </div>
    </div>

    <div class="doc-title">
        <h1>Fiche de Suivi de Stage</h1>
        <div class="divider"></div>
    </div>

    {{-- Informations générales --}}
    <div class="section-title">Informations générales</div>
    <div class="info-box">
        <div class="info-grid">
            <div class="info-item"><div class="info-label">Étudiant</div><div class="info-value">{{ $stage->etudiant->user->name }}</div></div>
            <div class="info-item"><div class="info-label">N° Étudiant</div><div class="info-value">{{ $stage->etudiant->numero_etudiant }}</div></div>
            <div class="info-item"><div class="info-label">Filière / Niveau</div><div class="info-value">{{ $stage->etudiant->filiere }} — {{ $stage->etudiant->niveau }}</div></div>
            <div class="info-item"><div class="info-label">Entreprise</div><div class="info-value">{{ $stage->entreprise->nom }}</div></div>
            <div class="info-item"><div class="info-label">Tuteur pédagogique</div><div class="info-value">{{ $stage->tuteur?->user->name ?? 'Non assigné' }}</div></div>
            <div class="info-item"><div class="info-label">Sujet</div><div class="info-value">{{ $stage->sujet }}</div></div>
            <div class="info-item"><div class="info-label">Date début</div><div class="info-value">{{ $stage->date_debut->format('d/m/Y') }}</div></div>
            <div class="info-item"><div class="info-label">Date fin</div><div class="info-value">{{ $stage->date_fin->format('d/m/Y') }}</div></div>
        </div>
        <div style="margin-top:10px;">
            <div class="info-label">Avancement du stage ({{ $stage->getProgressionPercent() }}%)</div>
            <div class="progress-bar-bg"><div class="progress-bar-fill" style="width:{{ $stage->getProgressionPercent() }}%"></div></div>
        </div>
    </div>

    {{-- Visites --}}
    <div class="section-title">Planning des visites</div>
    @if($stage->visites->count())
    <table>
        <thead><tr>
            <th>Date</th><th>Lieu</th><th>Objectif</th><th>Statut</th><th>Commentaire</th>
        </tr></thead>
        <tbody>
            @foreach($stage->visites->sortBy('date_visite') as $v)
            <tr>
                <td>{{ $v->date_visite->format('d/m/Y H:i') }}</td>
                <td>{{ $v->lieu ?? '—' }}</td>
                <td>{{ $v->objectif ?? '—' }}</td>
                <td>
                    @if($v->statut === 'effectuee')<span class="badge-success">Effectuée</span>
                    @elseif($v->statut === 'planifiee')<span class="badge-primary">Planifiée</span>
                    @else<span class="badge-warning">Annulée</span>@endif
                </td>
                <td>{{ $v->commentaire ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="color:#64748B; font-size:11px; margin:8px 0;">Aucune visite enregistrée.</p>
    @endif

    {{-- Rapports --}}
    <div class="section-title">Rapports de stage</div>
    @if($stage->rapports->count())
    <table>
        <thead><tr>
            <th>Titre</th><th>Date soumission</th><th>Statut</th>
        </tr></thead>
        <tbody>
            @foreach($stage->rapports as $r)
            <tr>
                <td>{{ $r->titre }}</td>
                <td>{{ $r->date_soumission->format('d/m/Y') }}</td>
                <td>{{ $r->getLibelleStatut() }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="color:#64748B; font-size:11px; margin:8px 0;">Aucun rapport soumis.</p>
    @endif

    <div class="footer">
        Document généré automatiquement le {{ now()->format('d/m/Y à H:i') }} — StagesPro · Lomé, Togo
    </div>
</div>
</body>
</html>
