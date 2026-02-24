<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Category;
use Illuminate\Support\Facades\DB;

class FindsubmitController extends Controller
{
   static public function findContent($id){
        $categ = Category::select('name','id','slug')
                       ->where('id',$id)
                       ->first();
        
    return $categ->name;
    }

    static public function findContentParent($id){
        $categ = Category::select('name','id','slug')
                       ->where('id',$id)
                       ->first();
        
    return $categ->slug;
    }

    static public function searchurl($id)
        {

    $url=array();
         $data='';
        do{
             
            $data = Category::select('*')
                       ->where('id',$id)
                       ->first();

            $id=$data->parent_id;
            $url[]=$data->slug; 

        }while($id !=null);
        
         
        return array_reverse($url);
    }
}
