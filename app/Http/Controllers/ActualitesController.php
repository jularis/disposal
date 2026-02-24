<?php

namespace App\Http\Controllers;
 
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View; 

class ActualitesController extends Controller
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
        
        $data['res'] = DB::table('articles as a') ->select('a.*','name','c.slug as slugcat','parent_id')
        ->join('categories as c','a.category_id','=','c.id')
        ->where([
            ['a.etat','1'],
            ['c.id','12'],
            ['a.programme','<=',NOW()]
            ]) 
        ->orderby('a.id','desc')
        ->paginate(15);
        $data['pageTitle'] = 'Actualités | PRO-Jeunes';  
 
	return view('actualites.index', $data);  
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
        $data['res'] = DB::table('articles as a') ->join('categories as c','a.category_id','=','c.id')
        ->select('a.*','name','c.slug as slugcat','parent_id')
        ->where([
            ['a.etat','1'],
            ['c.slug',$id],
            ['a.programme','<=',NOW()]
            ])
        ->orWhere('a.slug', $id)
        ->orderby('a.id','desc') 
        ->get();
        
        
        if(!empty($data['res']) && count($data['res']) >1){
            $data['res'] = DB::table('articles as a') ->join('categories as c','a.category_id','=','c.id')
        ->select('a.*','name','c.slug as slugcat','parent_id')
        ->where([
            ['a.etat','1'],
            ['c.slug',$id],
            ['a.programme','<=',NOW()]
            ])
        ->orderby('a.id','desc') 
        ->paginate(15);

            $data['pageTitle'] = 'Actualites | '.$data['res'][0]->name;
            return view('actualites.index',$data);
        }else{
            
            if(count($data['res'])==0) {$data['res'] = array(); $data['pageTitle'] = 'Actualites | PRO-Jeunes';}
            else { 
                
                $data['res']=$data['res'][0];  
                $data['pageTitle'] = 'Actualites | '.$data['res']->title;
                
                $visites=$data['res']->visites+1;

                $data['fbTitre'] = $data['res']->title;
                $data['fbUrl'] = url('actualites/'.$data['res']->slug);
                $data['fbImage'] = asset('storage/app/public/'.$data['res']->image);
                $data['fbDescription'] = Str::limit(strip_tags($data['res']->body),160);

                $affected = DB::table('articles')
              ->where('id', $data['res']->id)
              ->update(['visites' => $visites]);

                $data['categ_plus'] = DB::table('articles as a')
                ->join('categories as c','a.category_id','=','c.id')
                ->select('a.*','name','c.slug as slugcat','parent_id')
                ->where([
                    ['a.etat','1'],
                    ['a.slug', '!=', $id],
                    ['c.id',$data['res']->category_id],
                    ['a.programme','<=',NOW()]
                    ])
                ->orderby('a.id','desc')
                ->limit(5)
                ->get();
            }

            return view('actualites.show',$data);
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
