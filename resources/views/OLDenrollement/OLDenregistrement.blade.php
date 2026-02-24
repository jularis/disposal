<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="author" content="">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $pageTitle }}</title>
    <link rel="icon" type="image/x-icon" href="http://www.projeunes.org/public/images/site_logo/favicon.png"> 
    <!-- Font Icon -->
    <link rel="stylesheet" href="{{ asset('wizard3/fonts/material-icon/css/material-design-iconic-font.min.css') }}">
    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet" type="text/css">  
  <link href="{{ asset('assets/font-awesome/css/font-awesome.css') }}" rel="stylesheet" type="text/css"> 
  <link href="{{ asset('css/bootstrap-toggle.min.css') }}" rel="stylesheet" type="text/css">  
    <link href="{{ asset('sites_new/css/select2.min.css') }}" rel="stylesheet" type="text/css">
  <link href="{{ asset('sites_new/css/select2-bootstrap.css') }}" rel="stylesheet" type="text/css"> 
  

	<link type="text/css" rel="stylesheet" href="{{ asset('sites_new/css/bootstrap-datepicker.min.css') }}" media="screen"> 
<link type="text/css" rel="stylesheet" href="{{ asset('sites_new/css/bootstrap-timepicker.min.css') }}" media="screen">  
    <!-- Main css -->
    <link rel="stylesheet" href="{{ asset('wizard3/css/style.css') }}">
    <style>
      .toggle-handle {
    position: relative;
    margin: 0 auto;
    padding-top: 0;
    padding-bottom: 0;
    height: 100%;
    width: 40px;
    border-width: 0 1px;
}
/* label.error {
    color: #ff0000;
    height: 10px;
    width: 10px;
    background: #F00;
    z-index: 1;
} */
.require {
    color: #d6071b !important;
    font-weight: bolder;
    margin: 0;
    vertical-align: middle;
}
    </style>
</head>

<body>

    <div class="main">

        <div class="container">
        <h1 style="text-transform:uppercase; text-align:center;    background: #9b3092;
    padding: 10px;
    color: #FFFFFF;">{{ $pageTitle }}</h1>
            <p>&nbsp;</p>
            <form method="POST" id="signup-form" class="signup-form" action="/enroll/store">
                @csrf 

                <h3>
                    <span class="title_text">CONDITIONS IDENTIFICATIONS</span>
                </h3>
                <fieldset>
                    <div class="fieldset-content">
                     
                    <div class="form-group">
<input type="hidden" name="caseid" id="caseid" value="<?php echo (string) Str::uuid(); ?>">
<table class="table table-striped table-bordered table-responsive" cellspacing="0"  cellpadding="10">
  <tr>
    <td  valign="top"><p><strong>PRO-Jeunes va apporter    un appui aux jeunes pour les aider &agrave; trouver un emploi salari&eacute; ou la cr&eacute;ation    de leur propre emploi (auto-emploi). Pour cela, les jeunes auront &agrave;&nbsp;:</strong></p>
      <p><strong>1. participer &agrave; une    formation entrepreneuriat/emploie durant 4 mois maximum</strong><br>
        <strong>2. participer aux activit&eacute;s    de soutien professionnel durant 6 mois maximum </strong></p>
      <p><strong>Ainsi, les jeunes    pourront choisir l&rsquo;une des options suivantes&nbsp;:</strong><br>
        <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; rechercher un emploi en b&eacute;n&eacute;ficiant    des services sp&eacute;cialis&eacute;s de l&rsquo;Agence Emploi Jeunes (AEJ),</strong><br>
        <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; mettre en place une affaire accompagn&eacute;e    par des conseils professionnels</strong><br>
        <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; participer &agrave; une formation    professionnelle qualifiante</strong></p>
      <p><strong>G&eacute;n&eacute;ralement, Pro-Jeunes    NE DONNE PAS des financements aux participants.</strong><strong></strong></p><strong> </strong></td>
  </tr>
