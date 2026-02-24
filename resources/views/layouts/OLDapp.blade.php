<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head> 
    <meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Meta Tags --> 
<meta name="author" content="Jularis" />
<meta name="description" content="<?php echo setting('site.MetaDescription') ?? ''; ?>" /> 
<meta name="Robots" CONTENT="All">
<meta name="keywords" content="<?php echo setting('site.MetaKeywords') ?? ''; ?>" />
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="<?php echo setting('site.google-site-verification')?? ''; ?>" /> 
    <meta property="og:title" content="<?php echo $fbTitre ?? ''; ?>" />
<meta property="og:type" content="article" />
<meta property="og:url" content="<?php echo $fbUrl ?? ''; ?>" />
<meta property="og:image" content="<?php echo $fbImage ?? ''; ?>" />
<meta property="og:site_name" content="<?php echo url()->current(); ?>" />
<meta property="fb:app_id" content="{{setting('site.FacebookAppID')}}" />
<meta property="og:description" content="<?php echo $fbDescription ?? ''; ?>"/>
<title>@yield('title')</title>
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
<link rel="stylesheet" href="{{ asset('public/cssnew/color-1.css') }}">
<link rel="stylesheet" href="{{ asset('public/cssnew/jquery.sidr.dark.css') }}">

<link rel="stylesheet" href="{{ asset('public/cssnew/font-awesome.min.css') }}">  
<link href="{{ asset('switcher/switcher.css') }}" rel="stylesheet" type="text/css"/> 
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
  <?php echo setting('site.googleAnalyticsCode'); ?>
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
</style>    

</head>
<body>
<?php echo setting('site.FacebookAPI'); ?>
<!-- Wrapper -->
<div class="wrap push">

<!-- Header -->
<div class="header-wrap">

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="row">

                <!-- Top Left Nav -->
                <div class="col-sm-12 col-xs-12">
                    <ul class="top-left">
                        <li>Pour plus d'informations :</li>  
                        <li><i class="fa fa-phone"></i><?php echo setting('site.ContactPhone'); ?></li>     
                        <li><i class="fa fa-envelope-o"></i><?php echo setting('site.ContactEmail'); ?></li>
                        <li><i class="fa fa-map-marker"></i><?php echo setting('site.ContactAddr'); ?></li>
                    </ul>
                </div>
                <!-- Top Left Nav -->


            </div>
        </div>
    </div>
    <!-- Top Bar -->




       <!-- start:page header mobile -->
        <header id="page-header-mobile" class="visible-xs">
            
            <!-- start:sidr -->
            <div id="sidr">
                <form id="search-form-mobile"  method="POST" action="{{ url('recherche') }}">
                    <input type="text" name="searchText" placeholder="Recherche" />
                </form>
                {{ menu('front-menu','menu') }} 
                
            </div>
            <!-- end:sidr -->
            
            <!-- start:row -->
            <div class="row">
                
                <!-- start:col -->
                <div class="col-xs-6">
                    <!-- start:logo -->
                    <h1><a href="{{ url('') }}"><img src="{{ asset('storage/app/public/'.setting('site.logo')) }}" alt="" style="height: 40px;" /></a></h1>
                    <!-- end:logo -->
                </div>
                <!-- end:col -->
                
                <!-- start:col -->
                <div class="col-xs-6 text-right">
                    <a id="nav-expander" href="#sidr"><span class="fa fa-th"></span></a>
                </div>
                <!-- end:col -->
                
            </div>
            <!-- end:row -->
            
        </header>
        <!-- end:page header mobile -->
        
        <!-- start:page header -->
        <header id="page-header" class="hidden-xs">
            
            <!-- start:header-branding -->
            <div id="header-branding">
            
                <!-- start:container -->
                <div class="container">
                    
                    <!-- start:row -->
                    <div class="row">
                    
                        <!-- start:col -->
                        <div class="col-sm-2 col-md-2">
                            <!-- start:logo -->
                            <h1><a href="{{ url('') }}"><img src="{{ asset('storage/app/public/'.setting('site.logo')) }}" alt="" style="height: 90px;" /></a></h1>
                            <!-- end:logo -->
                        </div>
                        <!-- end:col -->
                        
                        <!-- start:col -->
                        <div class="col-sm-10 col-md-10">
                            
                                            
            <!-- start:header-navigation -->
            <div id="header-navigation">
             
                    
                    <!-- start:menu -->
                    <nav id="menu">   
                        {{ menu('front-menu','menu') }} 
                    </nav>
                    <!-- end:menu -->
                     
                
            </div>
            <!-- end:header-navigation -->                

                        </div>
                        <!-- end:col -->
                        
                    
                    </div>
                    <!-- end:row -->

                </div>
                <!-- end:container -->
                
             </div>
            <!-- end:header-branding -->
                                                                            
        </header>
        <!-- end:page header -->  





