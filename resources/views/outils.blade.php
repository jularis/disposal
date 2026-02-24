@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
<?php use Illuminate\Support\Str; ?>
<!-- Inner Bnner -->
    <section class="banner-parallax overlay-dark" data-image-src="" data-parallax="scroll"> 
        <div class="inner-banner">
            <h3><?php echo stripslashes($pageTitle);?></h3>
            <ul class="tm-breadcrum">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>/">Accueil</a></li>
                <li>Nos outils e-Learning</li>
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
                        
                        <!-- Slider Widget -->

                        <!-- latest list posts -->
                        <div class="post-widget m-0">

                            <!-- Post List -->
                            <?php
                 
                if(isset($res) && count($res))
                { 
                ?>
                            <!-- Post List -->
                             <div class="p-30 light-shadow white-bg">
                                <ul class="list-posts" id="catPage_listing">

                                    <?php
                 
                foreach($res as $data)
                {
                 $titre=$data->title;  
                            $ext=substr(strrchr($data->fichier,'.'),1);
                              if(!$ext){$ext='file';} 
                            
                ?>
                                    <li>
                                        <div class="row">
                                        <!-- thumbnail -->
                                        <div class="col-sm-2 col-xs-2">
                                            <div class="post-thumb author2"> 
                                                <img src="{{ asset('storage/app/public/'.$ext.'.png') }}" alt="">
                                                <span class="post-badge">Outils e-Learning</span>
                                                 <div class="thumb-hover">
                                                    <div class="position-center-center">
                                                        <a href="{{ asset('storage/app/public/'.$data->fichier) }}" class="fa fa-download" target="_blank"></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- thumbnail -->

                                        <!-- post detail -->
                                        <div class="col-sm-10 col-xs-10">

                                            <div class="post-content">
                                                <h4><a href="{{ asset('storage/app/public/'.$data->fichier) }}"  target="_blank"><?php echo stripslashes($titre); ?></a></h4>
                                                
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

                            <!-- pagination -->
                         <?php //echo $pagination; ?>
                            <!-- pagination -->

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

 