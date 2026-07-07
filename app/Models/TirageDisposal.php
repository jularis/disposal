<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TirageDisposal extends Model
{
    protected $table = 'tirage_disposals';

    protected $fillable = [
        'disposal_article_id',
        'staff_id',
        'drawn_at',
    ];

    protected $casts = [
        'drawn_at' => 'datetime',
    ];

    public function article()
    {
        return $this->belongsTo(DisposalArticle::class, 'disposal_article_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
