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
                        <!-- latest  news slider -->
                        
                        <!-- Slider Widget -->

                        <!-- latest list posts -->
                        <div class="post-widget m-0">

                            <!-- Post List -->
                            <?php
                 
                if(isset($liste) && count($liste))
                { 
                ?>
                            <!-- Post List -->
                             <div class="p-30">
                                <ul class="list-posts" id="catPage_listing">
                                <table class="table dataTable">
                <thead>
                <tr> 
                  <th> 
                    </th>
                    </tr>
                </thead>
                <tbody>

                                    <?php
                 
                foreach($liste as $data)
                {
                 $title=Str::limit($data->nom_entreprise,60); 
                            $libelle=Str::limit(strip_tags($data->description),200); 
                            
                            if($data->logo){
                                $image = asset('storage/app/public/'.$data->logo);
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
                                            <span class="post-badge" style="left: -2px;top: -25px;"><?php echo stripslashes($data->type_entreprise); ?></span>
                                                 <div class="thumb-hover">
                                                    <div class="position-center-center">
                                                        <a href="<?php echo route('entreprises-energies.show',$data->slug); ?>" class="fa fa-link"></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- thumbnail -->

                                        <!-- post detail -->
                                        <div class="col-sm-12 col-xs-12 col-md-9">

                                            <div class="post-content">
                                            
                                                <h1><a href="<?php echo route('entreprises-energies.show',$data->slug); ?>"><?php echo stripslashes($data->nom_entreprise); ?></a></h1> 
                                                <p>
                                                <a href="<?php echo route('entreprises-energies.show',$data->slug); ?>" class="read-more"><?php echo stripslashes($data->industrie); ?></a></p>
                                                <p style=" margin-top: 10px; color: #838383;"><i class="fa fa-map-marker" style="font-size: 20px;"></i>  <?php echo stripslashes($data->localisation); ?></p>
                                                <ul class="post-meta" style="margin: 10px;">
                                                    <li><a href="https://www.google.com/maps?daddr=<?php echo stripslashes($data->gps); ?>" target="_blank" style="color:#9b3092; font-weight:bold;"><div style="
    border-radius: 100%;
    width: 30px;
    height: 30px; 
    border: 1px solid #9b3092;
    color: #9b3092;float: left; ">
                                                        <i class="fa fa-map-marker" style="font-size: 20px;margin-left: 8px;margin-top: 4px;"></i></div><div style="float:right;    margin-top: 6px;">&nbsp;&nbsp; Itinéraire</div></li></a>
                                                    <li>
                                                    
    <a href="<?php echo stripslashes($data->siteweb); ?>" target="_blank"  style="color:#9b3092; font-weight:bold;"><div style="
    border-radius: 100%;
    width: 30px;
    height: 30px; 
    border: 1px solid #9b3092;
    color: #9b3092;float: left; "><i class="fa fa-globe" style="font-size: 20px;margin-left: 5px;margin-top: 4px;"></i></div> <div style="float:right; margin-top: 6px;">&nbsp;&nbsp;Site web</div></a></li>

<li><a href="mailto:<?php echo stripslashes($data->email); ?>" target="_blank"  style="color:#9b3092; font-weight:bold;"><div style="
                                                    border-radius: 100%;
                                                    width: 30px;
                                                    height: 30px; 
                                                    border: 1px solid #9b3092;
                                                    color: #9b3092;float: left; "><i class="fa fa-envelope" style="font-size: 20px;margin-left: 5px;margin-top: 4px;"></i></div> <div style="float:right; margin-top: 6px;">&nbsp;&nbsp;<?php echo stripslashes($data->email); ?></div></a></li>
                                                </ul>
                                                <p><?php echo stripslashes($libelle); ?></p>
                                            </div>

                                        </div>
                                        <!-- post detail -->
                                        </div>
                       
                                    </li>
                                    </td>
                  </tr>
                                     <?php
        
        } 
           ?>
                  </tbody>
              </table>                   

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