<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class FormationsController extends Controller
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
        $data['res'] = DB::table('articles as a') 
                    ->join('categories as c','a.category_id','=','c.id')
                    ->select('a.*','name','c.slug as slugcat','parent_id')
                    ->where([
                        ['a.etat','1'],
                        ['c.parent_id','3']
                        ]) 
                    ->orderby('a.id','desc')
                    ->paginate(10); 

        $data['pageTitle'] = 'Nos formations | PRO-Jeunes'; 

        return view('formations.index',$data);
        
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
        $data['res'] = '';
        $data['res'] = DB::table('articles as a')
                ->join('categories as c','a.category_id','=','c.id')
                ->select('a.*','name','c.slug as slugcat','parent_id')
                ->where([
                    ['a.etat','1'],
                    ['c.slug',$id]
                    ])
                ->orderby('a.id','desc') 
                ->get();

        if(!empty($data['res']) && count($data['res']) >1){
            $data['pageTitle'] = 'Nos formations | '.$data['res'][0]->name; 
            return view('formations.index',$data);
        }else{

            if(count($data['res'])==0){ $data['res'] = '';  $data['pageTitle'] = 'Nos formations | PRO-Jeunes';}
            else {$data['res'] = $data['res'][0];
            $data['pageTitle'] = 'Nos formations | '.$data['res']->title;}

            return view('formations.show',$data);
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
