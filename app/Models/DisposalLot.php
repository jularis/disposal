<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class DisposalLot extends Model
{
    public function article()
    {
        return $this->hasMany(DisposalArticle::class,'disposal_lots_id');
    }
}