</table> 
</div>
<div class="form-group"> Etes-vous int&eacute;ress&eacute; de vous enregistrer dans le  processus de s&eacute;lection de Pro Jeune&nbsp;? &nbsp;&nbsp; 
<input type="hidden" name="processus" value="1" id="processus"><input checked="checked" data-toggle="toggle" data-for-field="processus" class="toggle-changer" type="checkbox"  id="processusCheck">
 </div>
 
                                           
                                             Vous allez vous enregistrer aupr&egrave;s du PRO-JEUNES. Attention : je vous rappelle que le fait de s&rsquo;enregistrer ne veut pas dire que  vous serez retenu dans le programme. Il s&rsquo;agit seulement de l&rsquo;enregistrement  pour le processus de la s&eacute;lection des participants finaux.  
                                           <div class="form-group">  
                                            Sommes-nous  d&rsquo;accord&nbsp;? &nbsp;&nbsp;
                                            <input type="hidden" name="proselection" value="1"  id="proselection"><input checked="checked" data-toggle="toggle" data-for-field="proselection" class="toggle-changer" type="checkbox" id="proselectionCheck"></div>
                                             
                                              
                                            Sachez que les renseignements contenus dans ce  questionnaire sont confidentiels et ne seront pas divulgu&eacute;s. La participation &agrave;  cet entretien est volontaire : vous pouvez refuser ou arr&ecirc;ter &agrave; tout moment si  vous le souhaitez. 
                                              <div class="form-group"> 
                                              Etes-vous d&rsquo;accord pour poursuivre et vous enregistrer ?&nbsp;&nbsp;
                                              <input type="hidden" name="pourselection" value="1"  id="pourselection"><input checked="checked" data-toggle="toggle" data-for-field="pourselection" class="toggle-changer" type="checkbox" id="pourselectionCheck">
                                          
                                              </div>
                                             
  
