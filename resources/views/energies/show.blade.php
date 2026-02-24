<?php use App\Http\Controllers\FindsubmitController; ?>
@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
<?php use Illuminate\Support\Str; ?>
<style type="text/css">
    .post-thumb .post-badge::before{
        display:none !important;
    }
    </style>
   <!-- Inner Bnner -->

        <!-- Inner Bnner -->
        <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll"> 
        <div class="inner-banner">
        <h1 style="font-size: 58px;color: #FFFFFF;">ENTREPRISES DU SECTEUR ENERGIE</h1> 
        </div>
    </section>


    <!-- Main Content -->
    <main class="wrapper"> 
        <div class="theme-padding">
            <div class="container">

                <!-- Main Content Row -->
                <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="pull-right">
                        <a href="<?php echo route('entreprises-energies.index'); ?>"><button class="btn btn-warning"><i class="fa fa-reply fa-3x"></i></button></a>
                    </div>
                </div>

                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <!-- latest  news slider -->
                        
                        <!-- Slider Widget -->

                        <!-- latest list posts -->
                        <div class="post-widget m-0">

                            <!-- Post List -->
                            <?php
                 
                if(isset($res))
                { 
                ?>
                            <!-- Post List -->
                             <div class="p-30">
                                <ul class="list-posts" id="catPage_listing">
                

                                    <?php
                  
                            
                            if($res->logo){
                                $image = asset('storage/app/public/'.$res->logo);
                            }else{
                                $image = "https://www.projeunes.org/public/imgs/default-image.jpg";
                            }
                           
                ?>
                 <tr style="background: none !important; border: none;">
                    <td style="border-top: none;">
                                    <li style=" background: #FFF; margin-bottom: 30px; margin-top: 30px;border: 2px solid #9b3092;">
                                  
                                        <div class="row">
                                        <!-- thumbnail -->
                                        <div class="col-sm-12 col-xs-12 col-md-3">
                                            <div class="post-thumb"> 
                                           <img src="{{ $image }}" alt="">
                                            <span class="post-badge" style="left: -2px;top: -32px;"><?php echo stripslashes($res->type_entreprise); ?></span>
                                                 <div class="thumb-hover">
                                                    <div class="position-center-center"> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- thumbnail -->

                                        <!-- post detail -->
                                        <div class="col-sm-12 col-xs-12 col-md-9">

                                            <div class="post-content">
                                            
                                                <h1><a href="#"><?php echo stripslashes($res->nom_entreprise); ?></a></h1> 
                                                <p>
                                                <a href="#" class="read-more"><?php echo stripslashes($res->industrie); ?></a></p>
                                                <p style=" margin-top: 10px; color: #838383;"><i class="fa fa-map-marker" style="font-size: 20px;"></i>  <?php echo stripslashes($res->localisation); ?></p>
                                                <ul class="post-meta" style="margin: 10px;">
                                                <li>
                                                    
                                                    <a href="#" target="_blank"  style="color:#9b3092; font-weight:bold;"><div style="
                                                    border-radius: 100%;
                                                    width: 30px;
                                                    height: 30px; 
                                                    border: 1px solid #9b3092;
                                                    color: #9b3092;float: left; "><i class="fa fa-user" style="font-size: 20px;margin-left: 5px;margin-top: 4px;"></i></div> <div style="float:right; margin-top: 6px;">&nbsp;&nbsp;<?php echo stripslashes($res->responsable); ?></div></a></li>
<li>
                                                    
                                                    <a href="#" target="_blank"  style="color:#9b3092; font-weight:bold;"><div style="
                                                    border-radius: 100%;
                                                    width: 30px;
                                                    height: 30px; 
                                                    border: 1px solid #9b3092;
                                                    color: #9b3092;float: left; "><i class="fa fa-graduation-cap" style="font-size: 20px;margin-left: 5px;margin-top: 4px;"></i></div> <div style="float:right; margin-top: 6px;">&nbsp;&nbsp;<?php echo stripslashes($res->poste); ?></div></a></li>

                                                </ul>
                                                <ul class="post-meta" style="margin: 10px;">
                                                <li><a href="mailto:<?php echo stripslashes($res->email); ?>" target="_blank"  style="color:#9b3092; font-weight:bold;"><div style="
                                                    border-radius: 100%;
                                                    width: 30px;
                                                    height: 30px; 
                                                    border: 1px solid #9b3092;
                                                    color: #9b3092;float: left; "><i class="fa fa-envelope" style="font-size: 20px;margin-left: 5px;margin-top: 4px;"></i></div> <div style="float:right; margin-top: 6px;">&nbsp;&nbsp;<?php echo stripslashes($res->email); ?></div></a></li>
                                                <li><a href="https://www.google.com/maps?daddr=<?php echo stripslashes($res->gps); ?>" target="_blank" style="color:#9b3092; font-weight:bold;"><div style="
    border-radius: 100%;
    width: 30px;
    height: 30px; 
    border: 1px solid #9b3092;
    color: #9b3092;float: left; ">
                                                        <i class="fa fa-map-marker" style="font-size: 20px;margin-left: 8px;margin-top: 4px;"></i></div><div style="float:right;    margin-top: 6px;">&nbsp;&nbsp; Itinéraire</div></li></a>
                                                    <li>
                                                    
    <a href="<?php echo stripslashes($res->siteweb); ?>" target="_blank"  style="color:#9b3092; font-weight:bold;"><div style="
    border-radius: 100%;
    width: 30px;
    height: 30px; 
    border: 1px solid #9b3092;
    color: #9b3092;float: left; "><i class="fa fa-globe" style="font-size: 20px;margin-left: 5px;margin-top: 4px;"></i></div> <div style="float:right; margin-top: 6px;">&nbsp;&nbsp;Site web</div></a></li>
                                                </ul>
                                                <p><?php echo stripslashes($res->description); ?></p>
                                            </div>

                                        </div>
                                        <!-- post detail -->
                                        </div>
                       
                                    </li>
                                              

                                </ul>
                            </div>
                              <?php
       
        } 
           ?>
                            <!-- Post List -->
                            <!-- Post List -->
 

                        </div>
                        <!-- latest list posts -->

                    </div>
 
                </div>   
                <!-- Main Content Row -->

            </div>
        </div>  
    </main>
    <!-- main content -->
    @endsection