</div>
<!-- Header -->
 
            @yield('content')
           <!-- Footer Starts -->
    <footer class="footer">

<!-- Footer Columns -->
<div class="footer-columns">
    <div class="container">
        <div class="row position-r theme-padding">
              <div class="col-lg-12 col-sm-12 col-xs-12 r-full-width bail-padding">
                <div class="footer-widget">
                <div class="row">
        <div class="col-sm-3 col-md-3">
            <div class="footer-item text-center">
            <a href="http://www.mastercardfdn.org" target="_blank" data-toggle="tooltip" title="mastercard foundation"><img src="{{ asset('storage/app/public/'.setting('site.Mastercard')) }}" alt="mastercard foundation" class="logo-bottom" > </a>
            </div>
        </div>
        <div class="col-sm-6 col-md-6"> 
            <div class="footer-item text-justify" style="color:#FFFFFF;">
            <?php  echo setting('site.description'); ?>
        </div>
        </div>
         
        <div class="col-sm-3 col-md-3">
            <div class="footer-item text-center">
                <a href="https://www.rescue.org/" target="_blank" data-toggle="tooltip" title="IRC"><img src="{{ asset('storage/app/public/'.setting('site.irc')) }}" alt="IRC" class="logo-bottom" style="max-height: 112px;"> 
                 </a>
            </div>
        </div> 
    </div>
</div>
              </div>
            <!-- widget -->
            <div class="col-lg-4 col-sm-4 col-xs-6 r-full-width">
                <!-- Contact widget -->
                <div class="footer-widget">
                    <div class="contact-list">


                        <ul>
                            <li><i class="fa fa-map-marker"></i><?php echo setting('site.ContactAddr'); ?></li>
                            <li><i class="fa fa-headphones"></i><?php echo setting('site.ContactPhone'); ?> / <?php echo setting('site.ContactFix'); ?></li>
                            <li><i class="fa fa-envelope-o"></i><?php echo setting('site.ContactEmail'); ?></li> 
                        </ul>
                    </div>
                </div>
                <!-- Contact widget -->
            
            </div>
            <!-- widget -->

            
            <!-- widget -->
            <div class="col-lg-8 col-sm-8 col-xs-6 r-full-width">
                <!-- quick links -->
                <div class="footer-widget mb-30">
                    <h3>LES LIENS UTILES</h3>
                    <div class="quick-links">
                    {{ menu('footer-menu','menu-footer') }}
                    </div>
                </div>
                <!-- quick links -->

            </div>
            <!-- widget --> 
            <!-- back To Button -->
            <span id="scrollup" class="scrollup"><i class="fa fa-angle-up"></i></span>
            <!-- back To Button -->
            
        </div>
    </div>
</div>
<!-- Footer Columns -->

<!-- Copyright Bar -->
<div class="sub-footer">
    <div class="container">
        <div class="copyright-bar">
            <p><?php echo setting('site.Copyright'); ?></p>
           
        </div>
    </div>
</div>
<!-- Copyright Bar --> 

</footer>
<!-- Footer Starts -->

</div>
<!-- Wrapper -->



<!-- register model -->
<div class="md-modal md-effect-1 login-modal font-oswald" id="register-popup">
<div class="md-content"> 

<!-- or -->
<span class="or-seprator">Plaintes ou Suggestions</span>
<!-- or -->

<!-- sign up form -->
<form class="signup-form" id="plaintesForm" method="POST">
    <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-user"></i></span>
        <input type="text" class="form-control" id="nomp" name="nomp" placeholder="Votre nom*" required="">
    </div>
    <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-phone"></i></span>
        <input type="text" class="form-control" id="phonep" name="phonep" placeholder="Numero de telephone*" required="">
    </div>  
     <div class="input-group"> 
        <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
        <textarea class="form-control" name="messagep" id="messagep" placeholder="Message*" rows="10" required=""></textarea> 
    </div>
    <div class="form-group"> 
        <div id="successp"></div>
        <button class="btn green full-width" type="submit"><span>Envoyer</span></button>
    </div> 
</form>
<!-- sign up form -->
<a class="md-close pull-right" href="#"></a>
</div>
</div>
<!-- register model -->


<!-- serach modal -->
<div class="md-modal md-effect-7 search-modal font-oswald" id="search-popup">
<div class="md-content">
<!-- serach form -->
<form class="search-form" method="POST" action="{{ route('recherche.store')}}">
    @csrf
    <input class="form-control" placeholder="Entrer un mot &agrave; rechercher" type="text" name="searchText">
</form>
<a class="md-close pull-right fa fa-times" href="#"></a>
<!-- serach form -->
</div>
</div>
<!-- serach modal -->