<div class="form-group"><p><em>CONFIDENTIALITE : Ces informations sont couvertes  par le secret statistique et ne peuvent &ecirc;tre publi&eacute;es que sous forme anonyme conform&eacute;ment  &agrave; la loi du 7 Juin 1951 sur l&rsquo;obligation de r&eacute;pondre et le secret statistique.</em></p></div>
                              
                     
                    </div>
                    <div class="fieldset-footer">
                        <span>Etape 1 sur 5</span>
                    </div>
                </fieldset>
                <h3>
                    <span class="title_text">SOURCES D'INFORMATION</span>
                </h3>
                <fieldset>
                    <div class="fieldset-content">
                    <div class="form-group select "> 
                                               <label for="source">Comment avez-vous entendu parler du projet PRO-Jeunes? <span class="require">*</span></label> 
                                                   <select name="source[]" id="source" class="form-control " required="" multiple="multiple">
                                                     
                                                       <?php 
                                                  foreach($sources  as $res)
                                                  {
                                                  ?>
                                                  <option value="<?php echo $res->source_nom;?>"><?php echo stripslashes($res->source_nom);?></option>
                                                   <?php
                                                   }
                                                   ?>
                                                </select>  
                                                
                                            </div>
                    </div>
                    <div class="fieldset-footer">
                        <span>Etape 2 sur 5</span>
                    </div>
                </fieldset>
                <h3>
                    <span class="title_text">INFORMATIONS PERSONNELLES</span>
                </h3>
                <fieldset>

                    <div class="fieldset-content">
                         
                                   
                    <div class="row">
                                       
                                           <div class="form-group"> 
                                           <div class="col-md-6">
                                               <label for="nom">Quel est votre nom ? <span class="require">*</span></label> 
                                                   <input type="text" name="nom" id="nom" class="form-control"  placeholder="Votre nom de famille" required="" style="text-transform:uppercase">  
                                            </div> 
                                            <div class="col-md-6">
                                                <label for="prenom">Quel est votre p&eacute;noms ? <span class="require">*</span></label> 
                                                    <input type="text" name="prenom" id="prenom" class="form-control"  placeholder="Votre prenom" required="" style="text-transform:uppercase">
                                                  
                                            </div>
                                         </div> 
                                    </div> 
                                    <div class="row">
                                      
                                            <div class="form-group"> 
                                            <div class="col-md-6">
                                                <label for="datenais">Quel est votre date de naissance ? <span class="require">*</span></label>
                                                <div class="input-group">
                                                  <span class="input-group-addon"><i class="fa fa-calendar" aria-hidden="true"></i></span>
                                                  <input type="hidden" name="age" value="" id="age">
                                                    <input type="text" name="datenais" id="datenais" class="form-control datenais" required=""> 
                                                </div> 
                                            </div> 
                                            <div class="col-md-6">
                                               <label for="sexe">De quel genre &ecirc;tes-vous ? <span class="require">*</span></label> 
                                                   <select name="sexe" id="sexe" class="form-control " required="">
                                                       <option value="null" disabled selected>Select</option>
                                                       
                                                  <option value="male">Masculin</option>
                                                  <option value="female">Feminin</option>
                                                    
                                                </select>  
                                            </div>
                                         </div> 
                                           
                                    </div>
                                   <div class="row"> 
                                         
                                            <div class="form-group select"> 
                                            <div class="col-md-4">
                                               <label for="typepiece">Type de la pi&egrave;ce d'identit&eacute; <span class="require">*</span></label> 
                                                   <select name="typepiece" id="typepiece" class="form-control " required="">
                                                       <option value="null" disabled selected>Select</option>
                                                       <?php 
                                                  foreach($typepiece  as $res)
                                                  {
                                                  ?>
                                                  <option value="<?php echo $res->typepiece_nom;?>"><?php echo stripslashes($res->typepiece_nom);?></option>
                                                   <?php
                                                   }
                                                   ?>
                                                </select>  
                                            </div> 
                                            <div class="col-md-3 typephoto">
                                        <label for="typephoto">Precisez l'autre type <span class="require">*</span></label>  
                                        <input class="form-control" name="typephoto" id="typephoto" placeholder="Type de piece avec photo" type="text" style="text-transform:uppercase"> </div> 
                                            <div class="col-md-3 numeropiece">
                                                <label for="numeropiece">Quel est le num&eacute;ro de la pi&egrave;ce? <span class="require">*</span></label>
                                                <div class="input-group">
                                                    <input type="text" name="numeropiece" id="numeropiece" class="form-control piece"  placeholder="" maxlength="20" required=""> 
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                            
                                               <label for="nationalite">Quel est votre nationalit&eacute;? <span class="require">*</span></label> 
                                                   <select name="nationalite" id="nationalite" class="form-control " required="">
                                                       <option value="null" disabled selected>Select</option>
                                                       <?php 
                                                  foreach($nationalite  as $res)
                                                  {
                                                  ?>
                                                  <option value="<?php echo $res->nationalite_nom;?>"><?php echo stripslashes($res->nationalite_nom);?></option>
                                                   <?php
                                                   }
                                                   ?>
                                                </select>  
                                           
                                         </div>
                                         </div>
                                          
                                   </div>
                                   <div class="row">
                                    
                                          
                                            <div class="form-group select"> 
                                            <div class="col-md-4">
                                               <label for="region">R&eacute;gion de r&eacute;sidence <span class="require">*</span></label> 
                                                   <select name="region" id="region" class="form-control " required="">
                                                       <option value="null" disabled selected>Select</option>
                                                       <?php 
                                                  foreach($region  as $res)
                                                  {
                                                  ?>
                                                  <option value="<?php echo $res->region_id;?>" class="<?php echo $res->region_id;?>"><?php echo stripslashes($res->region_nom);?></option>
                                                   <?php
                                                   }
                                                   ?>
                                                </select>  
                                            </div> 
                                            <div class="col-md-4">
                                               <label for="commune">Dans quelle ville/commune habitez-vous? <span class="require">*</span></label> 
                                                   <select name="commune" id="commune" class="form-control " >
                                                       <option value="null" disabled selected>Select</option>
                                                       <?php 
                                                  foreach($commune  as $res)
                                                  {
                                                  ?>
                                                  <option value="<?php echo $res->commune_nom;?>" class="<?php echo $res->region_id;?>"><?php echo stripslashes($res->commune_nom);?></option>
                                                   <?php
                                                   }
                                                   ?>
                                                </select>  
                                            </div>
                                            <div class="col-md-4">
                                        <label for="quartier">Quartier d'habitation <span class="require">*</span></label>  
                                        <input class="form-control" name="quartier" id="quartier" placeholder="Votre quartier d'habitation " type="text" required style="text-transform:uppercase"> </div> 
                                         </div>  
                                         
                                   </div>
                                   <div class="row">
                                      <div class="col-md-12">
                                         <label for="">Votre num&eacute;ro de t&eacute;l&eacute;phone </label>
                                        <div class="form-group row">
                                         
                                       <div class="col-md-6">
                                        <label for="telephone1">Num&eacute;ro principal <span class="require">*</span></label>  
                                        <input class="form-control phone" name="telephone1" id="telephone1" placeholder="Num&eacute;ro principal" type="text" required="" minlength="8"></div>
                                       <div class="col-md-6">
                                        <label for="telephone1">Num&eacute;ro secondaire</label>  
                                        <input class="form-control phone" name="telephone2" id="telephone2" placeholder="Num&eacute;ro secondaire " type="text" minlength="8"> </div> 
                                        </div>
                                         </div> 
                                   </div>
                                   <div class="row">
                                      <div class="col-md-12">
                                         <label for="">Parents / Tuteurs ou Personne r&eacute;pondant(de r&eacute;f&eacute;rence ayant un t&eacute;l&eacute;phone)</label>
                                        <div class="form-group row">
                                         
                                          <div class="col-md-4"> 
                                            <label for="personne">Nom & pr&eacute;nom <span class="require">*</span></label> 
                                                    <input type="text" name="personne" id="personne" class="form-control"  placeholder="Nom et pr&eacute;nom " required="" style="text-transform:uppercase"> 
                                                </div>
                                       <div class="col-md-4">
                                        <label for="personnetel1">Num&eacute;ro principal <span class="require">*</span></label>  
                                        <input class="form-control phone" name="personnetel1" id="personnetel1" placeholder="Num&eacute;ro principal" type="text" required=""  minlength="8">
                                      </div>
                                       <div class="col-md-4">
                                        <label for="personnetel2">Num&eacute;ro secondaire</label>  
                                        <input class="form-control phone" name="personnetel2" id="personnetel2" placeholder="Num&eacute;ro secondaire " type="text"  minlength="8"> 
                                       </div> 
                                        </div>
                                         </div>
                                   </div> 
                        
                    </div>

                    <div class="fieldset-footer">
                        <span>Etape 3 sur 5</span>
                    </div>

                </fieldset> 

                <h3>
                    <span class="title_text">EDUCATION SCOLAIRE</span>
                </h3>
                <fieldset>
                    <div class="fieldset-content">
                    <div class="row"> 
                                            
                                            <div class="form-group select"> 
                                            <div class="col-md-7">
                                                <label for="sitescolaire">Etes-vous actuellement inscrit dans une &eacute;cole (actuellement ou l'envisagez-vous l'ann&eacute;e prochaine)? <span class="require">*</span></label>
                                                <select name="sitescolaire" id="sitescolaire" class="form-control " required="">
                                                       <option value="null" disabled selected>Select</option>
                                                       
                                                  <option value="oui">Oui</option>
                                                  <option value="nom">Non</option>
                                                    
                                                </select>  
                                            </div> 
                                            <div class="col-md-5">
                                               <label for="niveau">Quel est votre niveau d'instruction ? <span class="require">*</span></label> 
                                                   <select name="niveau" id="niveau" class="form-control " required="">
                                                       <option value="null" disabled selected>Select</option>
                                                       <?php 
                                                  foreach($niveau  as $res)
                                                  {
                                                  ?>
                                                  <option value="<?php echo $res->niveau_nom;?>"><?php echo stripslashes($res->niveau_nom);?></option>
                                                   <?php
                                                   }
                                                   ?>
                                                </select>  
                                            </div>
                                         </div>    
                                  </div>
                    </div>
                    <div class="fieldset-footer">
                        <span>Etape 4 sur 5</span>
                    </div>
                    
                </fieldset>
                <h3>
                    <span class="title_text">CENTRE D'INTERET</span>
                </h3>
                <fieldset>
                    <div class="fieldset-content">
                    <div class="row">
                                  
                                  <div class="form-group activites"> 
                                  <div class="col-md-4">
                                      <label for="activites">Exercez-vous une activit&eacute;?</label>
                                      <select name="activites" id="activites" class="form-control " required="">
                                             <option value="null" disabled selected>Select</option>
                                             
                                        <option value="oui">Oui</option>
                                        <option value="nom">Non</option>
                                          
                                      </select>  
                                  </div>
                               
                                  <div class="col-md-4 secteuractivites">
                                     <label for="secteuractivites">Dans quel secteur d'activit&eacute;,vous exercez?</label> 
                                         <select name="secteuractivites" id="secteuractivites" class="form-control " >
                                             <option value="null" disabled selected>Select</option>
                                             <?php 
                                        foreach($activites  as $res)
                                        {
                                        ?>
                                        <option value="<?php echo $res->activites_nom;?>"><?php echo stripslashes($res->activites_nom);?></option>
                                         <?php
                                         }
                                         ?>
                                      </select>  
                                  </div>
                                  <div class="col-md-2 autreactivites">
                                <label for="autreactivites">Precisez l'autre activit&eacute;</label>
                                <input type="text" name="autreactivites" placeholder="Pr&eacute;ciser" class="form-control" id="autreactivites" style="text-transform:uppercase">
                               </div>
                               <div class="col-md-2 propreactivites">
                                      <label for="propreactivites">Est-ce une activit&eacute; &agrave; votre propre compte?</label>
                                      <select name="propreactivites" id="propreactivites" class="form-control ">
                                             <option value="null" disabled selected>Select</option>
                                             
                                        <option value="oui">Oui</option>
                                        <option value="nom">Non</option>
                                          
                                      </select>  
                                  </div>
                               </div> 
                        </div>
                       
                                  <div class="row">
                                    
                                            <div class="form-group proprecompte"> 
                                            <div class="col-md-5">
                                                <label for="proprecompte">Avez-vous une affaire &agrave; votre propre compte ? <span class="require">*</span></label>
                                                <select name="proprecompte" id="proprecompte" class="form-control " required="">
                                                       <option value="null" disabled selected>Select</option>
                                                       
                                                  <option value="oui">Oui</option>
                                                  <option value="nom">Non</option>
                                                    
                                                </select>  
                                            </div>
                                          
                                            <div class="col-md-5 secteur">
                                               <label for="secteur">Pr&eacute;ciser dans quel secteur d'activit&eacute; <span class="require">*</span></label> 
                                                   <select name="secteur" id="secteur" class="form-control " >
                                                       <option value="null" disabled selected>Select</option>
                                                       <?php 
                                                  foreach($secteur  as $res)
                                                  {
                                                  ?>
                                                  <option value="<?php echo $res->secteur_nom;?>"><?php echo stripslashes($res->secteur_nom);?></option>
                                                   <?php
                                                   }
                                                   ?>
                                                </select>  
                                            </div>
                                         
                                         <div class="col-md-2 autresect">
                                          <label for="autresect">Precisez l'autre secteur <span class="require">*</span></label>
                                          <input type="text" name="autresect" placeholder="Pr&eacute;ciser" class="form-control" id="autresect" style="text-transform:uppercase">
                                         </div>
                                         </div>
                                  </div>
                                  <div class="row">
                                  
                                            <div class="form-group select"> 
                                            <div class="col-md-5">
                                                <label for="projet">Avez-vous une id&eacute;e d'affaire?</label>
                                                <select name="projet" id="projet" class="form-control " required="">
                                                       <option value="null" disabled selected>Select</option>
                                                       
                                                  <option value="oui">Oui</option>
                                                  <option value="nom">Non</option>
                                                    
                                                </select>  
                                            </div>
                                         
                                            <div class="col-md-5 domaine">
                                               <label for="domaine">Pr&eacute;ciser dans quel secteur d'activit&eacute;</label> 
                                                   <select name="domaine" id="domaine" class="form-control " >
                                                       <option value="null" disabled selected>Select</option>
                                                       <?php 
                                                  foreach($secteur  as $res)
                                                  {
                                                  ?>
                                                  <option value="<?php echo $res->secteur_nom;?>"><?php echo stripslashes(str_replace('de The Lipton','',$res->secteur_nom));?></option>
                                                   <?php
                                                   }
                                                   ?>
                                                </select>  
                                            </div>
                                            <div class="col-md-2 autredom">
                                          <label for="autredom">Precisez l'autre domaine</label>
                                          <input type="text" name="autredom" placeholder="Pr&eacute;ciser" class="form-control" id="autredom" style="text-transform:uppercase">
                                         </div>
                                         </div> 
                                  </div>

                                  <div class="row">
                                  
                                  <div class="form-group qualif"> 
                                  <div class="col-md-5">
                                      <label for="qualif">Avez-vous une qualification dans ce secteur?</label>
                                      <select name="qualif" id="qualif" class="form-control " required="">
                                             <option value="null" disabled selected>Select</option>
                                             
                                        <option value="oui">Oui</option>
                                        <option value="nom">Non</option>
                                          
                                      </select>  
                                  </div>
                               
                                  <div class="col-md-5 domqualif">
                                     <label for="domqualif">Quelle qualification avez-vous dans ce secteur?</label> 
                                         <select name="domqualif" id="domqualif" class="form-control " >
                                             <option value="null" disabled selected>Select</option>
                                             <?php 
                                        foreach($qualifications  as $res)
                                        {
                                        ?>
                                        <option value="<?php echo $res->qualification_nom;?>"><?php echo stripslashes($res->qualification_nom);?></option>
                                         <?php
                                         }
                                         ?>
                                      </select>  
                                  </div>
                                  <div class="col-md-2 autrequalif">
                                <label for="autrequalif">Precisez l'autre qualification</label>
                                <input type="text" name="autrequalif" placeholder="Pr&eacute;ciser" class="form-control" id="autrequalif" style="text-transform:uppercase">
                               </div>
                               </div> 
                        </div>


                                  <div class="row">
                                         
                                            <div class="form-group select"> 
                                            <div class="col-md-6">
                                                <label for="ideeemploi">Avez-vous une id&eacute;e de recherche d'emploi salari&eacute;? <span class="require">*</span></label>
                                                <select name="ideeemploi" id="ideeemploi" class="form-control " required="">
                                                       <option value="null" disabled selected>Select</option>
                                                       
                                                  <option value="oui">Oui</option>
                                                  <option value="nom">Non</option>
                                                    
                                                </select>  
                                            </div> 
                                          
                                          <div class="col-md-6 autreidee">
                                            <label for="autreidee">Precisez l'autre id&eacute;e</label>
                                          <input type="text" name="autreidee" placeholder="Pr&eacute;ciser" class="form-control" id="autreidee" style="text-transform:uppercase">
                                         </div>
                                         
                                            
                                            <div class="col-md-6">
                                               <label for="soutien">Lesquel des soutiens apport&eacute;s par PRO-Jeunes vous interesseraient le plus? <span class="require">*</span></label> 
                                                   <select name="soutien" id="soutien" class="form-control "  required="">
                                                       <option value="null" disabled selected>Select</option>
                                                       <?php 
                                                  foreach($soutien  as $res)
                                                  {
                                                  ?>
                                                  <option value="<?php echo $res->soutien_nom;?>"><?php echo stripslashes($res->soutien_nom);?></option>
                                                   <?php
                                                   }
                                                   ?>
                                                </select>  
                                            </div>
                                             
                                            <div class="col-md-6">
                                               <label for="soutienforma">S'il s'agit d'un Soutien &agrave; une formation professionnelle qualifiante dans un des secteurs (&Eacute;nergie, Lipton, TIC), lequel des secteurs vous int&eacute;resserait le plus ? <span class="require">*</span></label> 
                                                   <select name="soutienforma" id="soutienforma" class="form-control " required="" >
                                                       <option value="null" disabled selected>Select</option>
                                                       <?php 
                                                  foreach($secteur3  as $res)
                                                  {
                                                  ?>
                                                  <option value="<?php echo $res->secteur2_nom;?>"><?php echo stripslashes($res->secteur2_nom);?></option>
                                                   <?php
                                                   }
                                                   ?>
                                                </select>  
                                            </div> 
                                         </div>  
                                        
                                  </div>

                    </div>

                    <div class="fieldset-footer">
                        <span>Etape 5 sur 5</span>
                    </div>
                </fieldset>
            
            </form>
        </div>

    </div>

    <!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header"> 
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="apte">
    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> 
      </div>
    </div>
  </div>
