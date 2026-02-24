@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
<?php use Illuminate\Support\Str; ?>
<!-- Inner Bnner -->
    <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll"> 
        <div class="inner-banner">
            <h3>Opportunités à saisir</h3>
            <ul class="tm-breadcrum">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>/">Accueil</a></li>
                <li>Opportunités à saisir</li> 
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
                 
                if(isset($res) && count($res))
                { 
                ?>
                            <!-- Post List -->
                             <div class="p-30 light-shadow white-bg">
                                <ul class="list-posts" id="catPage_listing">

                                    <?php
                 
                foreach($res as $data)
                {
                 $title=Str::limit($data->title,60); 
                            $libelle=Str::limit(strip_tags($data->body),200); 
                            
                ?>
                                    <li>
                                        <div class="row">
                                        <!-- thumbnail -->
                                        <div class="col-sm-4 col-xs-4">
                                            <div class="post-thumb"> 
                                            @if($data->image)<img src="{{ asset('storage/app/public/'.$data->image) }}" alt="">@endif
                                                <span class="post-badge"><?php echo stripslashes($data->name); ?></span>
                                                 <div class="thumb-hover">
                                                    <div class="position-center-center">
                                                        <a href="<?php echo url(''); ?>/opportunite/<?php echo $data->slug; ?>" class="fa fa-link"></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- thumbnail -->

                                        <!-- post detail -->
                                        <div class="col-sm-8 col-xs-8">

                                            <div class="post-content">
                                                <h4><a href="<?php echo url(''); ?>/opportunite/<?php echo $data->slug; ?>"><?php echo stripslashes($title); ?></a></h4>
                                                <ul class="post-meta">
                                                    <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($data->created_at));?></li>
                                                    <li><i class="fa fa-eye"></i><?php echo $data->visites; ?></li>
                                                    
                                                    <li><i class="fa fa-comments-o"></i><?php echo $data->commentes; ?></li>
                                                </ul>
                                                <p><?php echo stripslashes($libelle); ?>
                                                <a href="<?php echo url(''); ?>/opportunite/<?php echo $data->slug; ?>" class="read-more">Lire la suite</a></p>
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

                            {{ $res->links() }}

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