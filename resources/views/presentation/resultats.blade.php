<?php use App\Http\Controllers\FindsubmitController; ?>
@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
@if(count($res))


        <!-- Inner Bnner -->
        <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll"> 
        <div class="inner-banner">
            <h3>{{$res[0]->name}}</h3>
            <ul class="tm-breadcrum">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>">Accueil</a></li>
                <li><?php
                    if($res[0]->parent_id==null) $idparent = $res[0]->category_id;
                    else $idparent = $res[0]->parent_id;
                     echo FindsubmitController::findContent($idparent);
                     ?></li>              
            </ul>
        </div>
    </section>
    
	<!-- ============================================================== -->
   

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
                         
                            <!-- Post List -->
                             <div class="p-30 light-shadow white-bg">
                                <ul class="list-posts" id="catPage_listing">

                                    <?php
                 
                foreach($res as $data)
                {
                  
                            
                ?>
                                    <li>
                                        <div class="row">
                                        <!-- thumbnail -->
                                        <div class="col-sm-2 col-xs-2">
                                            <div class="post-thumb author2"> 
                                            @if($data->image)<img src="{{ asset('storage/app/public/'.$data->image) }}" alt="">@endif
                                                <span class="post-badge"><?php echo stripslashes($data->name); ?></span>
                                                 <div class="thumb-hover">
                                                    <div class="position-center-center">
                                                        <a href="{{ asset('storage/app/public/'.$data->audio) }}" class="fa fa-link" target="_blank"></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- thumbnail -->

                                        <!-- post detail -->
                                        <div class="col-sm-10 col-xs-10">

                                            <div class="post-content">
                                                <h4><a href="{{ asset('storage/app/public/'.$data->audio) }}"  target="_blank"><?php echo stripslashes($data->title); ?></a></h4>
                                                <ul class="post-meta">
                                                    <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($data->created_at));?></li>
                                                    <li><i class="fa fa-eye"></i><?php echo $data->visites; ?></li>
                                                     
                                                </ul> 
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
                              
                            <!-- Post List -->
                            <!-- Post List -->

                            <!-- pagination -->
                         <?php //echo $pagination; ?>
                            <!-- pagination -->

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

 