</div>
 
    <!-- JS -->
    <script src="{{ asset('wizard3/vendor/jquery/jquery.min.js') }}"></script> 
    <script src="{{ asset('js/bootstrap.min.js') }}"></script> 
<script type="text/javascript" src="{{ asset('sites_new/js/bootstrap-datepicker.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('sites_new/js/bootstrap-timepicker.min.js') }}"></script> 
    <script src="{{ asset('wizard3/vendor/jquery-validation/dist/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('wizard3/vendor/jquery-validation/dist/additional-methods.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap-toggle.min.js') }}"></script>
    <script src="{{ asset('wizard3/vendor/jquery-steps/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('wizard3/vendor/minimalist-picker/dobpicker.js') }}"></script>
    <script src="{{ asset('wizard3/vendor/jquery.pwstrength/jquery.pwstrength.js') }}"></script>
    <script src="{{ asset('wizard3/js/main.js') }}"></script>

    <script type="text/javascript" src="{{ asset('sites_new/js/select2.min.js') }}"></script> 
<script src="{{ asset('site/js/jquery.mask.js') }}"></script> 
    <script src="{{ asset('site/js/parsley.js') }}"></script>
      <script src="{{ asset('site/js/jquery.chained.min.js') }}"></script>
<script src="{{ asset('site/js/jquery.chained.remote.min.js') }}"></script>
<script src="{{ asset('site/js/main.chained.js') }}"></script>
<script>  
    $('.datenais').datepicker({
    
        format: 'dd/mm/yyyy',
     language: 'fr',
     weekStart: 1,
        startDate: ""
    });
