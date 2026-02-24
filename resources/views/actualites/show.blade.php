<?php use App\Http\Controllers\FindsubmitController; ?>
@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
<?php use Illuminate\Support\Str; ?>
 

        <!-- Inner Bnner -->
        <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll"> 
        <div class="inner-banner">
            <h3><?php echo stripslashes($res->title);?></h3>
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
                                        <h3><?php echo stripslashes($pageTitle);?></h3>
                                        <!-- title -->

                                        <!-- Post meta -->
                                        <div class="post_meta_holder">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <!-- post meta -->
                                                    <ul class="post-meta"> 
                                                        <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($res->created_at));?></li>
                                                        <li><i class="fa fa-eye"></i><?php echo $res->visites; ?></li>
                                                        
                                                    </ul>
                                                    <!-- post meta -->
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
                                        <!-- post description -->
                                        <div class="post-desc">

                                             <?php if(isset($res->audio) && $res->audio =''): ?>
                                                  
                                    <!-- Insert to your webpage where you want to display the audio player -->
                        <div id="amazingaudioplayer-1" style="display:block;position:relative;width:100%;max-width:420px;height:auto;margin:0px auto 0px;">
                        <ul class="amazingaudioplayer-audios" style="display:none;">
                                <li data-artist="" data-title="<?php echo stripslashes($res->title); ?>" data-album="" data-info="" data-image="
                                <?php if($res->image): ?><?php echo asset('storage/app/public/'.$res->image);?>
                                <?php else: ?>
                                <?php echo asset('storage/app/public/audiofile.png'); ?>
                                <?php endif; ?>
                                " data-duration="0">
                                    <div class="amazingaudioplayer-source" data-src="{{ asset('storage/app/public/'.$res->audio) }}" data-type="audio/mpeg" />
                                    
                                </li>
                            </ul>
                        </div>
                        <!-- End of body section HTML codes -->
                        <?php endif;?>
                                            <?php echo stripslashes($res->video); ?>
                                           <?php echo stripslashes($res->body); ?>
                                            <!-- thumbs -->
                                         
                                        </div>
                                        <!-- post description --> 

                                        <div class="row mb-20" id="lightgallery">
                                        <?php  
                                    if($res->galeries)
                                    {
              $i=0; $images = json_decode($res->galeries);  
              foreach($images as $datas)
			  {
                ?>
                        <!-- Item 1 -->
                         <div class="col-sm-4 col-md-4">
                                <div class="entry-wrapper">
                                    <div class="entry-cover"> 
                                        
                                        <span data-exthumbimage="{{asset('storage/app/public/'.$datas)}}" data-src="{{asset('storage/app/public/'.$datas)}}" class="icon-bx-xs check-km" title="<?php echo stripslashes($pageTitle);?>">        
                                              <a href="javascript:void();" class=""> <img src="{{asset('storage/app/public/'.$datas)}}" alt="images" ></a>
                                            </span>
                                    </div>
                                    
                                </div>
                            </div>
                        <?php
                $i++; 
                }
            }
                    ?>
                                        </div>
                                        
                                    </div>

                                    <!-- post detail -->

                                </article>
                                <!-- blog artical -->
                               
                            </div>
                            <!-- blog detail -->
                            <!-- comments area -->
                            <div class="comments-area mb-30">
                               
                                <!-- Heading -->
                                <div class="primary-heading">
                                    <h2>Commentaires</h2>
                                </div>
                                <!-- Heading -->

                                <div class="comment-holder p-30 light-shadow white-bg">
                                 <div class="fb-comments" data-href="<?php echo url()->current();?>" data-width="100%" data-numposts="5" data-colorscheme="light" style="width: 100%;"></div>
                                </div>
                            </div>
                            <!-- comments area -->
                                  
  <?php
                     if(isset($categ_plus) && count($categ_plus))
                        {
 
                            ?>
                            <!-- Slider Widget -->
                            <div class="post-widget">

                                <!-- Heading -->
                                <div class="primary-heading">
                                    <h2>AUTRES ACTUALITES</h2>
                                </div>
                                <!-- Heading -->

                                <!-- post slider -->
                                <div class="light-shadow gray-bg p-30"> 
                                    <div id="post-slider-2">
<?php
                      
                            $i=1;
                        foreach($categ_plus as $data)
                        {
                             
                            $titre=Str::limit($data->title,60); 
                            $libelle=Str::limit(strip_tags($data->body),200); 
                             
                            ?>
                                        <!-- post -->
                                        <div class="post style-1">

                                            <!-- thumbnail -->
                                            <div class="post-thumb"> 
                                                <img src="{{ asset('storage/app/public/'.$data->image) }}" alt="">
                                                <span class="post-badge"><?php echo stripslashes($data->name);?></span>

                                                <!-- post thumb hover -->
                                                <div class="thumb-hover">
                                                    <div class="position-center-center">
                                                        <a href="<?php echo url('actualites/'.$data->slug); ?>" class="fa fa-link"></a>
                                                    </div>
                                                </div>
                                                <!-- post thumb hover -->
                                                
                                            </div>
                                            <!-- thumbnail -->
                                            <div class="post-content">
                                                <ul class="post-meta"> 
                                                    <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($data->created_at));?></li>
                                                    <li><i class="fa fa-eye"></i><?php echo $data->visites; ?></li>
                                                </ul>
                                                <h5 class="m-0"><a href="<?php echo url('actualites/'.$data->slug); ?>"><?php echo stripslashes($titre); ?></a></h5>
                                            </div>
                                        </div>
                                        <!-- post -->
                                         <?php
        $i++;
        } 
           ?>
                   
 
                                    </div>
                                </div>
                                <!-- post slider -->

                            </div>
                            <!-- Slider Widget -->
                              <?php 
                                        } 
                                           ?>

                            
 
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
    @endsection