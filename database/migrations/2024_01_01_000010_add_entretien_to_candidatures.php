<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('candidatures', function (Blueprint $table) {
            $table->dateTime('date_entretien')->nullable()->after('motif_refus');
            $table->string('lieu_entretien')->nullable()->after('date_entretien');
            $table->string('lien_entretien')->nullable()->after('lieu_entretien'); // lien visio optionnel
        });
    }
    public function down(): void
    {
        Schema::table('candidatures', function (Blueprint $table) {
            $table->dropColumn(['date_entretien', 'lieu_entretien', 'lien_entretien']);
        });
    }
};
