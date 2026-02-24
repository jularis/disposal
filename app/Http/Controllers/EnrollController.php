<?php

namespace App\Http\Controllers;

 
use App\FindModel;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class EnrollController extends Controller
{
   
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['pageTitle'] = "ESPACE DE PRE-ENREGISTREMENT ET ENREGISTREMENT";
        
        return view('enrollement.index', $data);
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
    public function identification()
    {
        $data['pageTitle'] = "VERIFICATION DU CODE D'ENREGISTREMENT";

        if(request('accesskey'))
        {
            $key = strtoupper(request('accesskey'));
           $result = DB::table('beneficiaires_preinscrits')->where('reg_keyaccess', $key)->exists();
           
           if($result){
            $encrypted = Crypt::encryptString($key); 
            $res = DB::table('beneficiaires_preinscrits')->where('reg_keyaccess', $key)->first();
            $date2 = $res->pre_reg_date; 
            $date2 = explode('-',$date2); 
           
            $nbjours = round((time()-mktime (0,0,0,$date2[1],$date2[2],$date2[0]))/(60*60*24),0);
          
            if($nbjours>=5){
                $count = DB::table('beneficiaires_inscrits')->where('reg_keyaccess', $key)->count();
                if($count){
                    session()->flash('error',"Desolé! Votre code d'inscription a deja été utilisé par une autre personne!");
                return redirect('/enroll/identification');
                }else{
                    return redirect('/enroll/enregistrement?key_token='.$encrypted);
                }
                
            }else{
                if($nbjours==0){$jours = '05';}
                if($nbjours==1){$jours = '04';}
                if($nbjours==2){ $jours = '03';}
                if($nbjours==3){ $jours = '02';}
                if($nbjours==4){ $jours = '01';}
                session()->flash('error',"Votre code d'inscription sera valable dans $jours jour(s) !<br> Veuillez revenir dans $jours jour(s) pour faire votre inscription.");
            return redirect('/enroll/identification');
            }
             
           }else{
            session()->flash('error',"Votre code d'inscription n'existe pas dans notre base de données!");
            return redirect('/enroll/identification');
           }
            
        }

        return view('enrollement.identification', $data);
    }
    public function preenrolement()
    {
        $data['pageTitle'] = "FORMULAIRE DE PRE-ENREGISTREMENT";
        $data['situation']=$this->findc->find(array('tables'=>"situation"));
		$data['typepiece']=$this->findc->find(array('tables'=>"typepiece"));
		$data['commune']=$this->findc->find(array('tables'=>"commune"));
		$data['nationalite']=$this->findc->find(array('tables'=>"nationalite"));
		$data['region']=$this->findc->find(array('tables'=>"region",'conditions'=>"region_id IN (1,27,29,30)"));
		$data['secteur']=$this->findc->find(array('tables'=>"secteur"));
		$data['secteur2']=$this->findc->find(array('tables'=>"secteur",'conditions'=>"secteur_nom !='Autre'"));
        $data['secteur3']=$this->findc->find(array('tables'=>"secteur2",'conditions'=>"secteur2_id NOT IN (5)"));  
		$data['niveau']=$this->findc->find(array('tables'=>"niveau")); 
		$data['relation']=$this->findc->find(array('tables'=>"relation")); 
        return view('enrollement.preenregistrement', $data);
    }

    
    public function enregistrement()
    {
        // if(!isset($_GET['key_token'])){ return redirect('enroll'); } 

        // if(request('key_token'))
        //     {
        //         $encrypted = request('key_token');
        //         try { 
        //             $key = Crypt::decryptString($encrypted);
        //         } catch (DecryptException $e) {
        //             session()->flash('error',"Votre code d'inscription n'existe pas dans notre base de données!");
        //             return redirect('/enroll/identification');
        //         }
                 
        //        $result = DB::table('beneficiaires_preinscrits')->where('reg_keyaccess', $key)->exists(); 
        //        if(!$result){
        //         session()->flash('error',"Votre code d'inscription n'existe pas dans notre base de données!");
        //         return redirect('/enroll/identification');
        //        }else{
        //         $data['benef'] = DB::table('beneficiaires_preinscrits')->where('reg_keyaccess', $key)->first();
        //        }
                
        //     }

        $data['pageTitle'] = "FORMULAIRE D'ENREGISTREMENT"; 
        $data['situation']=DB::table('situation')->get();
		$data['typepiece']=DB::table('typepiece')->get();
		$data['commune']=DB::table('commune')->get();
		$data['nationalite']=DB::table('nationalite')->get();
		$data['region']=DB::table('region')->WhereIn('region_id',[1,29])->get();
		$data['secteur']=DB::table('secteur')->get();
		$data['secteur2']=DB::table('secteur')->where('secteur_nom','<>','Autre')->get();
        $data['secteur3']=DB::table('secteur2')->whereNotIn('secteur2_id',[5])->get();
        $data['secteur4']=DB::table('secteur3')->get(); 
		$data['niveau']=DB::table('niveau')->get();
		$data['soutien']=DB::table('soutien')->get();
		$data['lienchef']=DB::table('lienchef')->get();
		$data['impression']=DB::table('impression')->get();
		$data['forme']=DB::table('forme')->get();
		$data['structures']=DB::table('structures')->get();
		$data['prets']=DB::table('prets')->get();
		$data['traitement']=DB::table('traitement')->get();
		$data['avis']=DB::table('avis')->get();
		$data['initiative']=DB::table('initiative')->get();
		$data['jugement']=DB::table('jugement')->get();
		$data['utiletelephone']=DB::table('utiletelephone')->get();
		$data['activitesgroupe']=DB::table('activitesgroupe')->get();
		$data['reseauxsociaux']=DB::table('reseauxsociaux')->get();
		$data['usagereseaux']=DB::table('usagereseaux')->get();
        $data['epargne']=DB::table('epargne')->get();
        $data['sources']=DB::table('source')->get();
        $data['qualifications']=DB::table('qualification')->get();
        $data['activites']=DB::table('activites')->get();
        $data['relation']=DB::table('relation')->whereNotIn('relation_id',[13])->get(); 
        return view('enrollement.enregistrement', $data);
    }
    static public function verifage($slug){
        $date = str_replace("-","/", $slug);
       // $age = Age($date);

       $am = explode('/', $date);
//        $auj= explode('/', gmdate('d/m/Y'));
// $timestampAM = mktime(0,0,0,$am[1],$am[0],$am[2]);
// $timestampAUJ = mktime(0,0,0,$auj[1],$auj[0],$auj[2]);
// $age = $timestampAUJ - $timestampAM;
$date=$am[0].'-'.$am[1].'-'.$am[2];
        //return  round(((time() - strtotime($date)) / 3600 / 24 / 365.25),2);
        return   (time() - strtotime($date)) / 3600 / 24 / 365.25;
    }
     
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function savepreenroll()
    {
        $somme = 0;
        $benef = DB::table('beneficiaires_preinscrits')->where('pre_reg_date','>','2020-04-10')->get();
        foreach($benef as $resu){
            $accesskey = $resu->reg_keyaccess;
            $count = DB::table('beneficiaires_inscrits')->where('reg_keyaccess', $accesskey)->count();
            if(!$count){
                
                    $newDate1 = date("dmy", strtotime($resu->pre_reg_birthday));
                    $reg_pj_id = Str::limit($resu->pre_reg_region,3,'').'/'.Str::limit($resu->reg_first_name,1,'').Str::limit($resu->reg_last_name,1,'').'/'.$newDate1.'/'.strtoupper(Str::random(4));
       $owner_name = 'pj_cohorte5_reg_'.Str::slug($resu->pre_reg_commune, '_');
                $datas = array(
                    "caseid"=>$resu->caseid ?? '---',
                    "reg_keyaccess"=>$accesskey ?? '',
                    "reg_last_name"=>strtoupper($resu->reg_last_name) ?? '---',
                    "reg_first_name"=>strtoupper($resu->reg_first_name) ?? '',
                    "reg_name_concat"=>strtoupper($resu->reg_last_name).' '.strtoupper($resu->reg_first_name) ?? '---',
                    "reg_gender"=>$resu->pre_reg_sexe ?? '---',
                    "reg_birthdate"=>$resu->pre_reg_birthday ?? '---',
                    "reg_age"=>$resu->pre_reg_age ?? '---',
                    "reg_phone"=>$resu->pre_reg_contact1 ?? '---',
                    "reg_phone_second"=>$resu->pre_reg_contact2 ?? '---',
                    "reg_email"=> '---',
                    "reg_personne_repondant_last_name"=>strtoupper($resu->pre_reg_nom_repondant) ?? '',
                    "reg_phone_personne_repondant"=>$resu->pre_reg_repondant,
                    "reg_phone_second_personne_repondant"=>'---',
                    "reg_personne_repondant_lien2"=>$resu->pre_reg_lien_rep ?? '---',
                    "reg_confidentiality"=>'yes',
                    "reg_consent"=>'yes',
                    "reg_complete"=>'yes',
                    "reg_region"=>$resu->pre_reg_region ?? '---',
                    "reg_commune"=>$resu->pre_reg_commune ?? '---',
                    "reg_quartier"=>strtoupper($resu->pre_reg_quartier) ?? '---',
                    "reg_quartier_precision"=>'---',
                    "reg_nationality"=> '---',
                    "reg_inscription_ecole"=>'---',
                    "reg_niveau_education"=> '---', 
                    "reg_pj_id"=>$reg_pj_id ?? '---',  
                    "enroll_pathway"=>'---', 
                    "name"=>$reg_pj_id ?? '---',
                    "reg_numero_cohorte"=>4,
                    "owner_name"=>$owner_name ?? '---',
                    "reg_official_id"=>'---',
                    "reg_official_id_other"=>'---', 
                    "reg_source_information"=>'RTI,Reseaux sociaux,Site web',
                    "reg_registration_type"=>'Site web',
                    "reg_date"=>$resu->pre_reg_date,
                    "reg_dateauto"=>$resu->pre_reg_dateauto
                    ); 
                  
                    $lastID = DB::table('beneficiaires_inscrits') 
                               ->insert($datas);
                $somme++;
            }
        }
        return "Vous avez enregistre $somme beneficiaires.";
    }
    public function store(Request $request)
    {
        $data['pageTitle'] = "FORMULAIRE D'ENREGISTREMENT";

        if(isset($_POST) && !empty($_POST))
        {

            // if(request('accesskey'))
            // {
            //     $encrypted = request('accesskey');
            //     try { 
            //         $key = Crypt::decryptString($encrypted);
            //     } catch (DecryptException $e) {
            //         session()->flash('error',"Votre code d'inscription n'existe pas dans notre base de données!");
            //         return redirect('/enroll/identification');
            //     }
                 
            //    $result = DB::table('beneficiaires_preinscrits')->where('reg_keyaccess', $key)->exists();
               
            //    if(!$result){
            //     session()->flash('error',"Votre code d'inscription n'existe pas dans notre base de données!");
            //     return redirect('/enroll/identification');
            //    }else{
            //     $count = DB::table('beneficiaires_inscrits')->where('reg_keyaccess', $key)->count();
            //     if($count){
            //         session()->flash('error',"Desolé! Votre code d'inscription a deja été utilisé par une autre personne!");
            //     return redirect('/enroll/identification');
            //     }
            //    }
                
            // }
        $cohorte = 6;
        $_POST['date_ins']=gmdate('d/m/Y');
         $_POST['heure_ins']=gmdate('H:i:s');
         $date = explode('/',$_POST['datenais']);
         $_POST['datenais']  = $date[2].'-'.$date[1].'-'.$date[0];  
         $_POST['age'] = intval($_POST['age']);
        $newDate1 = date("dmy", strtotime($_POST['datenais']));
         $idreg=$_POST['region'];
		$regio=DB::table("region")->select('region_nom')->where("region_id",$idreg)->first(); 
        $_POST['region']=$regio->region_nom;
        if($_POST['region']=="District autonome d’Abidjan"){$region='ABIDJAN';}
        else{ $region = strtoupper($_POST['region']); }
       $_POST['reg_pj_id'] = Str::limit($region,3,'').'/'.Str::limit($_POST['prenom'],1,'').Str::limit($_POST['nom'],1,'').'/'.$newDate1.'/'.strtoupper(Str::random(4));
       if($idreg==30){$cohorte=1;}
       $_POST['owner_name'] = 'pj_cohorte'.$cohorte.'_reg_'.Str::slug($_POST['commune'], '_');
         if(empty($_POST['telephone1'])){ $_POST['telephone1'] ='99999999'; }
         if(empty($_POST['telephone2'])){ $_POST['telephone2'] ='99999999'; }
         if(empty($_POST['personnetel1'])){ $_POST['personnetel1'] ='99999999'; }
         if(empty($_POST['personnetel2'])){ $_POST['telephone1'] ='99999999'; }
            $datas = array(
            "caseid"=>$_POST['caseid'] ?? '---',
            "reg_keyaccess"=>"" ?? '',
            "reg_last_name"=>strtoupper($_POST['nom']) ?? '---',
            "reg_first_name"=>strtoupper($_POST['prenom']) ?? '',
            "reg_name_concat"=>strtoupper($_POST['prenom']).' '.strtoupper($_POST['nom']) ?? '---',
            "reg_gender"=>$_POST['sexe'] ?? '---',
            "reg_birthdate"=>$_POST['datenais'] ?? '---',
            "reg_age"=>$_POST['age'] ?? '---',
            "reg_phone"=>$_POST['telephone1'],
            "reg_phone_second"=>$_POST['telephone2'],
            "reg_email"=>$_POST['email'] ?? '',
            "reg_personne_repondant_last_name"=>strtoupper($_POST['personne']) ?? '',
            "reg_phone_personne_repondant"=>$_POST['personnetel1'],
            "reg_phone_second_personne_repondant"=>$_POST['personnetel2'],
            "reg_personne_repondant_lien2"=>$_POST['lien'] ?? '---',
            "reg_confidentiality"=>'yes',
            "reg_consent"=>'yes',
            "reg_complete"=>'yes',
            "reg_region"=>$_POST['region'] ?? '---',
            "reg_commune"=>$_POST['commune'] ?? '---',
            "reg_quartier"=>strtoupper($_POST['quartier']) ?? '---',
            "reg_quartier_precision"=>strtoupper($_POST['repereprecis']) ?? '---',
            "reg_nationality"=>$_POST['nationalite'] ?? '---',
            "reg_inscription_ecole"=>$_POST['sitescolaire'] ?? '---',
            "reg_niveau_education"=>$_POST['niveau'] ?? '---', 
            "reg_pj_id"=>$_POST['reg_pj_id'] ?? '---',  
            "enroll_pathway"=>$_POST['soutienforma'] ?? '---', 
            "name"=>$_POST['reg_pj_id'] ?? '---',
            "reg_numero_cohorte"=>$cohorte,
            "owner_name"=>$_POST['owner_name'] ?? '---',
            "reg_official_id"=>$_POST['typepiece'] ?? '---',
            "reg_official_id_other"=>$_POST['typephoto'] ?? '---', 
            "reg_source_information"=>implode(',',$_POST['source']) ?? '---',
            "reg_registration_type"=>'Site web',
            "reg_date"=>gmdate('Y-m-d'),
            "reg_dateauto"=>gmdate('d/m/Y')
            ); 
          
            $lastID = DB::table('beneficiaires_inscrits') 
                       ->insert($datas);
            if($lastID) 
            {  
            session()->flash('successEnr','Vous avez ete bien enregistre'); 
            return redirect('/enroll/message');
            }
            else {  
                session()->flash('error','Votre enregistrement a ete echoue'); 
                return redirect('enroll/enregistrement');
            }
          
        }

        return view('enrollement.enregistrement', $data);
    }

  
    public function prestore(Request $request)
    {
        $data['pageTitle'] = "FORMULAIRE DE PRE-ENREGISTREMENT";
        
        if(isset($_POST) && !empty($_POST))
        {
        $_POST['date_ins']=gmdate('d/m/Y');
         $_POST['heure_ins']=gmdate('H:i:s');
         $date = explode('/',$_POST['datenais']);
         $datenais  = $date[2].'-'.$date[1].'-'.$date[0];  
         $_POST['age'] = intval($_POST['age']);
        $newDate1 = date("dmy", strtotime($_POST['datenais']));
         $idreg=$_POST['region'];
		$regio=$this->findc->find(array('tables'=>"region",'conditions'=>"region_id='$idreg'",'fields'=>"region_nom"));
        $_POST['region']=$regio[0]->region_nom;
        if($_POST['region']=="District autonome d’Abidjan"){$region='ABIDJAN';}
        else{ $region = strtoupper($_POST['region']); }
       $_POST['reg_pj_id'] = Str::limit($region,3,'').'/'.Str::limit($_POST['prenom'],1,'').Str::limit($_POST['nom'],1,'').'/'.$newDate1.'/'.strtoupper(Str::random(4));
       $_POST['owner_name'] = 'pj_cohorte4_reg_'.Str::slug($_POST['commune'], '_');
        $aleatoirekey = strtoupper(Str::random(8));
        if(empty($_POST['telephone1'])){ $_POST['telephone1'] ='99999999'; }
        if(empty($_POST['telephone2'])){ $_POST['telephone2'] ='99999999'; }
        if(empty($_POST['personnetel1'])){ $_POST['personnetel1'] ='99999999'; } 
        $reg_preverify = Str::limit(strtoupper($_POST['nom']),2,'').Str::limit(strtoupper($_POST['prenom']),2,'').$date[0].$date[1].$date[2];

        $result = DB::table('beneficiaires_preinscrits')->where('reg_preverify', $reg_preverify)->exists();
               if($result){
                session()->flash('error',"Vous avez deja fait votre pré-enregistrement!<br>Veuillez entrer votre code d'identification pour faire votre enregistrement definitif.");
                return redirect('/enroll/identification');
               }

            $datas = array( 
            "caseid"=>$_POST['caseid'] ?? '---',
            "reg_last_name"=>strtoupper($_POST['nom']) ?? '---',
            "reg_first_name"=>strtoupper($_POST['prenom']) ?? '---',
            "pre_reg_nom_candidat"=>strtoupper($_POST['nom']).' '.strtoupper($_POST['prenom']) ?? '---',
            "pre_reg_sexe"=>$_POST['sexe'] ?? '---',
            "pre_reg_birthday"=>$datenais ?? '---',
            "pre_reg_age"=>$_POST['age'] ?? '---',
            "pre_reg_contact1"=>$_POST['telephone1'],
            "pre_reg_contact2"=>$_POST['telephone2'],
            "pre_reg_nom_repondant"=>strtoupper($_POST['personne']) ?? '',
            "pre_reg_repondant"=>$_POST['personnetel1'],
            "pre_reg_region"=>$_POST['region'] ?? '---',
            "pre_reg_commune"=>$_POST['commune'] ?? '---',
            "pre_reg_quartier"=>strtoupper($_POST['quartier']) ?? '---',  
            "pre_reg_situation_vie"=>$_POST['vivre'] ?? '---',
            "pre_reg_lien_rep"=>$_POST['lien'] ?? '---',
            "pre_reg_lien_precision"=>strtoupper($_POST['autrelien']) ?? '---', 
            "reg_keyaccess"=>$aleatoirekey ?? '---', 
            "reg_preverify"=>$reg_preverify ?? '---', 
            "pre_reg_date"=>gmdate('Y-m-d'),
            "pre_reg_dateauto"=>gmdate('d/m/Y')
            );
          
            $lastID = DB::table('beneficiaires_preinscrits') 
                       ->insert($datas);
            if($lastID) 
            {  
                session()->flash('accesskey',$aleatoirekey); 
            session()->flash('successPre','Vous avez ete bien enregistre'); 
            return redirect('/enroll/message');
            }
            else {  
                session()->flash('error','Votre enregistrement a ete echoue'); 
                return redirect('enroll/preenrolement');
            }
          
        }

        return view('enrollement.preenregistrement', $data);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showMessage()
    {
        $data['pageTitle'] = "MESSAGE DE PRE-ENREGISTREMENT OU D'ENREGISTREMENT";
        
        return view('enrollement.message', $data);
    }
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
