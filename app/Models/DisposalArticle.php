<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class DisposalArticle extends Model
{
    public function lot()
    {
        return $this->belongsTo(DisposalLot::class,'disposal_lots_id');
    }

    public function encherissements()
    {
        return $this->hasMany(Encherissement::class,'disposal_articles_id');
    }
}
