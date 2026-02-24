<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Encherissement extends Model
{
	protected $fillable = [
		'encherisseur_nom',
		'encherisseur_prenom',
		'encherisseur_email',
		'encherisseur_contact',
		'encherisseur_offre',
		'encherisseur_qte',
		'disposal_articles_id',
		'user_id',
	];

	public function article()
	{
		return $this->belongsTo(DisposalArticle::class, 'disposal_articles_id');
	}
}
