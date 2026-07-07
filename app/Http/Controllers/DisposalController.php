<?php

namespace App\Http\Controllers;

use App\Models\DisposalLot;
use App\Models\Encherissement;
use App\Models\DisposalArticle;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class DisposalController extends Controller
{

    public function __construct()
	{
       // View::share($this->loadVars());
	}
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        Session::forget('notify');
        $data['res'] = DisposalLot::where('statut', 'ACTIVE')
            ->orderBy('date_cloture')
            ->get();

        $data['pageTitle'] = 'Toutes les Ventes aux Enchères | IRC';

	return view('disposal.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data['res'] = array();
        Session::forget('notify');
        $categ = DisposalLot::where('slug', $id)
            ->where('statut', 'ACTIVE')
            ->firstOrFail();

        $data['res'] = DisposalArticle::where([['disposal_lots_id',$categ->id],['etat',1]])
        ->when(request()->emplacement, function ($query, $emplacement) {
            $query->where('emplacement', $emplacement);
        })
        ->when(request()->condition, function ($query, $condition) {
            $query->where('condition', $condition);
        })
        ->when(request()->type_equipement, function ($query, $type_equipement) {
            $query->where('type_equipement','like', $type_equipement);
        })
        ->when(request()->model, function ($query, $model) {
            $query->where('model', $model);
        })
        ->when(request()->marque, function ($query, $marque) {
            $query->where('marque', $marque);
        })
        ->when(request()->search, function ($query, $search) {
            $query->where('numero_actif', $search);
        })
        ->when(request()->nom, function ($query, $nom) {
            $query->where('nom', $nom);
        })
        ->with('lot')
        ->withMax('encherissements', 'encherisseur_offre')
        ->paginate(20)->withQueryString();

        $data['pageTitle'] = $categ->name;
        return view('disposal.categorie',$data);

    }

    public function detail($id,$slug)
    {

        $data['res'] = array();

        $data['res'] = DisposalArticle::where('slug',$slug)
            ->with('lot')
            ->withMax('encherissements', 'encherisseur_offre')
            ->first();

        if (!$data['res']) {
            abort(404);
        }

        $data['pageTitle'] = $data['res']->nom;
        return view('disposal.show',$data);

    }

    public function storeOffre(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer', 'exists:disposal_articles,id'],
            'encherisseur_offre' => ['required', 'numeric'],
            'encherisseur_qte' => ['required', 'integer', 'min:1'],
        ]);

        $user = Auth::user();

        $meilleureOffre = Encherissement::where('disposal_articles_id', $request->id)
            ->max('encherisseur_offre');

        if ($meilleureOffre !== null && (float) $request->encherisseur_offre <= (float) $meilleureOffre) {
            $notify[] = [
                'type' => 'warning',
                'message' => 'Votre offre doit etre superieure au meilleur prix actuel de ' . number_format((float) $meilleureOffre, 0, ',', ' ') . ' FCFA.'
            ];

            return back()->with('notify', $notify);
        }

        $enchere = new Encherissement();
        $enchere->encherisseur_nom = $user->name;
        $enchere->encherisseur_prenom = $user->prenom;
        $enchere->encherisseur_email = $user->email;
        $enchere->encherisseur_contact = $user->phone;
        $enchere->encherisseur_offre = $request->encherisseur_offre;
        $enchere->encherisseur_qte = $request->encherisseur_qte;
        $enchere->disposal_articles_id = $request->id;
        $enchere->user_id = $user->id;
        $enchere->save();
        if($enchere->id){
            $notify[] = [
                'type' => 'success', // success, error, warning, info
                'message' => 'Votre offre a été enregistrée avec succès'
            ];
        }else{
            $notify[] = [
                'type' => 'error', // success, error, warning, info
                'message' => 'Une erreur s\'est produite lors de l\'enregistrement de votre offre'
            ];
        }

        return back()->with('notify', $notify);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
