<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head> 
    <meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Meta Tags -->
<meta name="google-site-verification" content="<?php echo $GoogleVerification ?? ''; ?>" />
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<meta name="description" content="<?php echo $MetaDescription ?? ''; ?>" /> 
<meta name="robots" content="index, follow"/>
<meta name="keywords" content="<?php echo $MetaKeywords ?? ''; ?>" />
<meta name="author" content="Jularis" />
<!-- Page Title -->
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PRO-Jeunes : ') }} @yield('title')</title>
<meta property="og:title" content="<?php echo $fbTitre ?? ''; ?>" />
<meta property="og:type" content="article" />
<meta property="og:url" content="<?php echo $fbUrl ?? ''; ?>" />
<meta property="og:image" content="<?php echo $fbImage ?? ''; ?>" />
<meta property="og:site_name" content="<?php echo url(''); ?>" />
<meta property="fb:app_id" content="163364467777839" />
<meta property="og:description" content="<?php echo strip_tags($fbDescription ?? '') ?? ''; ?>"/>
    <!-- Google Fonts of Lato -->
     <!-- Normalize CSS -->   
<!--Favicon-->
    <link rel="icon" type="image/x-icon" href="<?php if(isset($favicon)){echo asset('images/site_logo').'/'.$favicon;}else{echo asset('images/site_logo').'/'.$sitelogo;} ?>"> 
    <link href='https:/fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
<link href='https:/fonts.googleapis.com/css?family=Fira+Sans:400,300italic,300,400italic,500,500italic,700,700italic' rel='stylesheet' type='text/css'>
 
<link rel="stylesheet" href="{{ asset('cssnew/bootstrap/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('cssnew/responsive.css') }}">
<link rel="stylesheet" href="{{ asset('cssnew/plugin.css') }}">
<link rel="stylesheet" href="{{ asset('cssnew/animate.css') }}">
<link rel="stylesheet" href="{{ asset('cssnew/transition.css') }}">
<link rel="stylesheet" href="{{ asset('cssnew/icomoon.css') }}">
<link rel="stylesheet" href="{{ asset('cssnew/style.css') }}">
<link rel="stylesheet" href="{{ asset('cssnew/global.css') }}">
<link rel="stylesheet" href="{{ asset('cssnew/color-1.css') }}">
<link rel="stylesheet" href="{{ asset('cssnew/jquery.sidr.dark.css') }}">

<link rel="stylesheet" href="{{ asset('cssnew/font-awesome.min.css') }}">  
<link href="{{ asset('switcher/switcher.css') }}" rel="stylesheet" type="text/css"/> 
<link rel="stylesheet" id="skins" href="{{ asset('cssnew/color-1.css') }}" type="text/css" media="all">
<link type="text/css" rel="stylesheet" href="{{ asset('plugins/lightgallery/css/lightgallery.min.css') }}" /> 
<link rel="stylesheet" type="text/css" href="{{ asset('css/pli.css') }}">

    <link rel="stylesheet" href="{{ asset('cssnew/photobox.css') }}"> 
    <script js="{{ asset('jsnew/modernizr.js') }}"></script>
    <script src="{{ asset('jsnew/vendor/jquery.js') }}"></script>        
<script src="{{ asset('jsnew/vendor/bootstrap.min.js') }}"></script> 
    <script src="{{ asset('jsnew/validator.min.js') }}"></script> 

<link rel="stylesheet" type="text/css" href="{{ asset('lecteur/audioplayerengine/initaudioplayer-1.css') }}">
 <script src="{{ asset('lecteur/audioplayerengine/amazingaudioplayer.js') }}"></script>
    <script src="{{ asset('lecteur/audioplayerengine/initaudioplayer-1.js') }}"></script>
    <script type="text/javascript">
        var baseURL = "{{ url('') }}"; 
    </script>
<!-- Styles --> 
<style type="text/css">
    
 #subscribe-me .close
  {
    opacity:1;
    float: none;
  }
  #subscribe-me .modal {
    margin: 0;
    z-index: 2000;
  }
  .theme-padding {
    padding: 0px 0;
}
</style>    

