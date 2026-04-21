<?php
// database/migrations/2024_01_01_000005_create_offres_stage_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('offres_stage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->onDelete('cascade');
            $table->string('titre');
            $table->text('description');
            $table->text('competences')->nullable();
            $table->string('duree'); // ex: "3 mois", "6 semaines"
            $table->string('lieu')->nullable();
            $table->string('remuneration')->nullable();
            $table->date('date_limite');
            $table->enum('statut', ['ouverte', 'fermee', 'pourvue'])->default('ouverte');
            $table->integer('nb_postes')->default(1);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('offres_stage'); }
};
