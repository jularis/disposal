<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>{{ $pageTitle }}</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="author" content="">
        <link rel="icon" type="image/x-icon" href="http://www.projeunes.org/public/images/site_logo/favicon.png"> 
		<link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet" type="text/css">  
  <link href="{{ asset('assets/font-awesome/css/font-awesome.css') }}" rel="stylesheet" type="text/css"> 
  <link href="{{ asset('css/bootstrap-toggle.min.css') }}" rel="stylesheet" type="text/css">  
    <link href="{{ asset('sites_new/css/select2.min.css') }}" rel="stylesheet" type="text/css">
  <link href="{{ asset('sites_new/css/select2-bootstrap.css') }}" rel="stylesheet" type="text/css"> 
  

	<link type="text/css" rel="stylesheet" href="{{ asset('sites_new/css/bootstrap-datepicker.min.css') }}" media="screen"> 
<link type="text/css" rel="stylesheet" href="{{ asset('sites_new/css/bootstrap-timepicker.min.css') }}" media="screen">  
 <style>
	 body{
    margin: 0px;
  background-image: url({{asset('images/body-bg.jpg')}});
  background-repeat: no-repeat;
  background-size: cover;
  -moz-background-size: cover;
  -webkit-background-size: cover;
  -o-background-size: cover;
  -ms-background-size: cover;
  background-position: center center;
	 }
     .form-box {
	padding-top: 150px; 

}

.form-wizard {
	padding: 25px; 
	background: #fff;
	-moz-border-radius: 4px; 
	-webkit-border-radius: 4px; 
	border-radius: 4px; 
	box-shadow: 0px 0px 6px 3px #777;
	font-family: 'Roboto', sans-serif;
    font-size: 16px;
    font-weight: 300;
    color: #2d2d2d;
    line-height: 30px;
    text-align: center;
}
	
.form-wizard strong { font-weight: 500; }

.form-wizard a, .form-wizard a:hover, .form-wizard a:focus {
	color: #9b3092;
	text-decoration: none;
    -o-transition: all .3s; -moz-transition: all .3s; -webkit-transition: all .3s; -ms-transition: all .3s; transition: all .3s;
}

.form-wizard h1, .form-wizard h2 {
	margin-top: 10px;
	font-size: 38px;
    font-weight: 100;
    color: #555;
    line-height: 50px;
}

.form-wizard h3 {
	font-size: 25px;
    font-weight: 300;
    color: #9b3092;
    line-height: 30px;
	margin-top: 0; 
	margin-bottom: 5px; 
	text-transform: uppercase; 
}

.form-wizard h4 {
	float:left;
	font-size: 20px;
    font-weight: 300;
    color: #9b3092;
    line-height: 26px;
	width:100%;
}
.form-wizard h4  span{
	float:right;
	font-size: 18px;
    font-weight: 300;
    color: #555;
    line-height: 26px;
}

.form-wizard table tr th{font-weight:normal;}

.form-wizard img { max-width: 100%; }