<!-- overlay -->
<div class="md-overlay"></div>


<div class="ot-follow-share">
<a href="{{ url('enroll') }}" target="_blank"><button class="btn btn-danger" style="border-radius: 4px;
    padding: 1px 5px;
    font-size: 14px;
    border: none;">Enr&ocirc;le-toi<br>maintenant</button></a>
<a href="<?php echo setting('site.SocialFacebook'); ?>" class="ot-color-facebook" data-h-title="Facebook"  target="_blank"><i class="fa fa-facebook"></i></a>
<a href="<?php echo setting('site.SocialTwitter'); ?>" class="ot-color-twitter" data-h-title="Twitter"  target="_blank"><i class="fa fa-twitter"></i></a>                
<a href="<?php echo setting('site.SocialYoutube'); ?>" class="ot-color-google-plus" data-h-title="Youtube"  target="_blank"><i class="fa fa-youtube"></i></a>
</div>

<div class="modal fade" id="myModal" tabindex="-3" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
<div class="modal-dialog" style="max-width: 70%;">
<div class="modal-content" >

<div class="modal-body" id="events">  
   

</div> 
</div> 
</div> 
</div>

<script type="text/javascript">function add_chatinline(){var hccid=79561711;var nt=document.createElement("script");nt.async=true;nt.src="https://mylivechat.com/chatinline.aspx?hccid="+hccid;var ct=document.getElementsByTagName("script")[0];ct.parentNode.insertBefore(nt,ct);}
add_chatinline(); </script>

    <script src="{{ asset('public/plugins/lightgallery/js/lightgallery-all.js') }}"></script>
    <script type="text/javascript">
    $(document).ready(function() {
        $("#lightgallery").lightGallery({ 
                selector : '.check-km',
                loop:true,
                thumbnail:true,
                exThumbImage: 'data-exthumbimage'
        }); 
    });
</script>
<script src="{{ asset('public/jsnew/jquery.scrolling-tabs.min.js') }}"></script>
    <script>
        
        $(activate);
        function activate() {
            $('.event-tabs')
                .scrollingTabs({
                  scrollToTabEdge: true       
                })
                .on('ready.scrtabs', function() {
                $('.tab-content').show();
            });
        }
    </script>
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
<!-- thm custom script --> 
<?php
        if(setting('site.showMsgHome')=='oui')
        {
        ?>
        <script type="text/javascript">
// Initialisation de la temporisation 
$(window).on('load', function() {
        $('#subscribe-me').modal('show');
       setTimeout(function(){$('#subscribe-me').modal('hide')},120000);
   
      });
               
             </script>
             <?php
         }
         ?>
    
<script> 
 $('#article-gallery').photobox('a',{ time:0 });
 
 
$(window).scroll(function () {
            if ($(document).scrollTop() <= 130) {
                $('.header-wrap').removeClass('fixeMenu'); 
            } else {
                $('.header-wrap').addClass('fixeMenu'); 
            }
        });


</script> 

    <script>
      var globalurls = "{{ url('') }}";
        $(".details").click(function(){
            var id=$(this).attr('data-id');  
             
            $.ajax({
                type:'GET',
                url: globalurls+'/agenda/quick_view',
                data:'id='+id,
                success:function(html){ 
                    $('#events').html(html); 
                    
                $('#myModal').modal('show'); 
                },
            error: function(html){
            alert(html); 
            }

            });
        });
    </script>
    <!-- /theme JS files --> 
 
      <script> 
 $('.tooltips').tooltip();
  </script>
    <script>
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
    });
    </script>
     <script type="text/javascript">
    var requestForm = $('#plaintesForm');

    if (requestForm.length) {
        requestForm.validator().on('submit', function(e) {
     
var racine = "{{ url('') }}";
   var urlbase= racine+'formsubmit/';
            var $this = $(this),
                $target = requestForm.find('#successp');

            if (e.isDefaultPrevented()) {
                 
                $target.html("<div class='alert alert-success'><p>Veuillez remplir tous les champs obligatoires.</p></div>");
            } else {
               

                $.ajax({
                    url: urlbase+'formcontact',
                    type: "POST",
                    data: requestForm.serialize(),
                    beforeSend: function () {
                        $target.html("<div class='alert alert-info'><p>Chargement ...</p></div>");
                    },
                    success: function (text) {
                        if (text == "success") {
                            $('#plaintesForm')[0].reset();
                            $target.html("<div class='alert alert-success'><p>Votre plainte & Suggestions ont ete bien enregistre.</p></div>");
                        } else {
                            $target.html("<div class='alert alert-success'><p>" + text + "</p></div>");
                        }
                        setTimeout(function(){ $target.fadeOut('slow') }, 5000);
                    }
                });
                return false;
            }
        });
    }
