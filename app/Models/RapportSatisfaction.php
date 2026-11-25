<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** Rapport de satisfaction publié par une application connectée (KalanNet) : chiffres affichés sur la page Témoignages. */
#[Fillable(['application', 'total', 'moyenne', 'pct_satisfaits', 'nb_ecoles', 'repartition', 'points_forts', 'depuis', 'jusqua', 'publie_at'])]
class RapportSatisfaction extends Model
{
    protected $table = 'rapports_satisfaction';

    protected function casts(): array
    {
        return [
            'total' => 'integer', 'moyenne' => 'float', 'pct_satisfaits' => 'integer', 'nb_ecoles' => 'integer',
            'repartition' => 'array', 'points_forts' => 'array', 'depuis' => 'date', 'jusqua' => 'date', 'publie_at' => 'datetime',
        ];
    }

    /** Ancre de son bloc sur la page Témoignages (lien à partager). */
    public function ancre(): string
    {
        return 'satisfaction-'.Str::slug($this->application);
    }
}