.form-wizard ::-moz-selection { background: #9b3092; color: #fff; text-shadow: none; }
.form-wizard ::selection { background: #9b3092; color: #fff; text-shadow: none; }


.form-control {
	height: 44px;
	width:100%;
    margin: 0;
    padding: 0 20px;
    vertical-align: middle;
    background: #fff;
    border: 1px solid #ddd;
    font-family: 'Roboto', sans-serif;
    font-size: 16px;
    font-weight: 300;
    line-height: 44px;
    color: #585858;
    -moz-border-radius: 4px; -webkit-border-radius: 4px; border-radius: 4px;
    -moz-box-shadow: none; -webkit-box-shadow: none; box-shadow: none;
    -o-transition: all .3s; -moz-transition: all .3s; -webkit-transition: all .3s; -ms-transition: all .3s; transition: all .3s;
}
.checkbox input[type="checkbox"], .checkbox-inline input[type="checkbox"], .radio input[type="radio"], .radio-inline input[type="radio"] {
	position: absolute;
	margin-top: 9px;
	margin-left: -20px;
}

.form-control option:hover, .form-control option:checked  {
    box-shadow: 0 0 10px 100px #9b3092 inset;
}

.form-control:focus {
	outline: 0;
	background: #fff;
    border: 1px solid #ccc;
    -moz-box-shadow: none; -webkit-box-shadow: none; box-shadow: none;
}

.form-control:-moz-placeholder { color: #888; }
.form-control:-ms-input-placeholder { color: #888; }
.form-control::-webkit-input-placeholder { color: #888; }

.form-wizard label { font-weight: 300; }
.form-wizard label span { color: #ff0000; }


.form-wizard .btn {
	min-width: 105px;
	height: 40px;
    margin: 0;
    padding: 0 20px;
    vertical-align: middle;
    border: 0;
    font-family: 'Roboto', sans-serif;
    font-size: 16px;
    font-weight: 300;
    line-height: 40px;
    color: #fff;
    -moz-border-radius: 4px; -webkit-border-radius: 4px; border-radius: 4px;
    text-shadow: none;
    -moz-box-shadow: none; -webkit-box-shadow: none; box-shadow: none;
    -o-transition: all .3s; -moz-transition: all .3s; -webkit-transition: all .3s; -ms-transition: all .3s; transition: all .3s;
}

.form-wizard .btn:hover {
	background:#f34727; 
	color: #fff; 
	}
.form-wizard .btn:active { 
	outline: 0; 
	background:#f34727; 
	color: #fff; 
	-moz-box-shadow: none; 
	-webkit-box-shadow: none; 
	box-shadow: none; 
	}
.form-wizard .btn:focus,
.form-wizard .btn:active:focus,
.form-wizard .btn.active:focus { 
	outline: 0; 
	background:#f34727; 
	color: #fff; 
}

.form-wizard .btn.btn-next,
.form-wizard .btn.btn-next:focus,
.form-wizard .btn.btn-next:active:focus, 
.form-wizard .btn.btn-next.active:focus { 
background: #9b3092; 
}

.form-wizard .btn.btn-submit,
.form-wizard .btn.btn-submit:focus,
.form-wizard .btn.btn-submit:active:focus, 
.form-wizard .btn.btn-submit.active:focus { 
background: #9b3092; 
}

.form-wizard .btn.btn-previous,
.form-wizard .btn.btn-previous:focus,
.form-wizard .btn.btn-previous:active:focus, 
.form-wizard .btn.btn-previous.active:focus { 
background: #bbb;
}

.form-wizard .success h3{
	color: #4F8A10;
	text-align: center;
	margin: 20px auto !important;
}
.form-wizard .success .success-icon {
	color: #4F8A10;
	font-size: 100px;
	border: 5px solid #4F8A10;
	border-radius: 100px;
	text-align: center !important;
	width: 110px;
	margin: 25px auto;
}
.form-wizard .progress-bar {
	background-color: #9b3092;
}

.form-wizard-steps{ 
	margin:auto; 
	overflow: hidden; 
	position: relative; 
	margin-top: 20px;
}
.form-wizard-step{
	padding-top:10px !important;
	border:2px solid #fff;
	background:#ccc;
	-ms-transform: skewX(-30deg); /* IE 9 */
    -webkit-transform: skewX(-30deg); /* Safari */
    transform: skewX(-30deg); /* Standard syntax */
}
.form-wizard-step.active{
	background:#9b3092;
}
.form-wizard-step.activated{
	background:#9b3092;
}
.form-wizard-progress { 
	position: absolute; 
	top: 36px;
	left: 0; 
	width: 100%; 
	height: 0px; 
	background: #9b3092;
}
.form-wizard-progress-line { 
	position: absolute; 
	top: 0; 
	left: 0; 
	height: 0px; 
	background: #9b3092; 
}

.form-wizard-tolal-steps-3 .form-wizard-step { 
	position: relative;
	float: left; 
	width: 33.33%; 
	padding: 0 5px; 
}
.form-wizard-tolal-steps-4 .form-wizard-step { 
	position: relative; 
	float: left; 
	width: 25%; 
	padding: 0 5px; 
}
.form-wizard-tolal-steps-5 .form-wizard-step { 
	position: relative;
	float: left;
	width: 20%;
	padding: 0 5px;
}

.form-wizard-step-icon {
	display: inline-block;
	width: 40px; 
	height: 40px; 
	margin-top: 4px; 
	background: #ddd;
	font-size: 16px; 
	color: #777; 
	line-height: 40px;
	-moz-border-radius: 50%; 
	-webkit-border-radius: 50%; 
	border-radius: 50%;
	-ms-transform: skewX(30deg); /* IE 9 */
    -webkit-transform: skewX(30deg); /* Safari */
    transform: skewX(30deg); /* Standard syntax */
}
.form-wizard-step.activated .form-wizard-step-icon {
	background: #9b3092; 
	border: 1px solid #fff; 
	color: #fff; 
	line-height: 38px;
}
.form-wizard-step.active .form-wizard-step-icon {
	background: #fff; 
	border: 1px solid #fff; 
	color: #9b3092; 
	line-height: 38px;
}

.form-wizard-step p { 
	color: #fff;
	-ms-transform: skewX(30deg); /* IE 9 */
    -webkit-transform: skewX(30deg); /* Safari */
    transform: skewX(30deg); /* Standard syntax */
}
.form-wizard-step.activated p { color: #fff; }
.form-wizard-step.active p { color: #fff; }

.form-wizard fieldset { 
	display: none; 
	text-align: left; 
	border:0px !important
}

.form-wizard-buttons { text-align: right; }

.form-wizard .input-error { border-color: #ea5804;}

/** image uploader **/
.image-upload a[data-action] {
  cursor: pointer;
  color: #555;
  font-size: 18px;
  line-height: 24px;
  transition: color 0.2s;
}
.image-upload a[data-action] i {
  width: 1.25em;
  text-align: center;
}
.image-upload a[data-action]:hover {
  color: #9b3092;
}
.image-upload a[data-action].disabled {
  opacity: 0.35;
  cursor: default;
}
.image-upload a[data-action].disabled:hover {
  color: #555;
}
.settings_wrap{
	margin-top:20px;
}
.image_picker .settings_wrap {
  overflow: hidden;
  position: relative;
}
.image_picker .settings_wrap .drop_target,
.image_picker .settings_wrap .settings_actions {
  float: left;
}
.image_picker .settings_wrap .drop_target {
  margin-right: 18px;
}
.image_picker .settings_wrap .settings_actions {
	float: left;
	margin-top: 100px;
	margin-left: 20px;
}
.settings_actions.vertical a {
  display: block;
}
.drop_target {
	position: relative;
	cursor: pointer;
	transition: all 0.2s;
    width: 250px;
    height: 250px;
    background: #f2f2f2;
    border-radius: 100%;
    margin: 0 auto 25px auto;
    overflow: hidden;
    border: 8px solid #E0E0E0;
}
.drop_target input[type="file"] {
  visibility: hidden;
}
.drop_target::before {
	content: 'Drop Hear';
	font-family: FontAwesome;
	position: absolute;
	display: block;
	width: 100%;
	line-height: 220px;
	text-align: center;
	font-size: 40px;
	color: rgba(0, 0, 0, 0.3);
	transition: color 0.2s;
}
.drop_target:hover,
.drop_target.dropping {
  background: #f80;
  border-top-color: #cc6d00;
}
.drop_target:hover:before,
.drop_target.dropping:before {
  color: rgba(0, 0, 0, 0.6);
}
.drop_target .image_preview {
  width: 100%;
  height: 100%;
  background: no-repeat center;
  background-size: contain;
  position: relative;
  z-index: 2;
}
 </style>
	</head>
	<body>
	<section class="form-box" >
            <div class="container">
                
                <div class="row">
                    <div class="col-md-12 form-wizard">
					
						<!-- Form Wizard -->
                    	 
                      <form method="POST" role="form" action="/enroll/prestore">
                @csrf 
                    		<h1 style="text-transform:uppercase">{{ $pageTitle }}</h1>
                    		<p> </p>
							
							<!-- Form progress -->
                    		<div class="form-wizard-steps form-wizard-tolal-steps-3">
                    			<div class="form-wizard-progress">
                    			    <div class="form-wizard-progress-line" data-now-value="20.25" data-number-of-steps="3" style="width: 20.25%;"></div>
                    			</div>
								<!-- Step 1 -->
                    			<div class="form-wizard-step active">
                    				<div class="form-wizard-step-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></div>
                    				<p>LOCALISATION GEOGRAPHIQUE</p>
                    			</div>
								<!-- Step 1 -->
								
								<!-- Step 2 -->
                    			<div class="form-wizard-step">
                    				<div class="form-wizard-step-icon"><i class="fa fa-info-circle" aria-hidden="true"></i></div>
                    				<p>INFORMATIONS PERSONNELLES</p>
                    			</div>
								<!-- Step 2 -->
								
								<!-- Step 3 -->
								<div class="form-wizard-step">
                    				<div class="form-wizard-step-icon"><i class="fa fa-user" aria-hidden="true"></i></div>
                    				<p>PERSONNE A CONTACTER</p>
                    			</div>
								<!-- Step 3 -->
								 
                    		</div>
							<!-- Form progress -->
                    		
							
							<!-- Form Step 1 -->
                    		<fieldset>
                        <h4><span>Etape 1 - 3</span></h4>
							<div class="row">
              <input type="hidden" name="caseid" id="caseid" value="<?php echo (string) Str::uuid(); ?>"> 
                                          <br>
                                    <div class="form-group select"> 
                                    <div class="col-md-4">
                                       <label for="region">R&eacute;gion de r&eacute;sidence <span class="require">*</span></label> 
                                           <select name="region" id="region" class="form-control required" >
                                               <option></option>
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
                                           <select name="commune" id="commune" class="form-control required " >
                                               <option disabled selected>Select</option>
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
                                <input class="form-control required" name="quartier" id="quartier" placeholder="Votre quartier d'habitation" type="text" style="text-transform:uppercase"  autocomplete="off"> </div> 
                                 </div>  
                                 
						   </div>
               
						   <br>
               <label  style="font-size: 15px;"><span><i>Rassurez-vous d'avoir bien rempli les champs avec des informations correctes avant de passer au suivant.</i></span></label>
                                <div class="form-wizard-buttons">
                                    <button type="button" class="btn btn-next">SUIVANT</button>
                                </div>
                            </fieldset>
							<!-- Form Step 1 -->

							<!-- Form Step 2 -->
                            <fieldset>
                            <h4><span>Etape 2 - 3</span></h4>
                                                            
                    <div class="row">
                                       <br>
									   <div class="form-group"> 
									   <div class="col-md-6">
										   <label for="nom">Quel est votre nom ? <span class="require">*</span></label>
										   
											   <input type="text" name="nom" id="nom" class="form-control required"  placeholder="Votre nom de famille"  style="text-transform:uppercase" autocomplete="off"> 
											 
										</div> 
										<div class="col-md-6">
											<label for="prenom">Quel est votre p&eacute;nom ? <span class="require">*</span></label> 
												<input type="text" name="prenom" id="prenom" class="form-control required"  placeholder="Votre prenom"  style="text-transform:uppercase" autocomplete="off"> 
										</div>
									 </div> 
								</div> 
								<div class="row">
								<br>
										<div class="form-group"> 
										<div class="col-md-6">
											<label for="datenais">Quel est votre date de naissance ? <span class="require">*</span></label>
											<div class="input-group">
											  <span class="input-group-addon"><i class="fa fa-calendar" aria-hidden="true"></i></span>
											  <input type="hidden" name="age" value="" id="age">
												<input type="text" name="datenais" id="datenais" class="form-control datenais required"  placeholder="jj/mm/aaaa" autocomplete="off"> 
											</div> 
										</div> 
										<div class="col-md-6">
										   <label for="sexe">Quel est votre sexe ? <span class="require">*</span></label> 
											   <select name="sexe" id="sexe" class="form-control required" >
												   <option></option>
												   
											  <option value="male">Homme</option>
											  <option value="female">Femme</option>
												
											</select>  
										</div>
									 </div> 
									   
								</div>
						  
							   <div class="row">
							   <br>
								  <div class="col-md-12">
									 <label for="">Votre num&eacute;ro de t&eacute;l&eacute;phone </label>
									<div class="form-group row">
									 
								   <div class="col-md-6">
									<label for="telephone1">Num&eacute;ro principal <span class="require">*</span></label>  
									<input class="form-control phone required" name="telephone1" id="telephone1" placeholder="Num&eacute;ro principal" type="text"   minlength="8" autocomplete="off"></div>
								   <div class="col-md-6">
									<label for="telephone1">Num&eacute;ro secondaire</label>  
									<input class="form-control phone" name="telephone2" id="telephone2" placeholder="Num&eacute;ro secondaire " type="text" minlength="8" autocomplete="off"> </div> 
									</div>
									 </div> 
							   </div>
								<br>
                <label  style="font-size: 15px;"><span><i>Rassurez-vous d'avoir bien rempli les champs avec des informations correctes avant de passer au suivant.</i></span></label>
                                <div class="form-wizard-buttons">
                                    <button type="button" class="btn btn-previous">PRECEDENT</button>
                                    <button type="button" class="btn btn-next">SUIVANT</button>
                                </div>
                            </fieldset>
							<!-- Form Step 2 -->

							<!-- Form Step 3 -->
                            <fieldset>
                            <h4><span>Etape 3 - 3</span></h4>
							<div class="row">
								<br>
                        <div class="form-group">
                    <div class="col-md-12">
                                               <label for="vivre">Vivez-vous chez vous m&ecirc;me ou chez une tiers personne ? <span class="require">*</span></label> 
                                                   <select name="vivre" id="vivre" class="form-control required"  >
                                                       <option></option>
                                                       
                                                  <option value="Je vis chez moi même à mon propre compte">Je vis chez moi même à mon propre compte</option>
                                                  <option value="Je vis chez quelqu'un autre">Je vis chez quelqu'un autre</option>
                                                    
                                                </select>  
                                            </div>
                                            </div>
                    </div>
                    
                    <div class="row">
											 <br>
                                         <div class="form-group lien">
                                         <div class="col-md-8">
                                               <label for="lien">Quel est le lien avec cette personne?</label> 
                                                   <select name="lien" id="lien" class="form-control" >
                                                       <option></option>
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
                                          <input type="text" name="autrelien" placeholder="Pr&eacute;ciser" class="form-control" id="autrelien" style="text-transform:uppercase" autocomplete="off">
                                         </div>
                                         </div>
                                   </div> 
                    <div class="row">
						<br>
                    <div class="col-md-12">
                                         <label for="">Nom et prenom d'une personne à joindre au cas où vous serez injoignable</label>
                                        <div class="form-group row">
                                         
                                          <div class="col-md-4"> 
                                            <label for="personne">Nom & pr&eacute;nom <span class="require">*</span></label> 
                                                    <input type="text" name="personne" id="personne" class="form-control required"  placeholder="Nom et pr&eacute;nom " style="text-transform:uppercase" autocomplete="off"> 
                                                </div>
                                       <div class="col-md-4">
                                        <label for="personnetel1">Num&eacute;ro principal <span class="require">*</span></label>  
                                        <input class="form-control phone required" name="personnetel1" id="personnetel1" placeholder="Num&eacute;ro principal" type="text"  minlength="8" autocomplete="off">
                                      </div>
                                       
                                        </div>
                                         </div>
                     </div>
                                   <br>
                                   <label  style="font-size: 15px;"><span><i>Rassurez-vous d'avoir bien rempli les champs avec des informations correctes avant de passer au suivant.</i></span></label>
								   <div class="form-wizard-buttons">
                                    <button type="button" class="btn btn-previous">PRECEDENT</button>
                                    <button type="submit" class="btn btn-submit">VALIDER VOTRE PRE-ENREGISTREMENT</button>
                                </div>
                            </fieldset>
							<!-- Form Step 3 -->
	 
                    	</form>
						<!-- Form Wizard -->
                    </div>
                </div>
                    
            </div>
		</section>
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
    <script src="{{ asset('js/bootstrap-toggle.min.js') }}"></script> 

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
 $('.autrelien, .lien').hide();
 $('#utilisation,#patron,#pret,#utilite,#parte,#activ,#resea,#planaf,#autrereseauprecis,#uautresprecis').hide(); 

 $('#datenais').blur(function(){
  var naissance= $('#datenais').val();
  $.ajax({
                type:'GET',
                url: urlbase+'verifage/'+naissance.replace(/\//g,"-"),
                success:function(html){
                   
                  if((html>=15) && (html<31))
                  {
                    
                  //  alert('Vous etes apte à continuer votre inscription');
                  $("#datenais").attr("required", true);
                  $("#age").val(html);
                  }
                  else{
                    $("#datenais").attr("required", true);
                  $("#datenais").val('');
                  $('#apte').html("<div class='alert alert-danger text-center'><h1>Vous n'êtes pas apte à continuer votre pré-enregistrement. <br>Votre age doit être compris entre 15 et 30 ans. Merci et au revoir.</h1></div>");  
                $('#myModal').modal('show'); 
                  } 
                   
                }
            }); 
 
 });
$('#vivre').change(function(){
  var vivre= $('#vivre').val();
                if(vivre=="Je vis chez quelqu'un autre")
                { 
                  $('.lien').show('slow'); 
                  $('.lien select').addClass('required'); 
                }else{
                  $('.lien').hide();
                  $('#lien option').prop('selected', function() {
                        return this.defaultSelected;
                    });  
                  $('.lien select').removeClass('required');
                  $('#autrelien').val('');
                  $('.autrelien input').removeClass('required');
                }
 
});
 

        $('#lien').change(function()
              {
                var lien= $('#lien').val();
                if(lien=='Autre')
                {
                  $('.autrelien').show('slow');
				  $('.autrelien input').addClass('required'); 
                }
                else
                {
                  $('.autrelien').hide('slow');
                  $('#autrelien').val('');
				  $('.autrelien input').removeClass('required');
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
        <script>
            "use strict";
function scroll_to_class(element_class, removed_height) {
	var scroll_to = $(element_class).offset().top - removed_height;
	if($(window).scrollTop() != scroll_to) {
		$('.form-wizard').stop().animate({scrollTop: scroll_to}, 0);
	}
}

function bar_progress(progress_line_object, direction) {
	var number_of_steps = progress_line_object.data('number-of-steps');
	var now_value = progress_line_object.data('now-value');
	var new_value = 0;
	if(direction == 'right') {
		new_value = now_value + ( 100 / number_of_steps );
	}
	else if(direction == 'left') {
		new_value = now_value - ( 100 / number_of_steps );
	}
	progress_line_object.attr('style', 'width: ' + new_value + '%;').data('now-value', new_value);
}

jQuery(document).ready(function() {
    
    /*
        Form
    */
    $('.form-wizard fieldset:first').fadeIn('slow');
    
    $('.form-wizard .required').on('focus', function() {
    	$(this).removeClass('input-error');
    });
    
    // next step
    $('.form-wizard .btn-next').on('click', function() {
    	var parent_fieldset = $(this).parents('fieldset');
    	var next_step = true;
    	// navigation steps / progress steps
    	var current_active_step = $(this).parents('.form-wizard').find('.form-wizard-step.active');
    	var progress_line = $(this).parents('.form-wizard').find('.form-wizard-progress-line');
    	
    	// fields validation
    	parent_fieldset.find('.required').each(function() {
    		if( $(this).val() == "" ) {
    			$(this).addClass('input-error');
    			next_step = false;
    		}
    		else {
    			$(this).removeClass('input-error');
    		}
    	});
    	// fields validation
    	
    	if( next_step ) {
    		parent_fieldset.fadeOut(400, function() {
    			// change icons
    			current_active_step.removeClass('active').addClass('activated').next().addClass('active');
    			// progress bar
    			bar_progress(progress_line, 'right');
    			// show next step
	    		$(this).next().fadeIn();
	    		// scroll window to beginning of the form
    			scroll_to_class( $('.form-wizard'), 20 );
	    	});
    	}
    	
    });
    
    // previous step
    $('.form-wizard .btn-previous').on('click', function() {
    	// navigation steps / progress steps
    	var current_active_step = $(this).parents('.form-wizard').find('.form-wizard-step.active');
    	var progress_line = $(this).parents('.form-wizard').find('.form-wizard-progress-line');
    	
    	$(this).parents('fieldset').fadeOut(400, function() {
    		// change icons
    		current_active_step.removeClass('active').prev().removeClass('activated').addClass('active');
    		// progress bar
    		bar_progress(progress_line, 'left');
    		// show previous step
    		$(this).prev().fadeIn();
    		// scroll window to beginning of the form
			scroll_to_class( $('.form-wizard'), 20 );
    	});
    });
    
    // submit
    $('.form-wizard').on('submit', function(e) {
    	
    	// fields validation
    	$(this).find('.required').each(function() {
    		if( $(this).val() == "" ) {
    			e.preventDefault();
    			$(this).addClass('input-error');
    		}
    		else {
    			$(this).removeClass('input-error');
    		}
    	});
    	// fields validation
    	
    });
    
    
});





// image uploader scripts 

var $dropzone = $('.image_picker'),
    $droptarget = $('.drop_target'),
    $dropinput = $('#inputFile'),
    $dropimg = $('.image_preview'),
    $remover = $('[data-action="remove_current_image"]');

$dropzone.on('dragover', function() {
  $droptarget.addClass('dropping');
  return false;
});

$dropzone.on('dragend dragleave', function() {
  $droptarget.removeClass('dropping');
  return false;
});

$dropzone.on('drop', function(e) {
  $droptarget.removeClass('dropping');
  $droptarget.addClass('dropped');
  $remover.removeClass('disabled');
  e.preventDefault();
  
  var file = e.originalEvent.dataTransfer.files[0],
      reader = new FileReader();

  reader.onload = function(event) {
    $dropimg.css('background-image', 'url(' + event.target.result + ')');
  };
  
  console.log(file);
  reader.readAsDataURL(file);

  return false;
});

$dropinput.change(function(e) {
  $droptarget.addClass('dropped');
  $remover.removeClass('disabled');
  $('.image_title input').val('');
  
  var file = $dropinput.get(0).files[0],
      reader = new FileReader();
  
  reader.onload = function(event) {
    $dropimg.css('background-image', 'url(' + event.target.result + ')');
  }
  
  reader.readAsDataURL(file);
});

$remover.on('click', function() {
  $dropimg.css('background-image', '');
  $droptarget.removeClass('dropped');
  $remover.addClass('disabled');
  $('.image_title input').val('');
});

$('.image_title input').blur(function() {
  if ($(this).val() != '') {
    $droptarget.removeClass('dropped');
  }
});

// image uploader scripts
		</script>
	
</body>
</html>
