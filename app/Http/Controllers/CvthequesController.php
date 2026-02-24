<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View; 
use App\Cvtheque;
use App\Ville;

class CvthequesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
	{ 
        View::share($this->loadVars()); 
	}

    public function index(Request $request)
    {
        //
        $data=array();
        $data['liste'] = Cvtheque::orderby('id','desc')->paginate(20);
        $data['villes'] = Ville::get();

        if($request->has('search')) {
             
        $filters = [ 
            'residence' =>$request->residence,
            'genre' =>$request->genre,
            'searchText' =>$request->searchText,
        ]; 
        
        $resulsrequest = DB::table('cvtheques')->where(function ($query) use ($filters) {

            if($filters['searchText']) {
                $query->orWhere('nom', 'like', '%'.$filters['searchText'].'%');
                $query->orWhere('description', 'like', '%'.$filters['searchText'].'%');
                $query->orWhere('poste', 'like', '%'.$filters['searchText'].'%');
                $query->orWhere('email', 'like', '%'.$filters['searchText'].'%');
              }
               
              if($filters['genre']) {
                    $query->where('genre', '=', $filters['genre']);
                }
            if($filters['residence']) {
                  $query->where('residence', '=', $filters['residence']);
              }

    });
     
    $data['liste'] = $resulsrequest->select('*')->orderby('id','desc')->paginate(20); 
    $nombre = count($data['liste']);
    request()->session()->flash('success',"Nous avons trouvé $nombre élément(s) à votre recherche.");

    }
        $data['pageTitle'] = 'CVTHEQUE | PRO-Jeunes'; 

        return view('cvtheques.index',$data);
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
      $data=array();
        $res = Cvtheque::where('slug',$id)->first();
        if($res !=null){
            $data['pageTitle'] = $res->nom;
            $data['res'] = $res;
            DB::table('cvtheques')->where('slug', $id)->increment('visites',1);
            if(request()->has('download')) {
          
                if(request()->download=='pdf'){
            $headers = ['Content-Type: application/pdf'];  
      
            $file = json_decode($res->cv);
            $file = $file[0];
            $file_path =  storage_path('app/public/'.$file->download_link); 
            $fileName = Str::slug($res->nom,'-').'.pdf';
            
            return response()->download($file_path, $fileName, $headers); 
                }
            }
        }else{
            return redirect()->route('cvtheques.index')
                        ->with('success','Le fichier n\'a pas été trouvé');
        }
        
        return view('cvtheques.show', $data);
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
