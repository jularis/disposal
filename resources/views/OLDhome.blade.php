@extends('layouts.app')
@section('title', $pageTitle) 
@section('content')
 <?php use Illuminate\Support\Str;
 use Illuminate\Support\Arr;
 ?>
@if(count($une))
    <!-- Banner slider -->
    <div class="banner-slider">
        
        <!-- slider main slides -->
        <div id="ninja-slider" class="ninja-slider">
            <div class="slider-inner">
                <ul>
            @foreach($une as $data)
                     

                           {{ $title=Str::limit(strip_tags($data->title),100) }} 
                           {{ $libelle=Str::limit(strip_tags($data->body),200) }} 
                      
                    <li>
                        <a class="ns-img" href="{{ asset('storage/app/public/'.$data->image) }}"></a>
                        <!-- caption -->
                        <div class="caption-holder">
                            <div class="container p-relative">
                                <div class="caption">
                                    <span>{{ stripslashes($data->name) }}</span>
                                    <h2><a href="{{ url('') }}/actualites/{{ $data->slug }}">{{ stripslashes($title) }}</a></h2>
                                    <div class="post-meta"> 
                                        <span><i class="icon-clock"></i>{{  $data->created_at }}</span>
                                        <span><i class="fa fa-eye"></i>{{ $data->visites }}</span> 
                                    </div>
                                    <p><?php echo stripslashes($libelle); ?></p>
                                </div>
                            </div>
                        </div>
                        <!-- caption -->
                    </li>
              @endforeach

           
                </ul>
                <div class="fs-icon" title="Agrandir/Fermer"></div>
            </div>
        </div>
        <!-- slider main slides -->
          <!-- Banner Thumnail -->
        <div class="banner-thumbnail">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-5 col-xs-6 pull-right">
                        <div id="thumbnail-slider">
                            <div class="inner">
                                <ul class="post-wrap-list">
                                     <?php
                      
                           $i=1;
                        foreach($une as $data)
                        {
                             
                            $title=Str::limit(strip_tags($data->title),60); 
                            if($i==1) $active='active';
                            else $active='';

                            ?>
                                    <li class="{{ $active }}">
                                        <div class="post-wrap small-post">

                                            <div class="post-thumb">
                                                <img src="{{ asset('storage/app/public/'.$data->image) }}" alt="post">
                                            </div>
                                            <div class="post-content">
                                                <h4><a href="#">{{ stripslashes($title) }}</a></h4>
                                                <ul class="post-meta">
                                                    <li><i class="icon-clock"></i>{{ $data->created_at }}</li>
                                                    <li><i class="fa fa-eye"></i>{{ $data->visites }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
<?php


              $i++;
              }
                            ?>

                                     

                                </ul>
                            </div>
                        </div>
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div>
        <!-- Banner Thumnail -->
 

    </div>
    <!-- Banner slider -->
    @endif

 
    <!-- Main Content -->
    <main class="wrapper"> 
        <div class="theme-padding">
            <div class="container">
 
                <!-- latest  news slider -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="post-widget mb-60">
 
                              <div class="white-bg p-30 light-shadow slider-post"> 
                              <div class="widget">
                                    <ul class="aside-social">
                                        <li class="fb">
                                            <a href="http:/elearning.projeunes.org/" target="_blank"><i class="fa fa-tablet fa-2x"></i><span>Acc&eacute;dez <br>&agrave; l'E-learning</span></a>
                                        </li>
                                        <li class="tw">
                                            <a href="{{ url('') }}/agenda"><i class="fa fa-calendar-o fa-2x"></i> <span class="text">Acc&eacute;dez <br>&agrave; l'agenda</span></a> 
                                        </li>
                                        <li class="fb md-trigger" >
                                            <a href="{{ url('') }}/enroll" style="background: #ec9c08;"><i class="fa fa-edit fa-2x"></i> <span class="text">Enr&ocirc;le-toi <br> en ligne maintenant</span></a>
                                        </li>
                                        <li class="tw">
                                            <a href="{{ url('') }}/outils"><i class="fa fa-cogs fa-2x"></i> <span class="text">Acc&eacute;dez <br>&agrave; la bo&icirc;te &agrave; outils</span></a>
                                        </li>
                                         <li class="fb">
                                            <a href="{{ url('') }}/opportunite"><i class="fa fa-tasks fa-2x"></i> <span class="text">Acc&eacute;dez <br>&agrave; l'espace opportunit&eacute;s</span></a>
                                        </li>
                                         
                                    </ul>
                                </div>
                            </div>
                            <!-- post slider -->

                        </div>
                    </div>
                </div>
                


                <!-- Main Content Row -->
                <div class="row">
 
                    <!-- Content -->
                    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-8 r-full-width">

                        <!-- Detail Post Widget -->
                        <div class="post-widget">
                            <div class="row">
                                <?php
                                
                     if(count($videos))
                        {

                            $data = $videos[0];
                             $title=Str::limit(strip_tags($data->title),60); 
                            $libelle=Str::limit(strip_tags($data->body),200); 
                          

                            ?>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                    <!-- Secondary Heading -->
                                    <div class="primary-heading">
                                        <h2>NOS VIDEOS</h2>
                                    </div>
                                    <!-- Secondary Heading -->

                                    <!-- Post -->
                                    <div class="post style-2 white-bg light-shadow">

                                        <!-- Post Img -->
                                        <div class="post-thumb">
                                            <img src="{{ asset('storage/app/public/'.$data->image) }}" alt="detail">
                                            <span class="post-badge"><?php echo stripslashes($data->title); ?></span>
                                            <div class="thumb-hover">
                                                <div class="position-center-center">
                                                    <a href="{{ url('') }}/galeries/<?php echo $data->slug; ?>" class="fa fa-link"></a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Post Img -->

                                        <!-- Post Detil -->
                                        <div class="post-content cat-listing">
                                            <h4><a href="{{ url('') }}/galeries/<?php echo $data->slug; ?>"><?php echo stripslashes($title); ?></a></h4>
                                            <p><?php echo stripslashes($libelle); ?></p>
                                            <ul class="post-wrap-list">
                                                <?php
                                               Arr::pull($videos,0);
                        
                        foreach($videos as $data)
                        {
                             
                            $title=Str::limit(strip_tags($data->title),200); 
                            $libelle=Str::limit(strip_tags($data->body),200); 
                           ?>
                                                <!-- thumb small post -->
                                                <li class="post-wrap big-post" style="width: 48%;float: left;margin-bottom: 10px;height: 65px;">
                                                    <div class="post-thumb" style="width: 20%;">
                                                        <img src="{{ asset('storage/app/public/'.$data->image) }}" alt="post">
                                                    </div>
                                                    <div class="post-content">
                                                        <h4><a href="{{ url('') }}/galeries/<?php echo $data->slug; ?>"><?php echo stripslashes($title); ?></a></h4>
                                                        <ul class="post-meta">
                                                             <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($data->created_at));?></li>
                                                <li><i class="fa fa-eye"></i><?php echo $data->visites; ?></li> 
                                                        </ul>
                                                    </div>
                                                </li>
                                                <!-- thumb small post -->
                                                 <?php 
                                        } 
                                           ?>
                                                 

                                            </ul>
                                        </div>
                                        <!-- Post Detail -->

                                    </div>
                                    <!-- Post -->

                                </div>
                                 <?php
              }
                            ?>
                                        
                            </div>                            
                        </div>
                        <!-- Detail Post Widget -->
    

                       
                           <?php
                     if(count($opportunite))
                        {

                            $data = $opportunite[0];
                             $title=Str::limit(strip_tags($data->title),60); 
                            $libelle=Str::limit(strip_tags($data->body),200);  
                            ?>
                        <!-- post thumbs detail widget -->
                        <div class="post-widget">

                            <!-- Heading -->
                            <div class="primary-heading">
                                <h2>VOS OPPORTUNITES</h2>
                            </div>
                            <!-- Heading -->

                            <!-- post details -->
                            <div class="post-detail-wrap white-bg light-shadow p-30">
                                <div class="row">

                                    <!-- long post -->
                                    <div class="col-lg-6 col-sm-6 col-xs-12 smb-30">
                                        <div class="post style-1">

                                            <!-- Post Img -->
                                            <div class="post-thumb">
                                                <img src="{{ asset('storage/app/public/'.$data->image) }}" alt="detail">
                                                <span class="post-badge"><?php echo stripslashes($data->title); ?></span>
                                                <div class="thumb-hover">
                                                    <div class="position-center-center">
                                                        <a href="{{ url('') }}/opportunite/<?php echo $data->slug; ?>" class="fa fa-link"></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Post Img -->

                                            <!-- Post Detail -->
                                            <div class="post-content">
                                                <h4><a href="{{ url('') }}/opportunite/<?php echo $data->slug; ?>"><?php echo stripslashes($title); ?></a></h4>
                                                 <ul class="post-meta">
                                                       <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($data->created_at));?></li>
                                                <li><i class="fa fa-eye"></i><?php echo $data->visites; ?></li> 
                                                </ul>
                                                <p><?php echo stripslashes($libelle); ?>
                                                <a href="{{ url('') }}/opportunite/<?php echo $data->slug; ?>" class="read-more">Lire la suite</a></p>
                                            </div>
                                            <!-- Post Detail -->

                                        </div>
                                    </div>
                                    <!-- long post -->

                                    <!-- Post List -->
                                    <div class="col-lg-6 col-sm-6 col-xs-12">
                                        <ul class="post-wrap-list">
                                            
                                                 <?php 
                                                 Arr::pull($opportunite,0); 
                        foreach($opportunite as $data)
                        {
                             
                            $title=Str::limit(strip_tags($data->title),60); 
                            $libelle=Str::limit(strip_tags($data->body),200); 

                            ?>
                                            <li class="post-wrap big-post">
                                                <div class="post-thumb" style="
      height: 70px;
    overflow: hidden; 
    display: block;
">
                                                    <img src="{{ asset('storage/app/public/'.$data->image) }}" alt="post">
                                                </div>
                                                <div class="post-content">
                                                    <h4><a href="{{ url('') }}/opportunite/<?php echo $data->slug; ?>"><?php echo stripslashes($title); ?></a></h4>
                                                     <ul class="post-meta">
                                                          <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($data->created_at));?></li>
                                                <li><i class="fa fa-eye"></i><?php echo $data->visites; ?></li> 
                                                    </ul>
                                                </div>
                                            </li>
                                              <?php 
                                        } 
                                           ?>
                                        </ul> 
                                    </div>
                                    <!-- Post List -->

                                </div>
                            </div>
                            <!-- post details -->

                        </div>
                        <!-- post thumbs detail widget -->
 <?php 
                                        } 
                                           ?>
                        <?php
                     if(count($agendas))
                        {
 
                            ?>
                        <!-- Slider Widget -->
                        <div class="post-widget">

                            <!-- Heading -->
                            <div class="primary-heading">
                                <h2>QUOI DE NEUF?</h2>
                            </div>
                            <!-- Heading -->

                            <!-- post slider -->
                            <div class="light-shadow white-bg p-30 slider-post"> 
                                <div id="post-slider-2">
                                     <?php  
                                     $i=1;
                        foreach($agendas as $data)
                        {
                             
                            $title=Str::limit(strip_tags($data->title),60); 
                            $libelle=Str::limit(strip_tags($data->body),200); 

                            $img='events-icon.jpg';
                            if($data->image){$img=$data->image;}
 
                            ?>
                                    <!-- post -->
                                    <div class="post style-1" >

                                        <!-- post img -->
                                        <div class="post-thumb" style="height: auto;width: 100%;"> 
                                            <img src="{{ asset('storage/app/public/'.$img) }}" alt="" style="width: 100%;height: 100%;">
                                           
                                            <div class="thumb-hover">
                                                <div class="position-center-center">
                                                    <a href="javascript:void();" data-toggle="modal" data-target="#exampleModal<?php echo $i; ?>" class="fa fa-link"></a>
                                                </div>
                                            </div>                                                
                                        </div>
                                        <!-- post img -->

                                        <!-- post details -->
                                        <div class="post-content">
                                            <h4><a href="javascript:void();" data-toggle="modal" data-target="#exampleModal<?php echo $i; ?>"><?php echo stripslashes($title); ?></a></h4>
                                            <ul class="post-meta m-0">
                                                <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($data->created_at));?></li>
                                                <li><i class="fa fa-eye"></i><?php echo $data->visites; ?></li> 
                                            </ul>
                                        </div>
                                        <!-- post details -->

                                    </div>
                                    <!-- post -->
                   
                        <?php 
                        $i++;
                                        } 
                                           ?>
                                    
                                </div>

                            </div>
                            <!-- post slider -->
                            <?php  
                            $b=1;
                        foreach($agendas as $data)
                        {
                              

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
                     
                                                                            <!-- Modal -->
<div class="modal fade" id="exampleModal<?php echo $b; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel<?php echo $b; ?>" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel<?php echo $b; ?>">EVENT DETAILS</h5>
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
                        <?php 
                        $b++;
                                        } 
                                           ?>

                        </div>
                        <!-- Slider Widget -->

                         <?php 
                                        } 
                                           ?>

                       

                    </div>
                    <!-- Content -->

                    <!-- Sidebar -->
                    <div class="col-lg-3 col-md-3 col-xs-12 custom-re">
                        <div class="row">
                        <aside class="side-bar grid">

                    <?php
                     if(count($photos))
                        {
 
                            ?>
                            <!-- News Widget -->
                            <div class="grid-item col-lg-12 col-md-12 col-sm-4 col-xs-6 r-full-width">
                                <div class="widget">
                                    <h3 class="secondry-heading">PHOTOS</h3>
                                    <div class="horizontal-tabs-widget"> 
          
                                        <!-- Tab panes -->
                                        <div class="horizontal-tab-content tab-content">
                                            <div class="tab-pane fade active in" id="week">
                                                <ul class="post-wrap-list">
                                                     <?php  
                        foreach($photos as $data)
                        {
                             
                            $title=Str::limit(strip_tags($data->title),60); 
                            $libelle=Str::limit(strip_tags($data->body),200); 

                            ?>
                                                    <li class="post-wrap small-post">
                                                        <?php if($data->image){ ?><div class="post-thumb">
                                                          <img src="{{ asset('storage/app/public/'.$data->image) }}" alt="post">
                                                        </div>
                                                    <?php } ?>
                                                        <div class="post-content">
                                                            <h4><a href="{{ url('') }}/galeries/<?php echo $data->slug; ?>"><?php echo stripslashes($title); ?></a></h4>
                                                            <ul class="post-meta">
                                                               <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($data->created_at));?></li> 
                                                            </ul>
                                                        </div>
                                                    </li>
                                                 <?php 
                                        } 
                                           ?>
                                                </ul>
                                            </div>
                               
                                         
                                        </div>
                                        <!-- Tab panes -->

                                    </div>
                                </div>
                            </div>
                            <!-- News Widget -->

                             <?php 
                                        } 
                                           ?>
                             

                            <!-- facebook widget -->
                            <div class="grid-item col-lg-12 col-md-12 col-sm-4 col-xs-6 r-full-width">
                                <div class="widget">
                                    <h3 class="secondry-heading">Nous suivre sur facebook</h3>
                                   <div class="fb-page" data-href="<?php echo setting('site.SocialFacebook'); ?>" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true" data-show-posts="false"> </div>
                                </div>
                            </div>
                            <!-- facebook widget -->

                            
 
                             <?php
                     if(count($actualites))
                        {
 
                            ?>
                            <!-- News Widget -->
                            <div class="grid-item col-lg-12 col-md-12 col-sm-4 col-xs-6 r-full-width">
                                <div class="widget">
                                    <h3 class="secondry-heading">DERNIERES ARTICLES</h3>
                                    <div class="horizontal-tabs-widget">
 
          
                                        <!-- Tab panes -->
                                        <div class="horizontal-tab-content tab-content">
                                            <div class="tab-pane fade active in" id="week">
                                                <ul class="post-wrap-list">
                                                    <?php  
                        foreach($actualites as $data)
                        {
                             
                            $title=Str::limit(strip_tags($data->title),60); 
                            $libelle=Str::limit(strip_tags($data->body),200);   
                            

                            ?>
                                                    <li class="post-wrap small-post">
                                                        <div class="post-thumb">
                                                          <img src="{{ asset('storage/app/public/'.$data->image) }}" alt="post">
                                                        </div>
                                                        <div class="post-content">
                                                            <h4><a href="{{ url('') }}/actualites/<?php echo $data->slug; ?>"><?php echo stripslashes($title); ?></a></h4>
                                                            <ul class="post-meta">
                                                                <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($data->created_at));?></li>
                                                <li><i class="fa fa-eye"></i><?php echo $data->visites; ?></li> 
                                                            </ul>
                                                        </div>
                                                    </li>
                                                        <?php  
                        }
                            ?>
                                                   
                                                </ul>
                                            </div>
                                            
                                         
                                        </div>
                                        <!-- Tab panes -->

                                    </div>
                                </div>
                            </div>
                            <!-- News Widget -->


                             <?php
                     }
 
                            ?>
                           

                             <!-- Publicite widget -->
                            <div class="grid-item col-lg-12 col-md-12 col-sm-4 col-xs-6 r-full-width">
                                <div class="widget">
                                    <h3 class="secondry-heading">Twitter Feed</h3>
                                    <div class="add text-center">
                                     <a class="twitter-timeline" data-height="400" href="<?php echo setting('site.SocialTwitter'); ?>?ref_src=twsrc%5Etfw">Tweets by <?php echo setting('site.title'); ?></a> <script async src="https:/platform.twitter.com/widgets.js" charset="utf-8"></script>
                                    </div>
                                </div>
                            </div>
                            <!-- Publicite widget -->
                 
 

                        </aside>
                        </div>
                    </div>
                    <!-- Sidebar -->

                </div>   
                <!-- Main Content Row -->

            </div>
        </div>  

 <?php
                     if(count($formations))
                        {
 
                            ?>
        <!-- categories posts -->
        <div class="post-widget m-0 white-bg">
            <div class="cate-tab-navs">
                <div class="container">
                    <ul class="nav-justified">
                        <li class="active"><a data-target="#politics" data-toggle="tab" style="width: 200px;">NOS FORMATIONS</a></li> 
                    </ul>
                </div>
            </div>
            <div class="cate-tab-content theme-padding">
                <div class="container">
                    <div class="tab-content">
                        <div class="tab-pane active fade in" id="politics">
                            <div class="row slider-post">
  <?php  
                        foreach($formations as $data)
                        {
                             
                            $title=Str::limit(strip_tags($data->title),60); 
                            $libelle=Str::limit(strip_tags($data->body),200);  
                            ?>
                                <div class="col-sm-3 col-xs-6">

                                    <!-- post -->
                                    <div class="post style-1">

                                        <!-- post img -->
                                        <div class="post-thumb"> 
                                            <img src="{{ asset('storage/app/public/'.$data->image) }}" alt="">
                                            <span class="post-badge"><?php echo $data->title; ?></span>
                                            <div class="thumb-hover">
                                                <div class="position-center-center">
                                                    <a href="{{ url('') }}/formations/<?php echo $data->slugcat; ?>" class="fa fa-link"></a>
                                                </div>
                                            </div>                                                
                                        </div>
                                        <!-- post img -->

                                        <!-- post details -->
                                        <div class="post-content">
                                            <h4><a href="{{ url('') }}/formations/<?php echo $data->slugcat; ?>"><?php echo stripslashes($title); ?></a></h4>
                                          
                                        </div>
                                        <!-- post details -->

                                    </div>
                                    <!-- post -->

                                </div>
                 
 <?php
                    }
 
                            ?>

                            
                            </div>
                        </div>
 
                    </div>
                </div>
            </div>
        </div>     
        <!-- categories posts -->
         <?php
                    }
 
                            ?>

    </main>
    <!-- main content -->

    <?php
    use Illuminate\Support\Facades\Cookie;
    // if(setting('site.showMsgHome')=='oui' && Cookie::get('msgHome') ==null){
     if(setting('site.showMsgHome')=='oui'){
        ?>
  <div id="subscribe-me" class="modal fade subscribe-me sb sb-animation-fade" style="display: block;overflow: hidden;padding: 0; width:102%;">
<div class="modal-dialog" style="width: 100%;max-width: 100%;margin: 0;padding: 0;height: 100%;">
<div class="modal-content" style="width: 100%;padding: 0;border-radius: 0;margin: 0;width: 100%;height: 100%;background: rgb(2,0,36);
background: radial-gradient(circle, rgba(2,0,36,1) 0%, rgba(154,154,154,1) 50%, rgba(2,0,36,1) 100%);">
 
<div class="modal-body" style="padding: 0;"> 
<div class="row">

<div class="col-md-12 text-center">
     <div class="img-height" style="max-width: 700px;max-height: 700px;margin: 4px auto;"> 
     <a href="{{ setting('site.msgHomeUrl') }}" target="_blank"><img src="{{ asset('storage/app/public/'.setting('site.msgHome')) }}" class="img img-responsive" border="0" style="margin: 0 auto;width: auto;
    max-height: 550px;"></a> 
     </div>
     <div class="row">
     <div class="col-md-2 col-md-offset-3 col-sm-12 col-xs-12"><a href="{{ url('/enroll') }}"><button class="btn btn-success" >JE M'ENR&Ocirc;LE MAINTENANT <i class="fa fa-arrow-right"></i></button></a></div>
     <div class="col-md-5 col-sm-12 col-xs-12"><button type="submit" class="btn btn-danger" class="close"  data-dismiss="modal" aria-hidden="true">CONTINUER VERS LE SITE <i class="fa fa-home"></i></button></div> 
     </div>
 </div>
  
 
 </div> 
    </div>
    </div>
    </div>
  </div>  
 <?php
      }
      ?>

@endsection
