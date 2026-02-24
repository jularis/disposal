<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head> 
    <meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Meta Tags -->
<meta name="google-site-verification" content="<?php echo setting('site.google-site-verification')?? ''; ?>" /> 
    <meta property="og:title" content="<?php echo $fbTitre ?? ''; ?>" />
<meta property="og:type" content="article" />
<meta property="og:url" content="<?php echo $fbUrl ?? ''; ?>" />
<meta property="og:image" content="<?php echo $fbImage ?? ''; ?>" />
<meta property="og:site_name" content="<?php echo url()->current(); ?>" />
<meta property="fb:app_id" content="{{setting('site.FacebookAppID')}}" />
<meta property="og:description" content="<?php echo $fbDescription ?? ''; ?>"/>
<title>{{ $pageTitle }}</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('storage/app/public/'.setting('site.favicon')) }}">  
    <link href='https:/fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
<link href='https:/fonts.googleapis.com/css?family=Fira+Sans:400,300italic,300,400italic,500,500italic,700,700italic' rel='stylesheet' type='text/css'>
 
<link rel="stylesheet" href="{{ asset('public/cssnew/bootstrap/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('public/cssnew/responsive.css') }}">
<link rel="stylesheet" href="{{ asset('public/cssnew/plugin.css') }}">
<link rel="stylesheet" href="{{ asset('public/cssnew/animate.css') }}">
<link rel="stylesheet" href="{{ asset('public/cssnew/transition.css') }}">
<link rel="stylesheet" href="{{ asset('public/cssnew/icomoon.css') }}">
<link rel="stylesheet" href="{{ asset('public/cssnew/style.css') }}">
<link rel="stylesheet" href="{{ asset('public/cssnew/global.css') }}">
<link rel="stylesheet" href="{{ asset('public/cssnew/color-1.css') }}">
<link rel="stylesheet" href="{{ asset('public/cssnew/jquery.sidr.dark.css') }}">

<link rel="stylesheet" href="{{ asset('public/cssnew/font-awesome.min.css') }}">  
<link href="{{ asset('public/switcher/switcher.css') }}" rel="stylesheet" type="text/css"/> 
<link rel="stylesheet" id="skins" href="{{ asset('public/cssnew/color-1.css') }}" type="text/css" media="all">
<link type="text/css" rel="stylesheet" href="{{ asset('public/plugins/lightgallery/css/lightgallery.min.css') }}" /> 
<link rel="stylesheet" type="text/css" href="{{ asset('public/css/pli.css') }}">

    <link rel="stylesheet" href="{{ asset('public/cssnew/photobox.css') }}"> 
    <script js="{{ asset('public/jsnew/modernizr.js') }}"></script>
    <script src="{{ asset('public/jsnew/vendor/jquery.js') }}"></script>        
<script src="{{ asset('public/jsnew/vendor/bootstrap.min.js') }}"></script> 
    <script src="{{ asset('public/jsnew/validator.min.js') }}"></script> 

<link rel="stylesheet" type="text/css" href="{{ asset('public/lecteur/audioplayerengine/initaudioplayer-1.css') }}">
 <script src="{{ asset('public/lecteur/audioplayerengine/amazingaudioplayer.js') }}"></script>
    <script src="{{ asset('public/lecteur/audioplayerengine/initaudioplayer-1.js') }}"></script>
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
                <div class="col-md-8 col-md-offset-2">  
                    @if(session()->has('error'))
                <div class="alert alert-danger alert-dismissable">
                         <h1>Vous n'êtes pas autoris&eacute; &agrave; acc&eacute;der &agrave; cette page</h1>          
                </div>
                @endif 
                @if(session()->has('successEnr'))
               <div class="alert alert-success alert-dismissable text-center">
                    <h1  style="color:#FFFFFF;"><i class="fa fa-check-circle fa-5x"></i></h1>
                     <h1  style="color:#FFFFFF;">F&eacute;licitations! <br>Votre enregistrement a &eacute;t&eacute; correctement enregistr&eacute;.<br>Le r&eacute;sultat de votre enregistrement vous sera communiqu&eacute; dans quelques jours.</h1>
                </div>
              
                @endif
                @if(session()->has('successPre'))
               <div class="alert alert-success alert-dismissable text-center">
                    <h1  style="color:#FFFFFF;"><i class="fa fa-check-circle fa-5x"></i></h1>
                     <h1  style="color:#FFFFFF;">F&eacute;licitations!<br> Votre pr&eacute;-enregistrement a &eacute;t&eacute; correctement enregistr&eacute;.<br>
                     Voici votre code d'inscription  <strong style="color:red;">{{ session()->get('accesskey') }}</strong> qui va vous servir &agrave; finaliser votre inscription prochaine.<br>Veuillez bien garder ce code.</h1>
                </div> 
                @endif
                    </div>
 
                
                </div>
            </div>
        </div>
    </main>
    </div>
<!-- Wrapper -->
<script src="{{ asset('public/jsnew/parallax.js') }}"></script>               
<script src="{{ asset('public/jsnew/datepicker.js') }}"></script>                 
<script src="{{ asset('public/jsnew/ninja-slider.js') }}"></script>                 
<script src="{{ asset('public/jsnew/thumbnail-slider.js') }}"></script>                 
<script src="{{ asset('public/jsnew/countdown.js') }}"></script> 
<script src="{{ asset('public/jsnew/modal.js') }}"></script>                 
<script src="{{ asset('public/jsnew/classie.js') }}"></script>      
<script src="{{ asset('public/jsnew/owl-carousel.js') }}"></script>  
<script src="{{ asset('public/jsnew/scrollbar.js') }}"></script> 
<script src="{{ asset('public/jsnew/prettyPhoto.js') }}"></script>  
<script src="{{ asset('public/jsnew/contact-form.js') }}"></script>           
<script src="{{ asset('public/jsnew/bxslider.js') }}"></script>           
<script src="{{ asset('public/jsnew/isotope.pkgd.js') }}"></script>   
<script src="{{ asset('public/jsnew/jquery.photobox.js') }}"></script>  
<script src="{{ asset('public/jsnew/jquery.sidr.min.js') }}"></script>
<script src="{{ asset('public/plugins/masonry/masonry-3.1.4.js') }}"></script><!-- MASONRY -->
<script src="{{ asset('public/plugins/masonry/masonry.filter.js') }}"></script><!-- MASONRY -->
 
<script src="{{ asset('public/jsnew/main.js') }}"></script>   
</body>
</html>