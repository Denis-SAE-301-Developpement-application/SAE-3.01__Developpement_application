<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contenu extends Model
{
    protected $table = 'contenus' ; /* Définir la table qui sera utiliser */
    
    /* Définir la conversion des données extrait vers des flottants */
    protected $casts = [ 
        'valence' => 'float',
        'arousal' => 'float',
    ] ;
}




