<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StagesPro — Plateforme de gestion des stages · Lomé Business School</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,700;1,800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --blue:   #1B4FD8;
            --blue2:  #4F46E5;
            --purple: #7C3AED;
            --yellow: #F59E0B;
            --dark:   #0F172A;
            --gray:   #64748B;
            --light:  #F8FAFF;
        }
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:'Plus Jakarta Sans',sans-serif; color:var(--dark); overflow-x:hidden; }

        /* ── NAVBAR ── */
        .navbar-main {
            position:fixed; top:0; left:0; right:0; z-index:999;
            background:rgba(255,255,255,.92); backdrop-filter:blur(12px);
            border-bottom:1px solid rgba(0,0,0,.06);
            padding:.9rem 0;
            transition:box-shadow .3s;
        }
        .navbar-main.scrolled { box-shadow:0 4px 24px rgba(0,0,0,.08); }
        .nav-logo { font-size:1.3rem; font-weight:800; color:var(--dark); text-decoration:none; display:flex; align-items:center; gap:.5rem; }
        .nav-logo span { color:var(--blue); }
        .nav-links { display:flex; align-items:center; gap:2rem; list-style:none; }
        .nav-links a { font-size:.875rem; font-weight:500; color:var(--gray); text-decoration:none; transition:color .2s; }
        .nav-links a:hover { color:var(--blue); }
        .btn-nav-login { border:1.5px solid #E2E8F0; color:var(--dark); background:transparent; padding:.45rem 1.25rem; border-radius:8px; font-weight:600; font-size:.85rem; text-decoration:none; transition:all .2s; }
        .btn-nav-login:hover { border-color:var(--blue); color:var(--blue); }
        .btn-nav-register { background:var(--blue); color:#fff; padding:.45rem 1.25rem; border-radius:8px; font-weight:600; font-size:.85rem; text-decoration:none; transition:all .2s; }
        .btn-nav-register:hover { background:#1340B0; color:#fff; }

        /* ── HERO ── */
        .hero {
            min-height:100vh;
            background: url('/images/students.jpg') center center / cover no-repeat;
            position:relative;
            display:flex; flex-direction:column; justify-content:center;
            padding-top:80px;
        }
        .hero::before {
            content:'';
            position:absolute; inset:0;
            background:linear-gradient(135deg, rgba(15,23,42,.88) 0%, rgba(27,79,216,.65) 60%, rgba(124,58,237,.4) 100%);
        }
        .hero-content { position:relative; z-index:2; }
        .hero-badge {
            display:inline-flex; align-items:center; gap:.5rem;
            background:rgba(245,158,11,.2); border:1px solid rgba(245,158,11,.5);
            color:#FCD34D; border-radius:50px; padding:.35rem 1.1rem;
            font-size:.78rem; font-weight:700; letter-spacing:.04em;
            text-transform:uppercase; margin-bottom:1.5rem;
        }
        .hero-title {
            font-size:clamp(2.4rem,5.5vw,4rem);
            font-weight:800; color:#fff; line-height:1.12; margin-bottom:1.25rem;
        }
        .hero-title em { font-style:italic; color:#F59E0B; }
        .hero-desc { color:rgba(255,255,255,.8); font-size:1.05rem; line-height:1.75; max-width:540px; margin-bottom:2.5rem; }
        .hero-actions { display:flex; gap:1rem; flex-wrap:wrap; }
        .btn-hero-primary {
            background:linear-gradient(135deg,#1B4FD8,#4F46E5); color:#fff;
            padding:.85rem 2rem; border-radius:12px; font-weight:700; font-size:.95rem;
            text-decoration:none; display:inline-flex; align-items:center; gap:.5rem;
            transition:transform .2s, box-shadow .2s;
            box-shadow:0 4px 20px rgba(27,79,216,.4);
        }
        .btn-hero-primary:hover { transform:translateY(-3px); box-shadow:0 8px 30px rgba(27,79,216,.5); color:#fff; }
        .btn-hero-ghost {
            background:rgba(255,255,255,.12); color:#fff;
            border:1.5px solid rgba(255,255,255,.3);
            padding:.85rem 2rem; border-radius:12px; font-weight:700; font-size:.95rem;
            text-decoration:none; display:inline-flex; align-items:center; gap:.5rem;
            backdrop-filter:blur(8px); transition:all .2s;
        }
        .btn-hero-ghost:hover { background:rgba(255,255,255,.22); color:#fff; }

        /* ── STATS TICKER ── */
        .stats-ticker {
            position:relative; z-index:2; margin-top:3rem;
            background:rgba(255,255,255,.1); backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,.15);
            border-radius:16px; padding:1.25rem 2rem;
            display:flex; gap:2.5rem; flex-wrap:wrap; justify-content:center;
        }
        .ticker-item { text-align:center; color:#fff; }
        .ticker-item .val { font-size:2rem; font-weight:800; }
        .ticker-item .val span { color:#F59E0B; }
        .ticker-item .lbl { font-size:.78rem; opacity:.75; margin-top:.1rem; }

        /* ── SCROLLING BAND ── */
        .scroll-band {
            background:var(--blue); overflow:hidden; padding:.7rem 0; white-space:nowrap;
        }
        .scroll-inner {
            display:inline-block; animation:scrollLeft 25s linear infinite;
        }
        .scroll-inner span {
            font-size:.82rem; font-weight:600; color:#fff; padding:0 2rem; opacity:.9;
            letter-spacing:.05em; text-transform:uppercase;
        }
        .scroll-inner span i { color:#F59E0B; margin-right:.4rem; }
        @keyframes scrollLeft { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }

        /* ── SECTIONS ── */
        section { padding:5.5rem 0; }
        .section-tag { font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--blue); margin-bottom:.5rem; }
        .section-title { font-size:clamp(1.6rem,3vw,2.3rem); font-weight:800; color:var(--dark); line-height:1.2; }
        .section-title em { font-style:italic; color:var(--blue2); }
        .section-sub { color:var(--gray); font-size:.95rem; line-height:1.7; margin-top:.75rem; }

        /* ── CATEGORY CARDS ── */
        .cat-card {
            background:#fff; border:1.5px solid #E8EEFF;
            border-radius:16px; padding:1.5rem 1.75rem;
            display:flex; align-items:center; justify-content:space-between;
            transition:all .25s; cursor:pointer; text-decoration:none;
        }
        .cat-card:hover { border-color:var(--blue); box-shadow:0 8px 32px rgba(27,79,216,.12); transform:translateX(4px); }
        .cat-card .cat-info { display:flex; align-items:center; gap:1rem; }
        .cat-icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex-shrink:0; }
        .cat-card h6 { font-weight:700; font-size:.95rem; color:var(--dark); margin:0; }
        .cat-card p  { font-size:.78rem; color:var(--gray); margin:0; }
        .cat-arrow { width:36px; height:36px; border-radius:50%; background:var(--light); display:flex; align-items:center; justify-content:center; color:var(--blue); flex-shrink:0; transition:all .25s; }
        .cat-card:hover .cat-arrow { background:var(--blue); color:#fff; }

        /* ── FEATURE CARDS ── */
        .feat-card {
            background:#fff; border-radius:20px; padding:2rem;
            border:1px solid #E8EEFF;
            transition:transform .25s, box-shadow .25s;
            height:100%;
        }
        .feat-card:hover { transform:translateY(-6px); box-shadow:0 16px 48px rgba(27,79,216,.1); }
        .feat-icon { width:56px; height:56px; border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin-bottom:1.25rem; }
        .feat-card h5 { font-weight:700; font-size:1.05rem; margin-bottom:.6rem; }
        .feat-card p  { font-size:.875rem; color:var(--gray); line-height:1.65; }

        /* ── ABOUT ── */
        .about-img-wrap { position:relative; }
        .about-img-wrap img { border-radius:24px; width:100%; object-fit:cover; max-height:460px; }
        .about-float {
            position:absolute; bottom:-20px; right:-20px;
            background:#fff; border-radius:16px; padding:1.25rem 1.5rem;
            box-shadow:0 8px 32px rgba(0,0,0,.12);
            text-align:center; min-width:130px;
        }
        .about-float .num { font-size:2rem; font-weight:800; color:var(--blue); }
        .about-float .lbl { font-size:.75rem; color:var(--gray); }
        .check-list { list-style:none; padding:0; margin:0; }
        .check-list li { display:flex; align-items:flex-start; gap:.75rem; margin-bottom:.75rem; font-size:.9rem; color:var(--gray); }
        .check-list li i { color:var(--blue); margin-top:.1rem; flex-shrink:0; }

        /* ── TESTIMONIAL ── */
        .testi-card {
            background:#fff; border-radius:20px; padding:2rem;
            border:1px solid #E8EEFF; height:100%;
        }
        .testi-avatar { width:48px; height:48px; border-radius:50%; object-fit:cover; }
        .stars { color:#F59E0B; font-size:.85rem; }

        /* ── CTA ── */
        .cta-section {
            background:linear-gradient(135deg, #0F172A 0%, #1B4FD8 50%, #4F46E5 100%);
            position:relative; overflow:hidden;
        }
        .cta-section::before {
            content:''; position:absolute; top:-50%; right:-10%;
            width:500px; height:500px; border-radius:50%;
            background:rgba(255,255,255,.04);
        }

        /* ── FOOTER ── */
        .footer { background:#0F172A; color:rgba(255,255,255,.6); padding:3rem 0 1.5rem; }
        .footer-logo { font-size:1.25rem; font-weight:800; color:#fff; margin-bottom:.5rem; }
        .footer-logo span { color:#F59E0B; }
        .footer h6 { font-size:.8rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:#fff; margin-bottom:1rem; }
        .footer a { color:rgba(255,255,255,.55); text-decoration:none; font-size:.85rem; display:block; margin-bottom:.4rem; transition:color .2s; }
        .footer a:hover { color:#fff; }
        .footer-divider { border-color:rgba(255,255,255,.1); margin:2rem 0 1rem; }
        .footer-bottom { font-size:.78rem; }

        @media(max-width:992px) { .nav-links { display:none; } }
        @media(max-width:576px) { .hero-actions { flex-direction:column; } .stats-ticker { gap:1.5rem; } }
    </style>
</head>
<body>

{{-- ══ NAVBAR ═══════════════════════════════════════════════════════ --}}
<nav class="navbar-main" id="navbar">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="/" class="nav-logo">
            <i class="bi bi-mortarboard-fill" style="color:var(--blue)"></i>
            Stages<span>Pro</span>
        </a>
        <ul class="nav-links mb-0">
            <li><a href="/">Accueil</a></li>
            <li><a href="#fonctionnalites">Fonctionnalités</a></li>
            <li><a href="#apropos">À propos</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <div class="d-flex gap-2">
            <a href="{{ route('login') }}" class="btn-nav-login">Connexion</a>
            <a href="{{ route('register.etudiant') }}" class="btn-nav-register">S'inscrire</a>
        </div>
    </div>
</nav>

{{-- ══ HERO ══════════════════════════════════════════════════════════ --}}
<section class="hero">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-badge"><i class="bi bi-stars"></i> Lomé Business School — Togo</div>
                <h1 class="hero-title">
                    Gérez vos stages<br>avec <em>simplicité</em><br>& <em>efficacité</em>
                </h1>
                <p class="hero-desc">
                    StagesPro connecte étudiants, entreprises, tuteurs et administration
                    sur une seule plateforme intelligente. Du dépôt de candidature jusqu'à l'attestation finale.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('register.etudiant') }}" class="btn-hero-primary">
                        <i class="bi bi-rocket-takeoff"></i> Commencer gratuitement
                    </a>
                    <a href="{{ route('login') }}" class="btn-hero-ghost">
                        <i class="bi bi-box-arrow-in-right"></i> Se connecter
                    </a>
                </div>

                <div class="stats-ticker mt-4">
                    <div class="ticker-item">
                        <div class="val">500<span>+</span></div>
                        <div class="lbl">Étudiants inscrits</div>
                    </div>
                    <div class="ticker-item">
                        <div class="val">120<span>+</span></div>
                        <div class="lbl">Entreprises partenaires</div>
                    </div>
                    <div class="ticker-item">
                        <div class="val">95<span>%</span></div>
                        <div class="lbl">Taux de placement</div>
                    </div>
                    <div class="ticker-item">
                        <div class="val">3<span> min</span></div>
                        <div class="lbl">Pour postuler</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ SCROLLING BAND ════════════════════════════════════════════════ --}}
<div class="scroll-band">
    <div class="scroll-inner">
        <span><i class="bi bi-check-circle-fill"></i> Espace Étudiant</span>
        <span><i class="bi bi-check-circle-fill"></i> Espace Entreprise</span>
        <span><i class="bi bi-check-circle-fill"></i> Espace Tuteur</span>
        <span><i class="bi bi-check-circle-fill"></i> Administration</span>
        <span><i class="bi bi-check-circle-fill"></i> Génération PDF</span>
        <span><i class="bi bi-check-circle-fill"></i> Messagerie intégrée</span>
        <span><i class="bi bi-check-circle-fill"></i> Suivi en temps réel</span>
        <span><i class="bi bi-check-circle-fill"></i> Attestations automatiques</span>
        {{-- doublon pour boucle infinie --}}
        <span><i class="bi bi-check-circle-fill"></i> Espace Étudiant</span>
        <span><i class="bi bi-check-circle-fill"></i> Espace Entreprise</span>
        <span><i class="bi bi-check-circle-fill"></i> Espace Tuteur</span>
        <span><i class="bi bi-check-circle-fill"></i> Administration</span>
        <span><i class="bi bi-check-circle-fill"></i> Génération PDF</span>
        <span><i class="bi bi-check-circle-fill"></i> Messagerie intégrée</span>
        <span><i class="bi bi-check-circle-fill"></i> Suivi en temps réel</span>
        <span><i class="bi bi-check-circle-fill"></i> Attestations automatiques</span>
    </div>
</div>

{{-- ══ ESPACES / CATÉGORIES ══════════════════════════════════════════ --}}
<section style="background:var(--light)">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="section-tag">Nos espaces</div>
                <h2 class="section-title">Un espace dédié pour <em>chaque acteur</em></h2>
                <p class="section-sub">Chaque rôle dispose d'un tableau de bord personnalisé avec les outils adaptés à ses besoins.</p>
                <a href="{{ route('register.etudiant') }}" class="btn-hero-primary mt-4 d-inline-flex">
                    <i class="bi bi-arrow-right"></i> Rejoindre la plateforme
                </a>
            </div>
            <div class="col-lg-7">
                <div class="d-flex flex-column gap-3">
                    <a href="{{ route('register.etudiant') }}" class="cat-card">
                        <div class="cat-info">
                            <div class="cat-icon" style="background:#EFF6FF; color:#1B4FD8"><i class="bi bi-mortarboard-fill"></i></div>
                            <div>
                                <h6>Espace Étudiant</h6>
                                <p>Consultez les offres, postulez, suivez vos stages et soumettez vos rapports</p>
                            </div>
                        </div>
                        <div class="cat-arrow"><i class="bi bi-arrow-right"></i></div>
                    </a>
                    <a href="{{ route('register.entreprise') }}" class="cat-card">
                        <div class="cat-info">
                            <div class="cat-icon" style="background:#FFF7ED; color:#F59E0B"><i class="bi bi-building-fill"></i></div>
                            <div>
                                <h6>Espace Entreprise</h6>
                                <p>Publiez des offres, gérez les candidatures et évaluez vos stagiaires</p>
                            </div>
                        </div>
                        <div class="cat-arrow"><i class="bi bi-arrow-right"></i></div>
                    </a>
                    <a href="{{ route('login') }}" class="cat-card">
                        <div class="cat-info">
                            <div class="cat-icon" style="background:#F0FDF4; color:#10B981"><i class="bi bi-person-badge-fill"></i></div>
                            <div>
                                <h6>Espace Tuteur</h6>
                                <p>Planifiez vos visites, suivez la progression et validez les rapports</p>
                            </div>
                        </div>
                        <div class="cat-arrow"><i class="bi bi-arrow-right"></i></div>
                    </a>
                    <a href="{{ route('login') }}" class="cat-card">
                        <div class="cat-info">
                            <div class="cat-icon" style="background:#FDF4FF; color:#9333EA"><i class="bi bi-shield-fill-check"></i></div>
                            <div>
                                <h6>Administration</h6>
                                <p>Gérez les utilisateurs, affectez les tuteurs et générez les documents</p>
                            </div>
                        </div>
                        <div class="cat-arrow"><i class="bi bi-arrow-right"></i></div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ FONCTIONNALITÉS ═══════════════════════════════════════════════ --}}
<section id="fonctionnalites">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-tag">Fonctionnalités</div>
            <h2 class="section-title">Plus qu'une plateforme,<br>un <em>écosystème complet</em></h2>
            <p class="section-sub mx-auto" style="max-width:500px">Tout ce dont vous avez besoin pour gérer vos stages de A à Z</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feat-card">
                    <div class="feat-icon" style="background:#EFF6FF; color:#1B4FD8"><i class="bi bi-search"></i></div>
                    <h5>Recherche d'offres</h5>
                    <p>Explorez des centaines d'offres de stage filtrées par secteur, durée, lieu et niveau d'étude.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feat-card">
                    <div class="feat-icon" style="background:#F0FDF4; color:#10B981"><i class="bi bi-send-fill"></i></div>
                    <h5>Candidature en ligne</h5>
                    <p>Postulez en quelques minutes avec votre CV et lettre de motivation directement depuis la plateforme.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feat-card">
                    <div class="feat-icon" style="background:#FFF7ED; color:#F59E0B"><i class="bi bi-calendar2-check-fill"></i></div>
                    <h5>Gestion des entretiens</h5>
                    <p>Les entreprises programment les entretiens directement et notifient automatiquement les candidats.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feat-card">
                    <div class="feat-icon" style="background:#FDF4FF; color:#9333EA"><i class="bi bi-chat-dots-fill"></i></div>
                    <h5>Messagerie intégrée</h5>
                    <p>Communiquez en temps réel avec votre tuteur ou vos étudiants sans quitter la plateforme.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feat-card">
                    <div class="feat-icon" style="background:#FFF1F2; color:#EF4444"><i class="bi bi-file-earmark-pdf-fill"></i></div>
                    <h5>Génération de PDF</h5>
                    <p>Attestations, fiches de suivi, rapports finaux — tous générés automatiquement en un clic.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feat-card">
                    <div class="feat-icon" style="background:#F0FDF4; color:#059669"><i class="bi bi-graph-up-arrow"></i></div>
                    <h5>Suivi en temps réel</h5>
                    <p>Tableaux de bord avec statistiques, progression des stages et alertes en temps réel.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ À PROPOS ══════════════════════════════════════════════════════ --}}
<section id="apropos" style="background:var(--light)">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="about-img-wrap">
                    <img src="/images/students.jpg" alt="Étudiants LBS" style="border-radius:24px; width:100%; height:420px; object-fit:cover;">
                    <div class="about-float">
                        <div class="num">25+</div>
                        <div class="lbl">Années d'expérience</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="section-tag">À propos</div>
                <h2 class="section-title">Notre histoire, bâtie sur<br>des valeurs & <em>l'Innovation</em></h2>
                <p class="section-sub">
                    Lomé Business School forme les leaders de demain. StagesPro est notre plateforme interne
                    dédiée à la gestion des stages — conçue pour simplifier le parcours de chaque étudiant
                    et faciliter la collaboration avec nos entreprises partenaires.
                </p>
                <ul class="check-list mt-4">
                    <li><i class="bi bi-check-circle-fill"></i> Processus de candidature 100% numérique et rapide</li>
                    <li><i class="bi bi-check-circle-fill"></i> Suivi personnalisé par un tuteur dédié</li>
                    <li><i class="bi bi-check-circle-fill"></i> Documents officiels générés automatiquement</li>
                    <li><i class="bi bi-check-circle-fill"></i> Communication directe entre tous les acteurs</li>
                    <li><i class="bi bi-check-circle-fill"></i> Tableau de bord administratif centralisé</li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- ══ TÉMOIGNAGES ══════════════════════════════════════════════════ --}}
<section>
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-tag">Témoignages</div>
            <h2 class="section-title">Ce que disent nos <em>étudiants</em></h2>
        </div>
        <div class="row g-4">
            @foreach([
                ['Kofi Mensah', 'Étudiant B3 Informatique', "StagesPro m'a permis de trouver mon stage en moins d'une semaine. L'interface est très intuitive et le suivi avec mon tuteur est excellent.", 5],
                ['Ama Kpegba', 'Étudiante M1 Finance', "La plateforme est vraiment complète. J'ai pu postuler à plusieurs offres, programmer mon entretien et soumettre mon rapport sans aucun papier.", 5],
                ['Sena Agbenyega', 'Étudiant B2 Marketing', "Le système de notification en temps réel est top ! J'ai été informé immédiatement quand mon entretien a été programmé.", 5],
            ] as [$nom, $role, $text, $stars])
            <div class="col-md-4">
                <div class="testi-card">
                    <div class="stars mb-3">
                        @for($i=0;$i<$stars;$i++)<i class="bi bi-star-fill"></i>@endfor
                    </div>
                    <p style="font-size:.875rem; color:var(--gray); line-height:1.7; margin-bottom:1.5rem">"{{ $text }}"</p>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue2));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1rem">
                            {{ substr($nom,0,1) }}
                        </div>
                        <div>
                            <div style="font-weight:700;font-size:.875rem">{{ $nom }}</div>
                            <div style="font-size:.75rem;color:var(--gray)">{{ $role }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══ CTA ══════════════════════════════════════════════════════════ --}}
<section class="cta-section py-5" id="contact">
    <div class="container text-center py-4 position-relative">
        <div class="section-tag" style="color:#FCD34D">Rejoignez-nous</div>
        <h2 class="section-title" style="color:#fff; font-size:2.4rem">Prêt à démarrer<br>votre <em style="color:#F59E0B">aventure</em> professionnelle ?</h2>
        <p style="color:rgba(255,255,255,.75); margin:1.25rem auto 2.5rem; max-width:500px; font-size:.95rem; line-height:1.7">
            Rejoignez des centaines d'étudiants de la Lomé Business School qui ont trouvé leur stage grâce à StagesPro.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('register.etudiant') }}" class="btn-hero-primary">
                <i class="bi bi-mortarboard"></i> Je suis étudiant
            </a>
            <a href="{{ route('register.entreprise') }}" style="background:rgba(255,255,255,.15); color:#fff; border:1.5px solid rgba(255,255,255,.3); padding:.85rem 2rem; border-radius:12px; font-weight:700; font-size:.95rem; text-decoration:none; display:inline-flex; align-items:center; gap:.5rem; backdrop-filter:blur(8px);">
                <i class="bi bi-building"></i> Mon entreprise
            </a>
        </div>
    </div>
</section>

{{-- ══ FOOTER ═══════════════════════════════════════════════════════ --}}
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-logo">Stages<span>Pro</span></div>
                <p style="font-size:.85rem; line-height:1.7; margin-bottom:1rem">
                    La plateforme officielle de gestion des stages de la Lomé Business School, Togo.
                </p>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Navigation</h6>
                <a href="/">Accueil</a>
                <a href="#fonctionnalites">Fonctionnalités</a>
                <a href="#apropos">À propos</a>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Espaces</h6>
                <a href="{{ route('register.etudiant') }}">Étudiant</a>
                <a href="{{ route('register.entreprise') }}">Entreprise</a>
                <a href="{{ route('login') }}">Tuteur / Admin</a>
            </div>
            <div class="col-lg-4">
                <h6>Contact</h6>
                <p style="font-size:.85rem; color:rgba(255,255,255,.55); line-height:1.7">
                    <i class="bi bi-geo-alt me-2"></i>Lomé, Togo<br>
                    <i class="bi bi-envelope me-2"></i>contact@lbs.tg<br>
                    <i class="bi bi-telephone me-2"></i>+228 XX XX XX XX
                </p>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="footer-bottom d-flex justify-content-between flex-wrap gap-2">
            <span>© {{ date('Y') }} StagesPro · Lomé Business School. Tous droits réservés.</span>
            <span>Conçu avec <i class="bi bi-heart-fill text-danger"></i> au Togo</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Navbar scroll effect
window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 20);
});

// Counter animation
const counters = document.querySelectorAll('.val');
const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if(e.isIntersecting) {
            const el = e.target;
            const target = parseInt(el.textContent);
            if(isNaN(target)) return;
            let current = 0;
            const step = Math.ceil(target / 60);
            const suffix = el.innerHTML.replace(/[0-9]/g,'');
            const timer = setInterval(() => {
                current = Math.min(current + step, target);
                el.innerHTML = current + suffix;
                if(current >= target) clearInterval(timer);
            }, 20);
            observer.unobserve(el);
        }
    });
}, {threshold:.5});
counters.forEach(c => observer.observe(c));
</script>
</body>
</html>
