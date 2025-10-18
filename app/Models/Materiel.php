<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'marque',
        'modele',
        'sn',
        'adresseMac',
        'adresseIp',
        'ram',
        'disqueDur',
        'dureeAmortissement',
        'utiliserpar',
        'commentaire',
        'statut',
        'dateUtilisation',
        'dateFinUtilisation',
        'type_materiel_id',
        'etat_materiel_id',
        'site_id',
    ];

    public function TypeMateriel()
    {
        return $this->belongsTo(TypeMateriel::class, 'type_materiel_id');
    }

    public function EtatMateriel()
    {
        return $this->belongsTo(EtatMateriel::class, 'etat_materiel_id');
    }

    public function Site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }
}
