<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Entreprise;
use App\Models\Tuteur;
use App\Models\OffreStage;
use App\Models\Candidature;
use App\Models\Stage;
use App\Models\Visite;
use App\Models\Rapport;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Administrateur ──────────────────────────────────────────
        User::create([
            'name'     => 'Administrateur Système',
            'email'    => 'admin@stages.tg',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ── Tuteur ──────────────────────────────────────────────────
        $userTuteur = User::create([
            'name'     => 'Prof. Koffi Ametepe',
            'email'    => 'tuteur@stages.tg',
            'password' => Hash::make('password'),
            'role'     => 'tuteur',
            'phone'    => '+228 90 00 11 22',
        ]);
        $tuteur = Tuteur::create([
            'user_id'     => $userTuteur->id,
            'specialite'  => 'Informatique & Réseaux',
            'departement' => 'Informatique',
            'bureau'      => 'Bloc B, Bureau 12',
        ]);

        // ── Entreprise ───────────────────────────────────────────────
        $userEnt = User::create([
            'name'     => 'ACE Corporate',
            'email'    => 'entreprise@stages.tg',
            'password' => Hash::make('password'),
            'role'     => 'entreprise',
        ]);
        $entreprise = Entreprise::create([
            'user_id'     => $userEnt->id,
            'nom'         => 'ACE Corporate',
            'secteur'     => 'Technologies de l\'Information',
            'adresse'     => 'Boulevard du 13 Janvier, Lomé',
            'ville'       => 'Lomé',
            'description' => 'Entreprise leader dans le conseil IT et développement logiciel au Togo.',
            'verified'    => true,
            'verified_at' => now(),
        ]);

        // ── Étudiant ─────────────────────────────────────────────────
        $userEtu = User::create([
            'name'     => 'Damienne Kpegba',
            'email'    => 'etudiant@stages.tg',
            'password' => Hash::make('password'),
            'role'     => 'etudiant',
            'phone'    => '+228 91 22 33 44',
        ]);
        $etudiant = Etudiant::create([
            'user_id'          => $userEtu->id,
            'numero_etudiant'  => 'ETU-2024-001',
            'filiere'          => 'Systèmes Informatiques et Administration',
            'niveau'           => 'B3',
        ]);

        // ── Offre de stage ──────────────────────────────────────────
        $offre = OffreStage::create([
            'entreprise_id' => $entreprise->id,
            'titre'         => 'Stage Développeur Full-Stack Laravel/Vue.js',
            'description'   => 'Rejoignez notre équipe pour développer des applications web modernes pour nos clients.',
            'competences'   => 'PHP, Laravel, Vue.js, MySQL, Git',
            'duree'         => '3 mois',
            'lieu'          => 'Lomé, Togo',
            'date_limite'   => now()->addMonths(2),
            'statut'        => 'ouverte',
        ]);

        // ── Candidature ──────────────────────────────────────────────
        $candidature = Candidature::create([
            'etudiant_id' => $etudiant->id,
            'offre_id'    => $offre->id,
            'message'     => 'Je suis très motivé par cette offre et possède les compétences requises.',
            'statut'      => 'selectionnee',
        ]);

        // ── Stage ────────────────────────────────────────────────────
        $stage = Stage::create([
            'etudiant_id'   => $etudiant->id,
            'entreprise_id' => $entreprise->id,
            'tuteur_id'     => $tuteur->id,
            'offre_id'      => $offre->id,
            'sujet'         => 'Développement d\'une application de gestion RH',
            'description'   => 'Conception et développement d\'un système RH complet.',
            'date_debut'    => now()->subMonths(1),
            'date_fin'      => now()->addMonths(2),
            'lieu'          => 'Lomé',
            'statut'        => 'en_cours',
        ]);

        // ── Visite ───────────────────────────────────────────────────
        Visite::create([
            'stage_id'    => $stage->id,
            'tuteur_id'   => $tuteur->id,
            'date_visite' => now()->addDays(7),
            'lieu'        => 'ACE Corporate, Lomé',
            'objectif'    => 'Vérification de l\'avancement du projet',
            'statut'      => 'planifiee',
        ]);

        // ── Rapport ──────────────────────────────────────────────────
        Rapport::create([
            'stage_id'    => $stage->id,
            'etudiant_id' => $etudiant->id,
            'titre'       => 'Rapport intermédiaire — Mois 1',
            'statut'      => 'soumis',
        ]);

        $this->command->info('✅ Données de démonstration créées avec succès !');
    }
}