</head>
<body>
@section('title', $pageTitle)
@include('analyticstracking')
@include('fb-root')
<!-- Wrapper -->
<nav id="top-menu" class="light-shadow">
    <div class="left-header">
        <div class="" style="width: 30px;position: relative;display: inline-block;"></div>
     
        <div class="color-fun-blue heavy-weight header-block" style="padding-top: 0;">
                <div class="main-nav clearfix">
        <div class="container">
            <div class="row">
                <nav class="site-navigation navigation">
                    <div class="site-nav-inner pull-left">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                          <span class="sr-only">Toggle navigation</span>
                          <span class="icon-bar"></span>
                          <span class="icon-bar"></span>
                          <span class="icon-bar"></span>
                        </button>

                        <div class="collapse navbar-collapse navbar-responsive-collapse">
                            <ul class="nav navbar-nav">
                                <li class="active">
                                    <a href="#"><i class="fa fa-home fa-2x"></i></a> 
                                </li>
                                  <li class="">
                                    <a href="#" style="min-height: 58px;margin-left: 4px;line-height: 30px;font-size: 25px;"><?php echo strtoupper(stripslashes($pageTitle));?></a> 
                                </li>

                            </ul><!--/ Nav ul end -->
                        </div><!--/ Collapse end -->

                    </div><!-- Site Navbar inner end -->
                </nav><!--/ Navigation end --> 
            </div><!--/ Row end -->
        </div><!--/ Container end -->
    </div><!-- Menu wrapper end -->
</div>

    </div>
    <div class="right-header clickable"> 
    <a class="signup-link header-block" href="{{ url('enroll') }}" style="color: #fff;">
                 &nbsp;&nbsp;<i class="fa fa-sign-in fa-2x"></i>
                <span class=" heavy-weight">RETOUR A L'ESPACE</span>
            </a>
         
                </div>
</nav>
<div class="wrap push">
<?php use Illuminate\Support\Str; ?>

          <!-- Inner Bnner -->
          <section class="banner-parallax "> 
        <div class="inner-banner"> 
        </div>
    </section>
    <!-- Inner Bnner -->
    
    <!-- Main Content -->
    <main class="main-wrap" id="post-detail"> 
        <div class="theme-padding">
            <div class="container">
                <div class="row">
                <div class="col-md-6 col-md-offset-3 text-center">  
                <div class="panel panel-success">
            <div class="panel-heading">
                <h3 class="panel-title">CODE D'IDENTIFICATION</h3>
            </div>
            <div class="panel-body">
            <?php
                    
                    $error = session()->get('error');
                    if($error)
                    {
                ?>
                <div class="alert alert-danger alert-dismissable" style="color: #FFFFFF;font-size: 24px;">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $error; session()->remove('error'); ?>                    
                </div>
                <?php } ?>
                <?php  
                    $success = session()->get('success');
                    if($success)
                    {
                ?>
                <div class="alert alert-success alert-dismissable" style="color: #FFFFFF;">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $success; session()->remove('success'); ?>
                </div>
                <?php } ?>
                <form method="POST" action="/enroll/identification">
                @csrf
                    <div class="form-group">
                        <label for="accesskey" class="form-label">Entrez le code fourni lors de votre pré-enregistrement. Ce code va vous permettre d'accéder au formulaire d'enregistrement.</label>
                    <input type="text" name="accesskey" class="form-control" maxlength="8" minlength="8" autocomplete="off" required="" style="    font-size: 30px;
    text-align: center;
    color: #F00; font-weight:bolder;text-transform:uppercase;"
    > 
                    </div>
                    <div class="form-group">
                    <button type="submit" class="btn btn-success btn-lg">VALIDER</button> 
                    </div>
                </form> 
                
            </div>
            </div>
                    </div>
 
                
                </div>
            </div>
        </div>
    </main>
    </div>
<!-- Wrapper -->
<script src="{{ asset('jsnew/parallax.js') }}"></script>               
<script src="{{ asset('jsnew/datepicker.js') }}"></script>                 
<script src="{{ asset('jsnew/ninja-slider.js') }}"></script>                 
<script src="{{ asset('jsnew/thumbnail-slider.js') }}"></script>                 
<script src="{{ asset('jsnew/countdown.js') }}"></script> 
<script src="{{ asset('jsnew/modal.js') }}"></script>                 
<script src="{{ asset('jsnew/classie.js') }}"></script>      
<script src="{{ asset('jsnew/owl-carousel.js') }}"></script>  
<script src="{{ asset('jsnew/scrollbar.js') }}"></script> 
<script src="{{ asset('jsnew/prettyPhoto.js') }}"></script>  
<script src="{{ asset('jsnew/contact-form.js') }}"></script>           
<script src="{{ asset('jsnew/bxslider.js') }}"></script>           
<script src="{{ asset('jsnew/isotope.pkgd.js') }}"></script>   
<script src="{{ asset('jsnew/jquery.photobox.js') }}"></script>  
<script src="{{ asset('jsnew/jquery.sidr.min.js') }}"></script>
<script src="{{ asset('plugins/masonry/masonry-3.1.4.js') }}"></script><!-- MASONRY -->
<script src="{{ asset('plugins/masonry/masonry.filter.js') }}"></script><!-- MASONRY -->
 
<script src="{{ asset('jsnew/main.js') }}"></script>   
</body>
</html>

