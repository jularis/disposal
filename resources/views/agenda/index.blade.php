@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
<?php use Illuminate\Support\Str; ?>  
<!-- Inner Bnner -->
    <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll"> 
        <div class="inner-banner">
            <h3>Notre agenda</h3>
            <ul class="tm-breadcrum">
                <li><a href="<?php echo url(''); ?>">Accueil</a></li>
                 <li class="active">Notre agenda</li>
            </ul>
        </div>
    </section>
    <!-- Inner Bnner --> 


    <!-- Main Content -->
    <main class="wrapper"> 
        <div class="theme-padding">
            <div class="container">

                <!-- Main Content Row -->
                <div class="row">

                       

                    <div class="col-lg-9 col-md-9 col-sm-12">
                        <!-- latest  news slider -->
                        
                        <!-- Slider Widget -->

                        <!-- latest list posts -->
                        <div class="post-widget m-0">

                            <!-- Post List -->
                            <?php
                 $i=1;
                if(isset($res) && count($res))
                { 
                ?>
                            <!-- Post List -->
                             <div class="p-30 light-shadow white-bg">
                                <ul class="list-posts" id="catPage_listing">

                                    <?php
                 
                foreach($res as $data)
                {
                 $title=stripslashes($data->title); 
                            $libelle=Str::limit(strip_tags($data->body),200); 
                            $img='events-icon.jpg';
                            if($data->image){$img=$data->image;}

                            $img2='events-icon.jpg';
                            if($data->image){$img2=$data->image;}

                            $Texp=explode('-',$data->date_debut);
									$mois=$Texp[1];
									$annee=$Texp[0];
									$jour=$Texp[2];
										if($data->date_fin){ $Texp1=explode('-',$data->date_fin);
									$mois1=$Texp1[1];
									$annee1=$Texp1[0];
									$jour1=$Texp1[2];
						$fin=' -'.$jour1.' '.$mois1.' '.$annee1;}
						else{ $fin='';} 
						 
						$img2='<img src="'.asset('/storage/app/public/').'/'.$img2.'" class="img img-responsive" style="width: 100%;"/>';
                ?>
                                    <li>
                                        <div class="row">
                                        <!-- thumbnail -->
                                        <div class="col-sm-3 col-xs-3">
                                            <div class="post-thumb author"> 
                                                <img src="{{ asset('storage/app/public/'.$img) }}" alt=""> 
                                                 <div class="thumb-hover">
                                                    <div class="position-center-center">
                                                        <a  href="javascript:void();" data-toggle="modal" data-target="#exampleModal<?php echo $i; ?>" class="fa fa-link details"></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- thumbnail -->

                                        <!-- post detail -->
                                        <div class="col-sm-9 col-xs-9">

                                            <div class="post-content">
                                            	<ul class="post-meta">
                                                    <li class="time"><?php echo date('d-m-Y', strtotime($data->date_debut));?> - <?php echo date('d-m-Y', strtotime($data->date_fin));?></li>
                                                    <li class="time"><?php echo $data->heure_debut;?> - <?php echo $data->heure_debut;?></li>
                                                    <li class="time"><?php echo $data->villes_nom;?></li>
                                                </ul>
                                                <h4><a href="javascript:void();" data-toggle="modal" data-target="#exampleModal<?php echo $i; ?>"
                                                 style="font-weight: 900;"><?php echo stripslashes($title); ?></a></h4>
                                                
                                                <p><?php echo stripslashes($libelle); ?>
                                                </p>
                                            </div>

                                        </div>
                                        <!-- post detail -->
                                        </div>


                                        <!-- Modal -->
<div class="modal fade" id="exampleModal<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel<?php echo $i; ?>" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel<?php echo $i; ?>">EVENT DETAILS</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <div class="row">
<div class="col-md-12 col-sm-12">
<div class="highlight-bg has-padding-xs event-details"> 
<div class="ed-content"> <span class="fa fa-calendar"></span> <?php echo $jour.' '.$mois.' '.$annee.''.$fin; ?> <br>
<span class="fa fa-clock-o"></span> <?php echo $data->heure_debut.' &agrave; '.$data->heure_fin; ?> <br>
<span class="fa fa-map-marker"></span> <?php echo $data->villes_nom; ?></div>
</div>
</div>
<div class="col-md-12 col-sm-12 bulletin">
<h4 class="media-heading"><?php echo stripslashes($data->title); ?></h4>
<p class="media-content"><?php echo $img2.stripslashes($data->body); ?></p> 
 </div>
</div>
      </div> 
    </div>
  </div>
</div>


                                        

                                    </li>
                                     <?php
                                     $i++;
        
        } 
           ?>
                                     

                                </ul>
                            </div>
                              <?php
       
        } 
           ?>
                            <!-- Post List -->
                            <!-- Post List -->

                            {{ $res->links() }}

                        </div>
                        <!-- latest list posts -->
 
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        @include('sidebar')
                    </div>
                    <!-- Sidebar -->

                </div>   
                <!-- Main Content Row -->

            </div>
        </div>  
    </main>
    <!-- main content -->

    @endsection