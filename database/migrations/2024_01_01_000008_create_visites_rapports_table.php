<?php
// database/migrations/2024_01_01_000008_create_visites_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('visites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stage_id')->constrained('stages')->onDelete('cascade');
            $table->foreignId('tuteur_id')->constrained('tuteurs')->onDelete('cascade');
            $table->dateTime('date_visite');
            $table->string('lieu')->nullable();
            $table->text('objectif')->nullable();
            $table->text('commentaire')->nullable();
            $table->enum('statut', ['planifiee', 'effectuee', 'annulee'])->default('planifiee');
            $table->timestamps();
        });

        Schema::create('rapports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stage_id')->constrained('stages')->onDelete('cascade');
            $table->foreignId('etudiant_id')->constrained('etudiants')->onDelete('cascade');
            $table->string('titre');
            $table->string('fichier_path')->nullable();
            $table->enum('statut', ['soumis', 'en_revision', 'valide_tuteur', 'refuse_tuteur', 'valide_final', 'refuse_final'])->default('soumis');
            $table->text('commentaire_tuteur')->nullable();
            $table->text('commentaire_admin')->nullable();
            $table->timestamp('date_soumission')->useCurrent();
            $table->timestamp('date_validation')->nullable();
            $table->timestamps();
        });

        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stage_id')->constrained('stages')->onDelete('cascade');
            $table->morphs('evaluateur'); // entreprise ou tuteur
            $table->decimal('note', 4, 2)->nullable(); // /20
            $table->text('commentaire')->nullable();
            $table->enum('type', ['entreprise', 'tuteur'])->default('entreprise');
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('titre');
            $table->text('message');
            $table->string('type')->default('info'); // info, success, warning, danger
            $table->string('lien')->nullable();
            $table->boolean('lu')->default(false);
            $table->timestamps();
        });

        Schema::create('documents_pdf', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stage_id')->constrained('stages')->onDelete('cascade');
            $table->enum('type', ['attestation', 'validation', 'rapport_final', 'fiche_suivi']);
            $table->string('fichier_path');
            $table->foreignId('genere_par')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents_pdf');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('evaluations');
        Schema::dropIfExists('rapports');
        Schema::dropIfExists('visites');
    }
};
