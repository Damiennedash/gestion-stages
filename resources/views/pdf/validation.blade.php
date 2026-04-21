{{-- resources/views/pdf/validation.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { box-sizing:border-box; margin:0; padding:0; }
    body { font-family:DejaVu Sans,sans-serif; color:#1E293B; font-size:13px; }
    .page { padding:40px 50px; }
    .header { border-bottom:3px solid #10B981; padding-bottom:20px; margin-bottom:30px; display:flex; justify-content:space-between; align-items:flex-end; }
    .school-name { font-size:18px; font-weight:bold; color:#10B981; }
    .doc-title { text-align:center; margin:30px 0; }
    .doc-title h1 { font-size:22px; font-weight:bold; text-transform:uppercase; letter-spacing:2px; color:#065F46; }
    .divider { width:60px; height:3px; background:#F59E0B; margin:12px auto; }
    .body-text { line-height:1.9; font-size:13px; text-align:justify; margin:20px 0; }
    .highlight { font-weight:bold; color:#065F46; }
    .info-box { background:#F0FDF4; border:1px solid #A7F3D0; border-radius:8px; padding:16px; margin:20px 0; }
    .info-row { display:flex; margin:6px 0; }
    .info-label { width:180px; color:#64748B; font-size:12px; flex-shrink:0; }
    .info-value { font-weight:bold; font-size:12px; }
    .approved-badge { text-align:center; margin:24px 0; }
    .approved-badge .badge { display:inline-block; background:#D1FAE5; color:#065F46; border:2px solid #10B981; padding:10px 30px; border-radius:8px; font-size:16px; font-weight:bold; letter-spacing:1px; }
    .signature-section { margin-top:50px; display:flex; justify-content:space-between; }
    .signature-box { text-align:center; width:200px; }
    .stamp-area { border:2px dashed #CBD5E1; border-radius:8px; width:120px; height:120px; display:flex; align-items:center; justify-content:center; color:#CBD5E1; font-size:11px; text-align:center; margin:0 auto; }
    .sig-line { border-top:1px solid #CBD5E1; margin-top:50px; padding-top:8px; font-size:11px; color:#64748B; }
    .footer { margin-top:40px; border-top:1px solid #E2E8F0; padding-top:12px; text-align:center; font-size:10px; color:#94A3B8; }
</style>
</head>
<body>
<div class="page">
    <div class="header">
        <div>
            <div class="school-name">🎓 StagesPro</div>
            <div style="font-size:11px; color:#64748B">Plateforme de Gestion des Stages · Lomé, Togo</div>
        </div>
        <div style="text-align:right; font-size:10px; color:#94A3B8">
            Réf : VAL-{{ str_pad($stage->id, 5, '0', STR_PAD_LEFT) }}<br>
            Date : {{ now()->format('d/m/Y') }}
        </div>
    </div>

    <div class="doc-title">
        <h1>Validation de Stage</h1>
        <div class="divider"></div>
    </div>

    <div class="approved-badge">
        <div class="badge">✅ STAGE VALIDÉ</div>
    </div>

    <div class="body-text">
        <p>L'administration de <span class="highlight">StagesPro</span> certifie que le stage effectué par
        <span class="highlight">{{ $stage->etudiant->user->name }}</span> a été <span class="highlight">validé avec succès</span>
        conformément aux exigences académiques.</p>
    </div>

    <div class="info-box">
        <div class="info-row"><div class="info-label">Étudiant(e)</div><div class="info-value">{{ $stage->etudiant->user->name }}</div></div>
        <div class="info-row"><div class="info-label">Filière / Niveau</div><div class="info-value">{{ $stage->etudiant->filiere }} — {{ $stage->etudiant->niveau }}</div></div>
        <div class="info-row"><div class="info-label">Sujet du stage</div><div class="info-value">{{ $stage->sujet }}</div></div>
        <div class="info-row"><div class="info-label">Entreprise d'accueil</div><div class="info-value">{{ $stage->entreprise->nom }}</div></div>
        <div class="info-row"><div class="info-label">Période</div><div class="info-value">{{ $stage->date_debut->format('d/m/Y') }} → {{ $stage->date_fin->format('d/m/Y') }}</div></div>
        <div class="info-row"><div class="info-label">Tuteur pédagogique</div><div class="info-value">{{ $stage->tuteur?->user->name ?? '—' }}</div></div>
        <div class="info-row"><div class="info-label">Statut</div><div class="info-value" style="color:#065F46">✅ Validé</div></div>
    </div>

    @if($stage->observation_admin)
    <div style="background:#F0FDF4; border-left:4px solid #10B981; padding:12px; border-radius:4px; margin:16px 0; font-size:12px;">
        <strong>Observation :</strong> {{ $stage->observation_admin }}
    </div>
    @endif

    <div class="signature-section">
        <div class="signature-box">
            <div class="stamp-area">Cachet<br>Entreprise</div>
            <div class="sig-line">{{ $stage->entreprise->nom }}</div>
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
