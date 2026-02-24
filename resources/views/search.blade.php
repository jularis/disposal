<?php 
use Illuminate\Support\Str; 
use App\Http\Controllers\FindsubmitController;
?> 
@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
 



 <!-- Inner Bnner -->
    <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll"> 
        <div class="inner-banner">
            <h3><?php echo stripslashes($pageTitle);?></h3>
            <ul class="tm-breadcrum">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>">Accueil</a></li>
                  <li>Recherche</li>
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

                    <div class="col-md-9 col-sm-8">
                        <!-- latest  news slider -->
 

                        <!-- latest list posts -->
                        <div class="post-widget m-0">

                            <!-- Post List -->
                            <?php
                 
                if(count($liste))
                { 
                ?>
                            <!-- Post List -->
                             <div class="p-30 light-shadow white-bg">
                                <ul class="list-posts" id="catPage_listing">

                                    <?php
                 
                foreach($liste as $data)
                {
                 $titre=Str::limit($data->title,60); 
                            $libelle=Str::limit(strip_tags($data->body),200);  
                            $url = FindsubmitController::searchurl($data->category_id);
                ?>
                                    <li>
                                        <div class="row">
                                        <!-- thumbnail -->
                                        <div class="col-sm-4 col-xs-5">
                                            <div class="post-thumb"> 
                                            @if($data->image)<img src="{{ asset('storage/app/public/'.$data->image) }}" alt="">@endif
                                                 <span class="post-badge"><?php echo stripslashes($data->name); ?></span>
                                                 <div class="thumb-hover">
                                                    <div class="position-center-center">
                                                        <a href="<?php echo url(''); ?>/<?php echo $url[0];?>/<?php echo $data->slug; ?>" class="fa fa-link"></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- thumbnail -->

                                        <!-- post detail -->
                                        <div class="col-sm-8 col-xs-7">

                                            <div class="post-content">
                                                <h4><a href="<?php echo url(''); ?>/<?php echo $url[0];?>/<?php echo $data->slug; ?>"><?php echo stripslashes($titre); ?></a></h4>
                                               
                                                <p><?php echo stripslashes($libelle); ?>
                                                <a href="<?php echo url(''); ?>/<?php echo $url[0];?>/<?php echo $data->slug; ?>" class="read-more">Lire la suite</a></p>
                                            </div>

                                        </div>
                                        <!-- post detail -->
                                        </div>
                                    </li>
                                     <?php
        
        } 
           ?>
                                     

                                </ul>
                            </div>
                              <?php
       
        } 
           ?>
                            <!-- Post List -->
                            <!-- Post List -->

                             <?php //echo $pagination; ?>

                        </div>
                        <!-- latest list posts -->

                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-3 col-md-3 col-sm-4">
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