{{-- resources/views/pdf/attestation.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: DejaVu Sans, sans-serif; color: #1E293B; font-size: 13px; }
    .page { padding: 40px 50px; }
    /* Header */
    .header { border-bottom: 3px solid #1B4FD8; padding-bottom: 20px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: flex-end; }
    .school-name { font-size: 18px; font-weight: bold; color: #1B4FD8; }
    .school-sub { font-size: 11px; color: #64748B; margin-top: 4px; }
    .doc-ref { font-size: 10px; color: #94A3B8; text-align: right; }

    /* Title */
    .doc-title { text-align: center; margin: 30px 0; }
    .doc-title h1 { font-size: 22px; font-weight: bold; color: #0F172A; text-transform: uppercase; letter-spacing: 2px; }
    .doc-title .subtitle { color: #64748B; font-size: 12px; margin-top: 8px; }
    .doc-title .divider { width: 60px; height: 3px; background: #F59E0B; margin: 12px auto; }

    /* Body */
    .body-text { line-height: 1.9; font-size: 13px; text-align: justify; margin: 20px 0; }
    .highlight { font-weight: bold; color: #1B4FD8; }

    /* Info table */
    .info-box { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 16px; margin: 20px 0; }
    .info-row { display: flex; margin: 6px 0; }
    .info-label { width: 180px; color: #64748B; font-size: 12px; flex-shrink: 0; }
    .info-value { font-weight: bold; font-size: 12px; }

    /* Signature */
    .signature-section { margin-top: 50px; display: flex; justify-content: space-between; }
    .signature-box { text-align: center; width: 200px; }
    .signature-box .sig-line { border-top: 1px solid #CBD5E1; margin-top: 50px; padding-top: 8px; font-size: 11px; color: #64748B; }

    /* Footer */
    .footer { margin-top: 40px; border-top: 1px solid #E2E8F0; padding-top: 12px; text-align: center; font-size: 10px; color: #94A3B8; }

    /* Stamp area */
    .stamp-area { border: 2px dashed #CBD5E1; border-radius: 8px; width: 120px; height: 120px; display: flex; align-items: center; justify-content: center; color: #CBD5E1; font-size: 11px; text-align: center; margin: 0 auto; }
</style>
</head>
<body>
<div class="page">
    <div class="header">
        <div>
            <div class="school-name">🎓 StagesPro</div>
            <div class="school-sub">Plateforme de Gestion des Stages<br>Lomé, République du Togo</div>
        </div>
        <div class="doc-ref">
            Réf : ATT-{{ str_pad($stage->id, 5, '0', STR_PAD_LEFT) }}<br>
            Date : {{ now()->format('d/m/Y') }}
        </div>
    </div>

    <div class="doc-title">
        <h1>Attestation de Stage</h1>
        <div class="divider"></div>
        <div class="subtitle">Document officiel — À conserver précieusement</div>
    </div>

    <div class="body-text">
        <p>Nous soussignés, l'administration de <span class="highlight">StagesPro</span>, attestons par la présente que :</p>
        <br>
        <p>
            <span class="highlight">{{ $stage->etudiant->user->name }}</span>,
            étudiant(e) en <span class="highlight">{{ $stage->etudiant->filiere }}</span>,
            niveau <span class="highlight">{{ $stage->etudiant->niveau }}</span>,
            portant le numéro étudiant <span class="highlight">{{ $stage->etudiant->numero_etudiant }}</span>,
            a effectué un stage au sein de l'entreprise <span class="highlight">{{ $stage->entreprise->nom }}</span>.
        </p>
    </div>

    <div class="info-box">
        <div class="info-row"><div class="info-label">Étudiant(e)</div><div class="info-value">{{ $stage->etudiant->user->name }}</div></div>
        <div class="info-row"><div class="info-label">N° Étudiant</div><div class="info-value">{{ $stage->etudiant->numero_etudiant }}</div></div>
        <div class="info-row"><div class="info-label">Filière / Niveau</div><div class="info-value">{{ $stage->etudiant->filiere }} — {{ $stage->etudiant->niveau }}</div></div>
        <div class="info-row"><div class="info-label">Entreprise d'accueil</div><div class="info-value">{{ $stage->entreprise->nom }}</div></div>
        <div class="info-row"><div class="info-label">Sujet du stage</div><div class="info-value">{{ $stage->sujet }}</div></div>
        <div class="info-row"><div class="info-label">Période</div><div class="info-value">Du {{ $stage->date_debut->format('d/m/Y') }} au {{ $stage->date_fin->format('d/m/Y') }}</div></div>
        <div class="info-row"><div class="info-label">Durée</div><div class="info-value">{{ $stage->getDureeJours() }} jours</div></div>
        @if($stage->tuteur)<div class="info-row"><div class="info-label">Tuteur pédagogique</div><div class="info-value">{{ $stage->tuteur->user->name }}</div></div>@endif
    </div>

    <div class="body-text">
        <p>Cette attestation est délivrée pour servir et valoir ce que de droit.</p>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <div class="stamp-area">Cachet<br>Entreprise</div>
            <div class="sig-line">{{ $stage->entreprise->nom }}<br>Représentant légal</div>
        </div>
        <div class="signature-box">
            <div class="stamp-area">Cachet<br>École</div>
            <div class="sig-line">Direction Académique<br>StagesPro</div>
        </div>
    </div>

    <div class="footer">
        Document généré automatiquement le {{ now()->format('d/m/Y à H:i') }} — StagesPro · Lomé, Togo
    </div>
</div>
</body>
</html>
