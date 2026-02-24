<?php

namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

class ZonesController extends Controller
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
        $data['pageTitle'] ="Nos zones d'intervention";
 
        $data['liste']=DB::table('zones as z')
                            ->where([ 
                                ['z.parent_id',null]
                                ])
                            ->get();
         
       $likeCriteria='';
        
           if(request('categ1')){
               $categ1=request('categ1'); 
                
               $intervalle=$this->findc->categoriesID(array('tables'=>"categories_agences",'conditions'=>"categories_agences_id='$categ1'"));

               $likeCriteria ="AND (a.categories_agences_id IN ($intervalle))";
               $data['categorie1']=$this->findc->find(array('tables'=>"categories_agences_translations ct, categories_agences ca",'conditions'=>"ct.categories_agences_id=ca.categories_agences_id and parent_id='$categ1'")); 
               $data['liste'] = $data['categorie1'];
               $data['liste1'] = $this->findc->find(array('tables'=>"categories_agences_translations ct, categories_agences ca",'conditions'=>"ct.categories_agences_id=ca.categories_agences_id and ca.categories_agences_id='$categ1'"));

                    if(request('categ2')){
                        $categ2=request('categ2'); 
                        $intervalle=$this->findc->categoriesID(array('tables'=>"categories_agences",'conditions'=>"categories_agences_id='$categ2'"));
                        $likeCriteria ="AND (a.categories_agences_id IN ($intervalle))";
                        $data['categorie2']=$this->findc->find(array('tables'=>"categories_agences_translations ct, categories_agences ca",'conditions'=>"ct.categories_agences_id=ca.categories_agences_id and parent_id='$categ2'"));
                        $data['liste'] = $data['categorie2'];
                        $data['liste1'] = $this->findc->find(array('tables'=>"categories_agences_translations ct, categories_agences ca",'conditions'=>"ct.categories_agences_id=ca.categories_agences_id and ca.categories_agences_id='$categ2'"));
                            if(request('categ3')){
                                $categ3=request('categ3');
                                $intervalle=$this->findc->categoriesID(array('tables'=>"categories_agences",'conditions'=>"categories_agences_id='$categ3'"));
                                    $likeCriteria ="AND (a.categories_agences_id IN ($intervalle))";
                                $data['categorie3']=$this->findc->find(array('tables'=>"categories_agences_translations ct, categories_agences ca",'conditions'=>"ct.categories_agences_id=ca.categories_agences_id and parent_id='$categ3'"));
                                $data['liste'] = $data['categorie3'];
                                $data['liste1'] = $this->findc->find(array('tables'=>"categories_agences_translations ct, categories_agences ca",'conditions'=>"ct.categories_agences_id=ca.categories_agences_id and ca.categories_agences_id='$categ3'"));
                                if(request('categ4')){
                                    $categ4=request('categ4'); 
                                    $intervalle=$this->findc->categoriesID(array('tables'=>"categories_agences",'conditions'=>"categories_agences_id='$categ4'"));
                                    $likeCriteria ="AND (a.categories_agences_id IN ($intervalle))";
                                    $data['categorie4']=$this->findc->find(array('tables'=>"categories_agences_translations ct, categories_agences ca",'conditions'=>"ct.categories_agences_id=ca.categories_agences_id and parent_id='$categ4'"));
                                    $data['liste'] = $data['categorie4'];
                                    $data['liste1'] = $this->findc->find(array('tables'=>"categories_agences_translations ct, categories_agences ca",'conditions'=>"ct.categories_agences_id=ca.categories_agences_id and ca.categories_agences_id='$categ4'"));
                                }
                            }
                        }
       }
                    

      return view("zone", $data);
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
