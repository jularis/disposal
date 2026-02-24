<?php use App\Http\Controllers\FindsubmitController; ?>
@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
@if(count($res))


        <!-- Inner Bnner -->
        <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll"> 
        <div class="inner-banner">
            <h3>Nos partenaires</h3>
            <ul class="tm-breadcrum">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>">Accueil</a></li>
                <li>Nos partenaires</li>              
            </ul>
        </div>
    </section>
    
	<!-- ============================================================== -->
   
 <!-- Main Content -->
 <main class="main-wrap" id="post-detail"> 
        <div class="theme-padding">
            <div class="container">
                <div class="row">

                     

                    <div class="col-md-12 col-sm-12">
                        <div class="content">
  <div class="post-widget light-shadow white-bg partener ">
    <ul id="masonry" class="row">
                     <?php
                       
                        foreach($res as $data)
                        {
                             
                            $titre=Str::limit($data->title,60); 
                            $libelle=stripslashes($data->body); 
                            ?>
                    <li class="col-md-4 col-sm-6 card-container">
                      <div class="icon-bx-partner bx-style-1 p-a30 center">
                            <a href="<?php echo $data->slug; ?>" data-toggle="tooltip" title="<?php echo stripslashes($data->title); ?>" target="_blank">@if($data->image)<img src="{{ asset('storage/app/public/'.$data->image) }}" alt="">@endif</a>
                            
                        </div> 
                        <h4 style="background: #f1f1f1;padding: 4px;"><?php echo $libelle; ?></h4>
                    </li>
                <?php 
        } 
           
                ?>
    </ul>
                </div>
              
                         
                        </div>



                    </div>
 

                </div>
            </div>
            <!-- Content -->
        </div>       
    </main>
    <!-- main content -->
 
  @else
<!-- Start 404 Error Area --> 
<main class="main-wrap" id="post-detail"> 
        <div class="theme-padding">
            <div class="container">
                <div class="row">
                <img src="{{ asset('storage/app/public/404.png') }}" alt="" class="popup-gallery img-responsive">
            </div>
            </div>
            <!-- Content -->
        </div>       
    </main>
   <!-- End 404 Error Area --> 
   
  @endif

@endsection

  