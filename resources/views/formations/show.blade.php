<?php use App\Http\Controllers\FindsubmitController; ?>
@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
@if($res !=null)

        <!-- Inner Bnner -->
        <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll"> 
        <div class="inner-banner">
            <h3><?php echo stripslashes($res->name);?></h3>
            <ul class="tm-breadcrum">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>">Accueil</a></li>
                <li><?php
                    if($res->parent_id==null) $idparent = $res->category_id;
                    else $idparent = $res->parent_id;
                     echo FindsubmitController::findContent($idparent);
                     ?></li>              
            </ul>
        </div>
    </section>
    <!-- Inner Bnner -->
    <!-- Main Content -->
    <main class="main-wrap" id="post-detail"> 
        <div class="theme-padding">
            <div class="container">
                <div class="row">

                     

                    <div class="col-lg-9 col-md-9 col-sm-12">
                        <div class="content">

                            <!-- blog detail -->
                            <div class="post-widget light-shadow white-bg">

                                <!-- blog artical -->
                                <article class="post">
                                    
                                    <!-- blog pot thumb -->
                                    <div class="post-thumb"> 
                                     
                            @if($res->image)<img src="{{ asset('storage/app/public/'.$res->image) }}" alt="" class="popup-gallery img-responsive">@endif
                                        <span class="post-badge"><?php echo stripslashes($res->name);?></span>
                                    </div>
                                    <!-- blog pot thumb -->

                                    <!-- post detail -->
                                    <div class="post-info p-30">

                                        <!-- title -->
                                        <h3><?php echo stripslashes($res->name);?></h3>
                                        <!-- title -->

                                        <!-- Post meta -->
                                        <div class="post_meta_holder">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    
                                                </div>
                                                <div class="col-md-6">
                                                    <!-- social icons --> 
                                                    <div class="blog-social">
                                                        <span class="share-icon btn-social-icon btn-adn"  data-toggle="tooltip" data-placement="top"    title="Partagez">
                                                            <span class="fa fa-share-alt"></span>
                                                        </span>
                                                        <ul>
                                                            <li>
                                                                <a class="btn-social-icon btn-facebook share_facebook" href="#" data-url="<?php echo url()->current();?>"  data-toggle="tooltip" data-placement="top" title="Partage sur Facebook">
                                                                    <span class="fa fa-facebook"></span>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="btn-social-icon btn-twitter share_twitter" href="#" data-url="<?php echo url()->current();?>"  data-toggle="tooltip" data-placement="top" title="Poste sur Twitter">
                                                                    <span class="fa fa-twitter"></span>
                                                                </a>
                                                            </li>
                                                            
                                                            
                                                        </ul>                                                   
                                                    </div>
                                                    <!-- social icons --> 
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Post meta -->
                                        <!-- post body -->
                                        <div class="post-desc">
                                            <?php echo stripslashes($res->video); ?>
                                           <?php echo stripslashes($res->body); ?>
                                            <!-- thumbs -->
                                         
                                        </div>
                                        <!-- post body --> 
                                        
                                    </div>

                                    <!-- post detail -->

                                </article>
                                <!-- blog artical -->
                               
                            </div>
                            <!-- blog detail -->
                    
 
                        </div>



                    </div>

                     <!-- Sidebar -->
                     <div class="col-lg-3 col-md-3 col-sm-12">
                        @include('sidebar')
                    </div>
                    <!-- Sidebar -->

                </div>
            </div>
            <!-- Content -->
        </div>       
    </main>
    <!-- main content -->
 
  @else
<!-- Start 404 Error Area -->
<section class="error-area ptb-80">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="error-content">
                            <h3>404</h3>
                            <h4>D&eacute;sol&eacute;</h4>
                            <p>La page que vous cherchez n'a pas &eacute;t&eacute; trouv&eacute;.</p>
                            <a href="{{ url('') }}" class="btn btn-primary"><i class="fa fa-angle-double-left"></i> Retour &agrave; l'accueil</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End 404 Error Area -->
          
   
  @endif

@endsection


 