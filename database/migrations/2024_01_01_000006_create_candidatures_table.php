<?php
// database/migrations/2024_01_01_000006_create_candidatures_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('etudiants')->onDelete('cascade');
            $table->foreignId('offre_id')->constrained('offres_stage')->onDelete('cascade');
            $table->string('cv_path')->nullable();
            $table->string('lettre_path')->nullable();
            $table->text('message')->nullable();
            $table->enum('statut', ['en_attente', 'acceptee', 'refusee', 'selectionnee'])->default('en_attente');
            $table->text('motif_refus')->nullable();
            $table->timestamp('date_postulation')->useCurrent();
            $table->unique(['etudiant_id', 'offre_id']);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('candidatures'); }
};