</script>
    <script type="text/javascript">
      
  $('#source').select2({
  search:true, 
  width: '100%'
  });

 
</script> 
<script>
  //toggle in settings
$(document).ready(function () {
  $(".toggle-off").text("Non");
  $(".toggle-on").text("Oui");
    $('.toggle-changer').change(function () {
        var myValue;
        if ($(this).prop('checked') == false) {
            myValue = '0';
            
        } else {
            myValue = '1';  
            
        }
        var myData = $(this).data('for-field');
        $('[name="' + myData + '"]').val(myValue);
        var processus= $('#processus').val();
        var proselection= $('#proselection').val();
        var pourselection= $('#pourselection').val();
         
          if((processus==1) && (proselection==1) && (pourselection==1)){ 
            $('.actions').show();
          }else{
            
            $('.actions').hide();
                  $('#apte').html("<div class='alert alert-danger text-center'><h1>Merci et au revoir.</h1></div>");  
          $('#myModal').modal('show');
          }

    });
});

</script>
 
<script type="text/javascript">
  var racine = '<?php echo url(''); ?>'; 
   var urlbase= racine+'/enroll/'; 
 $('.autreactivites, .secteuractivites, .propreactivites, .qualif,.domqualif,.autrequalif, .typephoto, .domaine,.secteur,.ideesecteur,.autresect,.autredom,.autreidee,.autreforme').hide();
 $('#utilisation,#patron,#pret,#utilite,#parte,#activ,#resea,#planaf,#autrereseauprecis,#uautresprecis').hide(); 

 $('#datenais').change(function(){
  var naissance= $('#datenais').val();
  $.ajax({
                type:'GET',
                url: urlbase+'verifage/'+naissance.replace(/\//g,"-"),
                success:function(html){
                   
                  if((html>=15) && (html<=30))
                  {
                  //  alert('Vous etes apte à continuer votre inscription');
                  $("#datenais").attr("required", true);
                  $("#age").val(html);
                  }
                  else{
                    $("#datenais").attr("required", true);
                  $("#datenais").val('');
                  $('#apte').html("<div class='alert alert-danger text-center'><h1>Vous n'etes pas apte à continuer votre inscription. <br>Votre age doit être compris entre 15 et 30 ans jour-J de votre anniversaire. Merci et au revoir.</h1></div>");  
                $('#myModal').modal('show'); 
                  } 
                   
                }
            }); 
 
 });
$('#typepiece').change(function(){
  var typepiece= $('#typepiece').val();
                if(typepiece=='Autre avec photo')
                {
                  $('.typephoto').show('slow');
                  $("#typephoto").attr("required", true);
                }else{
                  $('.typephoto').hide();
                  $("#typephoto").attr("required", false);
                  $("#typephoto").val('');
                }

                if(typepiece=='Aucun'){
                  $('.numeropiece').hide();
                  $("#numeropiece").attr("required", false);
                  $("#numeropiece").val('');
                }else{
                  $('.numeropiece').show('slow');
                  $("#numeropiece").attr("required", true);
                }
});
$('#autrereseau1').change(function()
              {
                var autrereseau1= $('#autrereseau1').val();
                if(autrereseau1=='oui')
                {
                  $('#autrereseauprecis').show('slow');
                  $("#autrereseauprecis").attr("required", true);
                } 
              });
$('#autrereseau2').change(function()
              {
                var autrereseau2= $('#autrereseau2').val();
                if(autrereseau2==2)
                { 
                  $('#autrereseauprecis').hide('slow');
                  $("#autrereseauprecis").attr("required", false);
                }
              });
$('#uautres1').change(function()
              {
                var uautres1= $('#uautres1').val();
                if(uautres1=='oui')
                {
                  $('#uautresprecis').show('slow');
                  $("#uautresprecis").attr("required", true);
                } 
              });
$('#uautres2').change(function()
              {
                var uautres2= $('#uautres2').val();
                if(uautres2==2)
                { 
                  $('#uautresprecis').hide('slow');
                  $("#uautresprecis").attr("required", false);
                }
              });
            

             $('#ideeemploi').change(function()
              {
                var ideeemploi= $('#ideeemploi').val();
                if(ideeemploi=='oui')
                {
                  $('.autreidee').show('slow');
                  $("#autreidee").attr("required", true);
                }
                else
                {
                  $('.autreidee').hide('slow');
                  $("#autreidee").val('');
                  $("#autreidee").attr("required", false);
                }
              });
              $('#activites').change(function()
              {
                var activites= $('#activites').val();
                if(activites=='oui')
                {
                  $('.secteuractivites, .propreactivites').show('slow'); 
                  $("#secteuractivites, #propreactivites").attr("required", true); 

                  $('#secteuractivites').change(function()
                    {
                      var secteuractivites= $('#secteuractivites').val();
                      if(secteuractivites=='Autre')
                      {
                        $('.autreactivites').show('slow');
                        $("#autreactivites").attr("required", true);
                      }
                      else
                      {
                        $('.autreactivites').hide('slow');
                        $('#autreactivites').val('');
                        $("#autreactivites").attr("required", false);
                      }
                    });
                }
                else
                {
                  $('.secteuractivites,.propreactivites,.autreactivites').hide('slow');
                  $('#secteuractivites option, #propreactivites option').prop('selected', function() {
                        return this.defaultSelected;
                    }); 
                  $("#secteuractivites, #propreactivites, #autreactivites").attr("required", false);
                }
              });
            
              $('#propreactivites').change(function()
              {
                var propreactivites= $('#propreactivites').val();
                if(propreactivites=='oui')
                {
                  $('.proprecompte').show('slow');
                  $("#proprecompte").attr("required", true);
                  $('#proprecompte').change(function()
                        {
                          var proprecompte= $('#proprecompte').val();
                          if(proprecompte=='oui')
                          {
                            $('.secteur').show('slow');
                            $("#secteur").attr("required", true);
                            $('#secteur').change(function()
                            {
                              var secteur= $('#secteur').val();
                              if(secteur=='Autre')
                              {
                                $('.autresect').show('slow');
                                $("#autresect").attr("required", true);
                              }
                              else
                              {
                                $('.autresect').hide('slow');
                                $('#autresect').val('');
                                $("#autresect").attr("required", false);
                              }
                            });
                          }
                          else
                          {
                            $('.secteur').hide('slow'); 
                            $('#secteur option').prop('selected', function() {
                                  return this.defaultSelected;
                              });
                            $("#secteur").attr("required", false);
                          }
                        });
                }
                else{
                  $('.proprecompte').hide('slow'); 
                      $('#proprecompte option').prop('selected', function() {
                                  return this.defaultSelected;
                              });
                      $("#proprecompte").attr("required", false);
                        
                     }
              });

              $('#projet').change(function()
              {
                var projet= $('#projet').val();
                if(projet=='oui')
                {
                  $('.domaine,.qualif').show('slow');
                  $("#domaine").attr("required", true);
                  $('#domaine').change(function()
                    {
                      var domaine= $('#domaine').val();
                      if(domaine=='Autre')
                      {
                        $('.autredom').show('slow');
                        $("#autredom").attr("required", true);
                      }
                      else
                      {
                        $('.autredom').hide('slow');
                        $("#autredom").val('');
                        $("#autredom").attr("required", false);
                      }
                    });

                  $('#qualif').change(function()
                  {
                    var qualif= $('#qualif').val();
                    if(qualif=='oui')
                    {
                      $('.domqualif').show('slow');
                      $("#domqualif").attr("required", true);
                      $('#domqualif').change(function(){
                    var domqualif = $('#domqualif').val();
                        if(domqualif=='Autre')
                        {
                          $('.autrequalif').show('slow');
                          $("#autrequalif").attr("required", true);
                        }else{
                          $('.autrequalif').hide();
                          $("#autrequalif").attr("required", false);
                          $("#autrequalif").val('');
                        }
                      });
                    }
                    else
                    {
                      $('.domqualif').hide('slow');
                      $('#domqualif option').prop('selected', function() {
                            return this.defaultSelected;
                        });
                      $("#domqualif").attr("required", false);
                    }
                  }); 
                }
                else
                {
                  $('.domaine,.qualif').hide('slow');
                  $('#domaine option,#qualif option').prop('selected', function() {
                        return this.defaultSelected;
                    });
                  $("#domaine,#qualif").attr("required", false);
                }


              });
          
          $('#forme').change(function()
              {
                var forme= $('#forme').val();
                if(forme==8)
                {
                  $('.autreforme').show('slow');
                  $("#autreforme").attr("required", true);
                }
                else
                {
                  $('.autreforme').hide('slow');
                  $("#autreforme").attr("required", false);
                }
              });
</script>
<script>
  $(function () { 

    //Datemask dd/mm/yyyy 
    $('.heure').mask('00:00',{placeholder: "__:__"});
    $('.date').mask('00/00/0000',{placeholder: "__/__/____"});
     $('.phone').mask('00000000',{placeholder: "__ __ __ __"});
     $('.age').mask('00',{placeholder: "__"}); 
     $('.text2').mask('00',{placeholder: "__"}); 
     $('.text4').mask('0000',{placeholder: "____"}); 
  });
    </script>
</body>

</html>