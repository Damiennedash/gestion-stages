<?php
// routes/web.php
use Illuminate\Support\Facades\Route;

// ── Authentification ────────────────────────────────────────────────────────
Route::get('/', fn() => view('welcome'))->name('home');
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',[App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
Route::post('/logout',[App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::get('/register/etudiant',  [App\Http\Controllers\Auth\RegisterController::class, 'showEtudiantForm'])->name('register.etudiant');
Route::post('/register/etudiant', [App\Http\Controllers\Auth\RegisterController::class, 'registerEtudiant'])->name('register.etudiant.post');
Route::get('/register/entreprise',  [App\Http\Controllers\Auth\RegisterController::class, 'showEntrepriseForm'])->name('register.entreprise');
Route::post('/register/entreprise', [App\Http\Controllers\Auth\RegisterController::class, 'registerEntreprise'])->name('register.entreprise.post');

// ═══════════════════════════════════════════════════════════════════
//  ESPACE ADMINISTRATEUR
// ═══════════════════════════════════════════════════════════════════
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Étudiants
    Route::get('/etudiants',                    [App\Http\Controllers\Admin\UserController::class, 'etudiants'])->name('etudiants');
    Route::get('/etudiants/create',             [App\Http\Controllers\Admin\UserController::class, 'createEtudiant'])->name('etudiants.create');
    Route::post('/etudiants',                   [App\Http\Controllers\Admin\UserController::class, 'storeEtudiant'])->name('etudiants.store');
    Route::get('/etudiants/{etudiant}/edit',    [App\Http\Controllers\Admin\UserController::class, 'editEtudiant'])->name('etudiants.edit');
    Route::put('/etudiants/{etudiant}',         [App\Http\Controllers\Admin\UserController::class, 'updateEtudiant'])->name('etudiants.update');
    Route::delete('/users/{user}',              [App\Http\Controllers\Admin\UserController::class, 'destroyUser'])->name('users.destroy');

    // Tuteurs
    Route::get('/tuteurs',                      [App\Http\Controllers\Admin\UserController::class, 'tuteurs'])->name('tuteurs');
    Route::get('/tuteurs/create',               [App\Http\Controllers\Admin\UserController::class, 'createTuteur'])->name('tuteurs.create');
    Route::post('/tuteurs',                     [App\Http\Controllers\Admin\UserController::class, 'storeTuteur'])->name('tuteurs.store');

    // Entreprises
    Route::get('/entreprises',                  [App\Http\Controllers\Admin\UserController::class, 'entreprises'])->name('entreprises');
    Route::post('/entreprises/{entreprise}/valider', [App\Http\Controllers\Admin\UserController::class, 'validerEntreprise'])->name('entreprises.valider');

    // Affectation tuteur
    Route::post('/stages/affecter',             [App\Http\Controllers\Admin\UserController::class, 'affecter'])->name('stages.affecter');

    // Stages
    Route::get('/stages',                       [App\Http\Controllers\Admin\StageController::class, 'index'])->name('stages');
    Route::get('/stages/create',                [App\Http\Controllers\Admin\StageController::class, 'create'])->name('stages.create');
    Route::post('/stages',                      [App\Http\Controllers\Admin\StageController::class, 'store'])->name('stages.store');
    Route::get('/stages/{stage}/edit',          [App\Http\Controllers\Admin\StageController::class, 'edit'])->name('stages.edit');
    Route::put('/stages/{stage}',               [App\Http\Controllers\Admin\StageController::class, 'update'])->name('stages.update');
    Route::delete('/stages/{stage}',            [App\Http\Controllers\Admin\StageController::class, 'destroy'])->name('stages.destroy');
    Route::post('/stages/{stage}/valider',      [App\Http\Controllers\Admin\StageController::class, 'valider'])->name('stages.valider');

    // Rapports
    Route::get('/rapports',                     [App\Http\Controllers\Admin\RapportController::class, 'index'])->name('rapports');
    Route::get('/rapports/{rapport}',           [App\Http\Controllers\Admin\RapportController::class, 'show'])->name('rapports.show');
    Route::post('/rapports/{rapport}/valider',  [App\Http\Controllers\Admin\RapportController::class, 'valider'])->name('rapports.valider');
    Route::post('/rapports/{rapport}/refuser',  [App\Http\Controllers\Admin\RapportController::class, 'refuser'])->name('rapports.refuser');

    // PDF
    Route::get('/stages/{stage}/pdf/{type}',    [App\Http\Controllers\Admin\PdfController::class, 'generer'])->name('stages.pdf');
});

