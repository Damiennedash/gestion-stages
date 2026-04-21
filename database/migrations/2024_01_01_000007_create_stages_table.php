<?php
// database/migrations/2024_01_01_000007_create_stages_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('etudiants')->onDelete('cascade');
            $table->foreignId('entreprise_id')->constrained('entreprises')->onDelete('cascade');
            $table->foreignId('tuteur_id')->nullable()->constrained('tuteurs')->nullOnDelete();
            $table->foreignId('offre_id')->nullable()->constrained('offres_stage')->nullOnDelete();
            $table->string('sujet');
            $table->text('description')->nullable();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('lieu')->nullable();
            $table->enum('statut', ['en_cours', 'termine', 'valide', 'refuse'])->default('en_cours');
            $table->text('observation_admin')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('stages'); }
};
