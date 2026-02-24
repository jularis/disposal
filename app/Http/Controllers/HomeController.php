<?php

namespace App\Http\Controllers; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $data = array();
        $data['pageTitle'] = 'PRO-Jeunes : Bienvenue sur notre site'; 
         
        $data['agendas'] = DB::table('agendas as a')
        ->join('villes as v','a.ville_id','=','v.id') 
        ->where([['a.etat','=',1]])
        ->orderBy('a.id','desc')
        ->limit(6)
        ->get(); 
        
        $data['une'] =  DB::table('articles as a')
                            ->join('categories as c','a.category_id','=','c.id')
                                ->select('a.*','name','c.slug as slugcat','c.id as idcat') 
                                ->where([
                                    ['a.etat','1'], 
                                    ['a.image','!=',''],
                                    ['a.programme','<=',NOW()]
                                    ]) 
                                    ->orderby('id','desc') 
                                    ->limit(6)
                                    ->get();
        $data['videos'] =  DB::table('articles as a')
                            ->join('categories as c','a.category_id','=','c.id')
                                ->select('a.*','name','c.slug as slugcat','c.id as idcat') 
                                ->where([
                                    ['a.etat','1'],
                                    ['c.id','11'],
                                    ['a.image','!=',''],
                                    ['a.programme','<=',NOW()]
                                    ])  
                                    ->orderby('id','desc') 
                                    ->limit(7)
                                    ->get();

        $data['photos'] =  DB::table('articles as a')
                            ->join('categories as c','a.category_id','=','c.id')
                                ->select('a.*','name','c.slug as slugcat','c.id as idcat') 
                                ->where([
                                    ['a.etat','1'],
                                    ['c.id','10'],
                                    ['a.image','!=',''],
                                    ['a.programme','<=',NOW()]
                                    ])  
                                    ->orderby('id','desc') 
                                    ->limit(6)
                                    ->get();

        $data['actualites'] =  DB::table('articles as a')
                            ->join('categories as c','a.category_id','=','c.id')
                                ->select('a.*','name','c.slug as slugcat','c.id as idcat') 
                                ->where([
                                    ['a.etat','1'],
                                    ['c.id','12'],
                                    ['a.image','!=',''],
                                    ['a.programme','<=',NOW()]
                                    ])  
                                    ->orderby('id','desc') 
                                    ->limit(6)
                                    ->get();


        $data['opportunite'] =  DB::table('articles as a')
                            ->join('categories as c','a.category_id','=','c.id')
                                ->select('a.*','name','c.slug as slugcat','c.id as idcat') 
                                ->where([
                                    ['a.etat','1'],
                                    ['c.id','19'],
                                    ['a.image','!=',''],
                                    ['a.programme','<=',NOW()]
                                    ])  
                                    ->orderby('id','desc') 
                                    ->limit(8)
                                    ->get();
                                    
        $data['formations'] =  DB::table('articles as a')
                            ->join('categories as c','a.category_id','=','c.id')
                                ->select('a.*','name','c.slug as slugcat','c.id as idcat') 
                                ->where([
                                    ['a.etat','1'],
                                    ['c.parent_id','3'],
                                    ['a.image','!=',''],
                                    ['a.programme','<=',NOW()]
                                    ])  
                                    ->orderby('id','asc') 
                                    ->limit(4)
                                    ->get();

                                if(Cookie::get('msgHome') ==null)
                                {
                                Cookie::queue('msgHome', 'yes', 5);
                                }
         
                            
        return view('home', $data);
    }
    public function sitemap()
    {
          
         
        $sitemap_file_path =  base_path('sitemap.xml'); 
        if (file_exists($sitemap_file_path))
        {
            unlink($sitemap_file_path);
        }
        

        $donnees ='<?xml version="1.0" encoding="UTF-8"?>
                <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
 
$articles = Post::select('posts.*','name','c.slug as slugcat','c.id as idcat','c.parent_id')
->join('categories as c','posts.category_id','=','c.id')
->where([
    ['posts.status','1']
    ])
->orderby('id','desc') 
->get();
 
        foreach ($articles as $row) {
            if($row->parent_id !=NULL) {
                 
                $categorie = FindsubmitController::findContentParent($row->parent_id);
            }
            else {
                $categorie = $row->slugcat;
            }

            $donnees .='
            <url>
      <loc>' . url($categorie.'/'.$row->slugcat). '</loc>
      <changefreq>daily</changefreq> 
      <priority>0.1</priority>
            </url>';
            }

$catego = Category::select('categories.*') ->whereNull(['parent_id'])->get();
foreach ($catego as $row) {
   

    $donnees .='
    <url>
<loc>' . url($row->slug). '</loc>
<changefreq>daily</changefreq> 
<priority>0.1</priority>
    </url>';
    }
        $donnees .='</urlset>';
        // Ecriture du fichier XML du sitemap 
        file_put_contents($sitemap_file_path, $donnees);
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
