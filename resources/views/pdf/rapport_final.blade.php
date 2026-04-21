{{-- resources/views/pdf/rapport_final.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { box-sizing:border-box; margin:0; padding:0; }
    body { font-family:DejaVu Sans,sans-serif; color:#1E293B; font-size:12px; }
    .page { padding:35px 45px; }
    .header { border-bottom:3px solid #1B4FD8; padding-bottom:16px; margin-bottom:24px; display:flex; justify-content:space-between; align-items:flex-end; }
    .school-name { font-size:16px; font-weight:bold; color:#1B4FD8; }
    .doc-title { text-align:center; margin:20px 0; }
    .doc-title h1 { font-size:20px; font-weight:bold; text-transform:uppercase; letter-spacing:1px; }
    .divider { width:50px; height:3px; background:#F59E0B; margin:10px auto; }
    .section-title { font-weight:bold; font-size:13px; margin:20px 0 8px; color:#1B4FD8; border-left:4px solid #1B4FD8; padding-left:10px; }
    .info-box { background:#F8FAFC; border:1px solid #E2E8F0; padding:14px; border-radius:6px; margin:12px 0; }
    .info-grid { display:flex; flex-wrap:wrap; }
    .info-item { width:50%; margin:4px 0; }
    .info-label { color:#64748B; font-size:10px; }
    .info-value { font-weight:bold; font-size:11px; }
    table { width:100%; border-collapse:collapse; margin:12px 0; font-size:11px; }
    th { background:#1B4FD8; color:#fff; padding:7px 8px; text-align:left; }
    td { padding:7px 8px; border-bottom:1px solid #E2E8F0; }
    tr:nth-child(even) td { background:#F8FAFC; }
    .signature-section { margin-top:40px; display:flex; justify-content:space-between; }
    .signature-box { text-align:center; width:180px; }
    .stamp-area { border:2px dashed #CBD5E1; border-radius:8px; width:100px; height:100px; display:flex; align-items:center; justify-content:center; color:#CBD5E1; font-size:10px; text-align:center; margin:0 auto; }
    .sig-line { border-top:1px solid #CBD5E1; margin-top:40px; padding-top:6px; font-size:10px; color:#64748B; }
    .footer { margin-top:30px; border-top:1px solid #E2E8F0; padding-top:10px; text-align:center; font-size:9px; color:#94A3B8; }
</style>
</head>
<body>
<div class="page">
    <div class="header">
        <div>
            <div class="school-name">🎓 StagesPro</div>
            <div style="font-size:10px;color:#64748B">Rapport Final de Stage</div>
        </div>
        <div style="text-align:right;font-size:10px;color:#94A3B8">
            Réf : RF-{{ str_pad($stage->id,'5','0',STR_PAD_LEFT) }}<br>
            {{ now()->format('d/m/Y') }}
        </div>
    </div>

    <div class="doc-title">
        <h1>Rapport Final de Stage</h1>
        <div class="divider"></div>
        <div style="font-size:14px;font-weight:bold;margin-top:8px">{{ $stage->sujet }}</div>
    </div>

    <div class="section-title">Informations du stagiaire</div>
    <div class="info-box">
        <div class="info-grid">
            <div class="info-item"><div class="info-label">Nom</div><div class="info-value">{{ $stage->etudiant->user->name }}</div></div>
            <div class="info-item"><div class="info-label">N° Étudiant</div><div class="info-value">{{ $stage->etudiant->numero_etudiant }}</div></div>
            <div class="info-item"><div class="info-label">Filière</div><div class="info-value">{{ $stage->etudiant->filiere }}</div></div>
            <div class="info-item"><div class="info-label">Niveau</div><div class="info-value">{{ $stage->etudiant->niveau }}</div></div>
            <div class="info-item"><div class="info-label">Tuteur</div><div class="info-value">{{ $stage->tuteur?->user->name ?? '—' }}</div></div>
            <div class="info-item"><div class="info-label">Email</div><div class="info-value">{{ $stage->etudiant->user->email }}</div></div>
        </div>
    </div>

    <div class="section-title">Informations de l'entreprise</div>
    <div class="info-box">
        <div class="info-grid">
            <div class="info-item"><div class="info-label">Entreprise</div><div class="info-value">{{ $stage->entreprise->nom }}</div></div>
            <div class="info-item"><div class="info-label">Secteur</div><div class="info-value">{{ $stage->entreprise->secteur ?? '—' }}</div></div>
            <div class="info-item"><div class="info-label">Adresse</div><div class="info-value">{{ $stage->entreprise->adresse ?? '—' }}</div></div>
            <div class="info-item"><div class="info-label">Ville</div><div class="info-value">{{ $stage->entreprise->ville ?? '—' }}</div></div>
        </div>
    </div>

    <div class="section-title">Déroulement du stage</div>
    <div class="info-box">
        <div class="info-grid">
            <div class="info-item"><div class="info-label">Date début</div><div class="info-value">{{ $stage->date_debut->format('d/m/Y') }}</div></div>
            <div class="info-item"><div class="info-label">Date fin</div><div class="info-value">{{ $stage->date_fin->format('d/m/Y') }}</div></div>
            <div class="info-item"><div class="info-label">Durée</div><div class="info-value">{{ $stage->getDureeJours() }} jours</div></div>
            <div class="info-item"><div class="info-label">Statut</div><div class="info-value">{{ ucfirst(str_replace('_',' ',$stage->statut)) }}</div></div>
        </div>
        @if($stage->description)
        <div style="margin-top:10px;"><div class="info-label">Description</div><div style="font-size:11px;margin-top:3px;">{{ $stage->description }}</div></div>
        @endif
    </div>

    {{-- Rapports --}}
    <div class="section-title">Historique des rapports</div>
    @if($stage->rapports->count())
    <table>
        <thead><tr><th>Titre</th><th>Soumis le</th><th>Statut</th><th>Commentaire tuteur</th></tr></thead>
        <tbody>
            @foreach($stage->rapports as $r)
            <tr>
                <td>{{ $r->titre }}</td>
                <td>{{ $r->date_soumission->format('d/m/Y') }}</td>
                <td>{{ $r->getLibelleStatut() }}</td>
                <td>{{ $r->commentaire_tuteur ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="color:#64748B;font-size:11px;margin:8px 0">Aucun rapport.</p>
    @endif

    <div class="signature-section">
        <div class="signature-box">
            <div class="stamp-area">Cachet<br>Entreprise</div>
            <div class="sig-line">{{ $stage->entreprise->nom }}</div>
        </div>
        <div class="signature-box">
            <div class="stamp-area">Cachet<br>Tuteur</div>
            <div class="sig-line">{{ $stage->tuteur?->user->name ?? 'Tuteur' }}</div>
        </div>
        <div class="signature-box">
            <div class="stamp-area">Cachet<br>École</div>
            <div class="sig-line">Direction · StagesPro</div>
        </div>
    </div>

    <div class="footer">
        Document généré automatiquement le {{ now()->format('d/m/Y à H:i') }} — StagesPro · Lomé, Togo
    </div>
</div>
</body>
</html>