</script> 
    <script type="text/javascript">
       
      
      var requestForm2 = $('#newsletter'); 
    if (requestForm2.length) {
        requestForm2.validator().on('submit', function (e) {
             var racine = "{{ url('') }}"; 
   var urlbase= racine+'formsubmit/';
          var globalurl2 = urlbase+'newsletter';
            var $this = $(this),
                $target = requestForm2.find('#success');
            if (e.isDefaultPrevented()) {
                $target.html("<div class='alert alert-success'><p>Veuillez remplir tous les champs obligatoires.</p></div>");
            } else {
  
                $.ajax({
                    url: globalurl2,
                    type: "POST",
                    data: requestForm2.serialize(),
                    beforeSend: function () {
                        $target.html("<div class='alert alert-info'><p>Chargement ...</p></div>");
                    },
                    success: function (text) {
                        if (text == "success") {
                            $('#newsletter')[0].reset();
                            $target.html("<div class='alert alert-success'><p>Votre inscription &agrave; la newsletter s'est effectu&eacute;e avec succes.</p></div>");
                        } else {
                            $('#newsletter')[0].reset();
                            $target.html("<div class='alert alert-danger'><p>" + text + "</p></div>");
                        }
                      setTimeout(function(){ $target.fadeOut('slow') }, 8000);
                    }
                });
                return false;
            }
        });
    }

    </script>
      
   
    <script type="text/javascript">
    var requestForm = $('#contactForm');

    if (requestForm.length) {
        requestForm.validator().on('submit', function (e) {
     
var racine = "{{ url('') }}";
   var urlbase= racine+'formsubmit/';
            var $this = $(this),
                $target = requestForm.find('#succes');
            if (e.isDefaultPrevented()) {
                 
                $target.html("<div class='alert alert-success'><p>Veuillez remplir tous les champs obligatoires.</p></div>");
            } else {
               
  
                $.ajax({
                    url: urlbase+'formcontact',
                    type: "POST",
                    data: requestForm.serialize(),
                    beforeSend: function () {
                        $target.html("<div class='alert alert-info'><p>Chargement ...</p></div>");
                    },
                    success: function (text) {
                        if (text == "success") {
                            $('#contactForm')[0].reset();
                            $target.html("<div class='alert alert-success'><p>Votre message a ete envoye avec succes.</p></div>");
                        } else {
                            $target.html("<div class='alert alert-success'><p>" + text + "</p></div>");
                        }
                        setTimeout(function(){ $target.fadeOut('slow') }, 5000);
                    }
                });
                return false;
            }
        });
    }
</script> 
 
    <script type="text/javascript">
        (function(){

    var popupCenter = function(url, title, width, height){
        var popupWidth = width || 640;
        var popupHeight = height || 320;
        var windowLeft = window.screenLeft || window.screenX;
        var windowTop = window.screenTop || window.screenY;
        var windowWidth = window.innerWidth || document.documentElement.clientWidth;
        var windowHeight = window.innerHeight || document.documentElement.clientHeight;
        var popupLeft = windowLeft + windowWidth / 2 - popupWidth / 2 ;
        var popupTop = windowTop + windowHeight / 2 - popupHeight / 2;
        var popup = window.open(url, title, 'scrollbars=yes, width=' + popupWidth + ', height=' + popupHeight + ', top=' + popupTop + ', left=' + popupLeft);
        popup.focus();
        return true;
    };

    document.querySelector('.share_twitter').addEventListener('click', function(e){
        e.preventDefault();
        var url = this.getAttribute('data-url');
        var shareUrl = "https://twitter.com/intent/tweet?text=" + encodeURIComponent(document.title) +
            "&via=IFIM" +
            "&url=" + encodeURIComponent(url);
        popupCenter(shareUrl, "Partager sur Twitter");
    });

    document.querySelector('.share_facebook').addEventListener('click', function(e){
        e.preventDefault();
        var url = this.getAttribute('data-url');
        var shareUrl = "https://www.facebook.com/sharer/sharer.php?u=" + encodeURIComponent(url);
        popupCenter(shareUrl, "Partager sur facebook");
    });

    document.querySelector('.share_gplus').addEventListener('click', function(e){
        e.preventDefault();
        var url = this.getAttribute('data-url');
        var shareUrl = "https://plus.google.com/share?url=" + encodeURIComponent(url);
        popupCenter(shareUrl, "Partager sur Google+");
    });

    document.querySelector('.share_linkedin').addEventListener('click', function(e){
        e.preventDefault();
        var url = this.getAttribute('data-url');
        var shareUrl = "https://www.linkedin.com/shareArticle?url=" + encodeURIComponent(url);
        popupCenter(shareUrl, "Partager sur Linkedin");
    });

})();
    </script>

</body>
</html>
