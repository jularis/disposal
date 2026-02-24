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
        $data['res'] = DisposalLot::get();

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
        $categ = DisposalLot::where('slug', $id)->first();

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
        ->with('lot')->paginate(20)->withQueryString();

        $data['pageTitle'] = $categ->name;
        return view('disposal.categorie',$data);

    }

    public function detail($id,$slug)
    {

        $data['res'] = array();

        $data['res'] = DisposalArticle::where('slug',$slug)->with('lot')->first();

        if (!$data['res']) {
            abort(404);
        }

        $data['pageTitle'] = $data['res']->nom;
        return view('disposal.show',$data);

    }

    public function storeOffre(Request $request)
    {
        //
        $enchere = new Encherissement();
        $enchere->encherisseur_nom = $request->encherisseur_nom;
        $enchere->encherisseur_prenom = $request->encherisseur_prenom;
        $enchere->encherisseur_email = $request->encherisseur_email;
        $enchere->encherisseur_contact = $request->encherisseur_contact;
        $enchere->encherisseur_offre = $request->encherisseur_offre;
        $enchere->encherisseur_qte = $request->encherisseur_qte;
        $enchere->disposal_articles_id = $request->id;
        if (Auth::check()) {
            $enchere->user_id = Auth::id();
        }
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
