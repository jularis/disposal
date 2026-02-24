<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="author" content="">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Inscription sur la liste de la cohorte 4</title>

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
            <h2>ESPACE PRE-ENROLEMENT EN LIGNE</h2>
            <p>&nbsp;</p>
            <form method="POST" id="signup-form" class="signup-form" action="/enroll/prestore">
                @csrf 
 
                <h3>
                    <span class="title_text">LOCALISATION GEOGRAPHIQUE</span>
                </h3>
                <fieldset>
                    <div class="fieldset-content">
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
                    </div>
                    <div class="fieldset-footer">
                        <span>Etape 1 sur 3</span>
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
                                               <div class="input-group">
                                                   <input type="text" name="nom" id="nom" class="form-control"  placeholder="Votre nom de famille" required="" style="text-transform:uppercase"> 
                                                </div>
                                            </div> 
                                            <div class="col-md-6">
                                                <label for="prenom">Quel est votre p&eacute;noms ? <span class="require">*</span></label>
                                                <div class="input-group">
                                                    <input type="text" name="prenom" id="prenom" class="form-control"  placeholder="Votre prenom" required="" style="text-transform:uppercase">
                                                 
                                                </div>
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
                               
                        
                    </div>

                    <div class="fieldset-footer">
                        <span>Etape 2 sur 3</span>
                    </div>

                </fieldset> 

                <h3>
                    <span class="title_text">PERSONNE A CONTACTER</span>
                </h3>
                <fieldset>
                    <div class="fieldset-content">
                    <div class="row">
                        <div class="form-group">
                    <div class="col-md-12">
                                               <label for="vivre">Vivez-vous chez vous m&ecirc;me ou chez une tiers personne ? <span class="require">*</span></label> 
                                                   <select name="vivre" id="vivre" class="form-control " required="">
                                                       <option value="null" disabled selected>Select</option>
                                                       
                                                  <option value="Je vis chez moi même à mon propre compte">Je vis chez moi même à mon propre compte</option>
                                                  <option value="Je vis chez quelqu'un autre">Je vis chez quelqu'un autre</option>
                                                    
                                                </select>  
                                            </div>
                                            </div>
                    </div>
                    <div class="row">
                    <div class="col-md-12">
                                         <label for="">Nom et prenom d'une personne à joindre au cas où vous serez injoignable</label>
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
                                         <div class="row">
                                         <div class="form-group">
                                         <div class="col-md-8">
                                               <label for="lien">Quel est le lien avec cette personne?</label> 
                                                   <select name="lien" id="lien" class="form-control" required>
                                                       <option value="null" disabled selected>Select</option>
                                                       <?php 
                                                  foreach($relation  as $res)
                                                  {
                                                  ?>
                                                  <option value="<?php echo $res->relation_nom;?>"><?php echo stripslashes($res->relation_nom);?></option>
                                                   <?php
                                                   }
                                                   ?>
                                                </select>  
                                            </div>                  
                                            <div class="col-md-4 autrelien">
                                          <label for="autrelien">Precisez l'autre lien</label>
                                          <input type="text" name="autrelien" placeholder="Pr&eacute;ciser" class="form-control" id="autrelien" style="text-transform:uppercase">
                                         </div>
                                         </div>
                                   </div> 
                                   <div></div>
                    </div>

                    <div class="fieldset-footer">
                        <span>Etape 3 sur 3</span>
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
 $('.autrelien, .secteuractivites, .propreactivites, .qualif,.domqualif,.autrequalif, .typephoto, .domaine,.secteur,.ideesecteur,.autresect,.autredom,.autreidee,.autreforme').hide();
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
 

        $('#lien').change(function()
              {
                var lien= $('#lien').val();
                if(lien=='Autre')
                {
                  $('.autrelien').show('slow');
                  $("#autrelien").attr("required", true);
                }
                else
                {
                  $('.autrelien').hide('slow');
                  $('#autrelien').val('');
                  $("#autrelien").attr("required", false);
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