// ═══════════════════════════════════════════════════════════════════
//  ESPACE ÉTUDIANT
// ═══════════════════════════════════════════════════════════════════
Route::prefix('etudiant')->name('etudiant.')->middleware(['auth', 'role:etudiant'])->group(function () {

    Route::get('/dashboard',                    [App\Http\Controllers\Etudiant\DashboardController::class, 'index'])->name('dashboard');

    // Offres
    Route::get('/offres',                       [App\Http\Controllers\Etudiant\OffreController::class, 'index'])->name('offres');
    Route::get('/offres/{offre}',               [App\Http\Controllers\Etudiant\OffreController::class, 'show'])->name('offres.show');

    // Candidatures
    Route::get('/candidatures',                 [App\Http\Controllers\Etudiant\CandidatureController::class, 'index'])->name('candidatures');
    Route::post('/offres/{offre}/postuler',     [App\Http\Controllers\Etudiant\CandidatureController::class, 'postuler'])->name('offres.postuler');

    // Rapports
    Route::get('/rapports',                     [App\Http\Controllers\Etudiant\RapportController::class, 'index'])->name('rapports');
    Route::get('/rapports/create',              [App\Http\Controllers\Etudiant\RapportController::class, 'create'])->name('rapports.create');
    Route::post('/rapports',                    [App\Http\Controllers\Etudiant\RapportController::class, 'store'])->name('rapports.store');
    Route::get('/rapports/{rapport}/edit',      [App\Http\Controllers\Etudiant\RapportController::class, 'edit'])->name('rapports.edit');
    Route::put('/rapports/{rapport}',           [App\Http\Controllers\Etudiant\RapportController::class, 'update'])->name('rapports.update');

    // Profil
    Route::get('/profil',                       [App\Http\Controllers\Etudiant\ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil',                       [App\Http\Controllers\Etudiant\ProfilController::class, 'update'])->name('profil.update');

    // Chat tuteur
    Route::get('/chat',                         [App\Http\Controllers\Etudiant\ChatController::class, 'index'])->name('chat');
    Route::post('/chat/send',                   [App\Http\Controllers\Etudiant\ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/poll',                    [App\Http\Controllers\Etudiant\ChatController::class, 'poll'])->name('chat.poll');
});

// ═══════════════════════════════════════════════════════════════════
//  ESPACE ENTREPRISE
// ═══════════════════════════════════════════════════════════════════
Route::prefix('entreprise')->name('entreprise.')->middleware(['auth', 'role:entreprise'])->group(function () {

    Route::get('/dashboard',                    [App\Http\Controllers\Entreprise\DashboardController::class, 'index'])->name('dashboard');

    // Offres
    Route::get('/offres',                       [App\Http\Controllers\Entreprise\OffreController::class, 'index'])->name('offres');
    Route::get('/offres/create',                [App\Http\Controllers\Entreprise\OffreController::class, 'create'])->name('offres.create');
    Route::post('/offres',                      [App\Http\Controllers\Entreprise\OffreController::class, 'store'])->name('offres.store');
    Route::get('/offres/{offre}/edit',          [App\Http\Controllers\Entreprise\OffreController::class, 'edit'])->name('offres.edit');
    Route::put('/offres/{offre}',               [App\Http\Controllers\Entreprise\OffreController::class, 'update'])->name('offres.update');
    Route::delete('/offres/{offre}',            [App\Http\Controllers\Entreprise\OffreController::class, 'destroy'])->name('offres.destroy');

    // Candidatures
    Route::get('/candidatures',                 [App\Http\Controllers\Entreprise\CandidatureController::class, 'index'])->name('candidatures');
    Route::get('/candidatures/{candidature}',   [App\Http\Controllers\Entreprise\CandidatureController::class, 'show'])->name('candidatures.show');
    Route::post('/candidatures/{candidature}/accepter',    [App\Http\Controllers\Entreprise\CandidatureController::class, 'accepter'])->name('candidatures.accepter');
    Route::post('/candidatures/{candidature}/refuser',     [App\Http\Controllers\Entreprise\CandidatureController::class, 'refuser'])->name('candidatures.refuser');
    Route::post('/candidatures/{candidature}/selectionner',[App\Http\Controllers\Entreprise\CandidatureController::class, 'selectionner'])->name('candidatures.selectionner');

    // Évaluations
    Route::get('/stages/{stage}/evaluer',       [App\Http\Controllers\Entreprise\EvaluationController::class, 'create'])->name('stages.evaluer');
    Route::post('/stages/{stage}/evaluation',   [App\Http\Controllers\Entreprise\EvaluationController::class, 'store'])->name('stages.evaluation.store');
});

// ═══════════════════════════════════════════════════════════════════
//  ESPACE TUTEUR
// ═══════════════════════════════════════════════════════════════════
Route::prefix('tuteur')->name('tuteur.')->middleware(['auth', 'role:tuteur'])->group(function () {

    Route::get('/dashboard',                    [App\Http\Controllers\Tuteur\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/etudiants',                    [App\Http\Controllers\Tuteur\DashboardController::class, 'etudiants'])->name('etudiants');

    // Visites
    Route::get('/visites',                      [App\Http\Controllers\Tuteur\VisiteController::class, 'index'])->name('visites');
    Route::get('/visites/create',               [App\Http\Controllers\Tuteur\VisiteController::class, 'create'])->name('visites.create');
    Route::post('/visites',                     [App\Http\Controllers\Tuteur\VisiteController::class, 'store'])->name('visites.store');
    Route::get('/visites/{visite}/edit',        [App\Http\Controllers\Tuteur\VisiteController::class, 'edit'])->name('visites.edit');
    Route::put('/visites/{visite}',             [App\Http\Controllers\Tuteur\VisiteController::class, 'update'])->name('visites.update');

    // Chat étudiant
    Route::get('/chat/{stage}',                 [App\Http\Controllers\Tuteur\ChatController::class, 'index'])->name('chat');
    Route::post('/chat/{stage}/send',           [App\Http\Controllers\Tuteur\ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/{stage}/poll',            [App\Http\Controllers\Tuteur\ChatController::class, 'poll'])->name('chat.poll');

    // Rapports
    Route::get('/rapports',                     [App\Http\Controllers\Tuteur\RapportController::class, 'index'])->name('rapports');
    Route::get('/rapports/{rapport}',           [App\Http\Controllers\Tuteur\RapportController::class, 'show'])->name('rapports.show');
    Route::post('/rapports/{rapport}/valider',  [App\Http\Controllers\Tuteur\RapportController::class, 'valider'])->name('rapports.valider');
    Route::post('/rapports/{rapport}/refuser',  [App\Http\Controllers\Tuteur\RapportController::class, 'refuser'])->name('rapports.refuser');
});
