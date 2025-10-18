<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('Materiels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('marque')->nullable();  
            $table->string('modele')->nullable();   
            $table->string('sn')->nullable();  
            $table->string('adresseMac')->nullable();  
            $table->string('adresseIp')->nullable();  
            $table->string('ram')->nullable();  
            $table->string('disqueDur')->nullable();  
            $table->integer('dureeAmortissement')->nullable(); 
            $table->string('utiliserpar')->nullable();  
            $table->text('commentaire')->nullable();  
            $table->string('statut')->nullable();  
            $table->date('dateUtilisation')->nullable(); 
            $table->date('dateFinUtilisation')->nullable(); 
            $table->unsignedBigInteger('type_materiel_id');
            $table->foreign('type_materiel_id')->references('id')->on('type_materiels')->onDelete('cascade');
            $table->unsignedBigInteger('etat_materiel_id');
             $table->foreign('etat_materiel_id')->references('id')->on('etat_materiels')->onDelete('cascade');
            $table->unsignedBigInteger('site_id');
            $table->foreign('site_id')->references('id')->on('sites')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Materiel');
    }
};
