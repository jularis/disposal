<?php

namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

class RechercheController extends Controller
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
       
	return redirect('/'); 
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
        $searchText =  request('searchText');
        $data['liste'] = array();
        $data['liste'] = DB::table('articles as a') ->select('a.*','name','c.slug as slugcat','parent_id')
        ->join('categories as c','a.category_id','=','c.id') 
        ->where(function ($query) use ($searchText) {
                $query->where('a.etat',1) 
                      ->orWhere('a.title','like',"%$searchText%")
                      ->orWhere('a.body','like',"%$searchText%")
                      ->orWhere('a.excerpt','like',"%$searchText%");
            }) 
        ->orderby('a.id','desc')
        ->get();

        if(!empty($data['liste'])){ 

            $data['pageTitle'] = "Recherche : ".ucfirst($searchText) ;

            return view('search',$data);
        }else{
            return redirect('/');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
