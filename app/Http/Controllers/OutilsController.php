<?php

namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

class OutilsController extends Controller
{
   
	public function __construct()
	{ 
        View::share($this->loadVars()); 
	}
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['pageTitle'] = 'Nos Outils';
       
        $data['res'] = DB::table('telechargements as t')  
        ->where([['t.etat','=',1]])
        ->orderBy('t.id','desc')
        ->get(); 

   return view("outils", $data); 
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
    public function show($id,$text)
    { 
        if (!is_numeric($id) || $id <= 0) {
            return redirect()->route('home'); 
        }  
        if ($text == null) {
            return redirect()->route('home'); 
        }
        $res=$this->findc->find(array('tables'=>"telechargements",'conditions'=>"Etat=1 and telechargements_id='$id'",'order'=>"telechargements_id DESC")); 
 
					if(count($res))
					{  
						$data['pageTitle'] = $res[0]->Titre; 
 
					$file_path= asset('images/telechargements/'.$res[0]->Image);

					$data['fbTitre'] = $res[0]->Titre;
						$data['fbUrl'] = url('/outils/'.$res[0]->Fichier);
						$data['fbImage'] = asset('images/telechargements/max/'.$res[0]->Image); 
						 
            return Redirect::to($file_path);
        			}
        			else
        			{
        			return redirect()->route('outils');
        			}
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
