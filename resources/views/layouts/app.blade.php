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
    <meta property="og:title" content="<?php echo $fbTitre ?? 'Bienvenue sur le site web officiel de PRO-Jeunes'; ?>" />
<meta property="og:type" content="article" />
<meta property="og:url" content="<?php echo $fbUrl ?? 'http://www.projeunes.org/'; ?>" />
<meta property="og:image" content="<?php echo $fbImage ?? 'http://www.projeunes.org/storage/app/public/settings/September2021/WNZJeYWrOOH7Ws8uiCP6.png'; ?>" />
<meta property="og:site_name" content="PRO-Jeunes" />
<meta property="fb:app_id" content="{{setting('site.FacebookAppID')}}" />
<meta property="og:description" content="<?php echo $fbDescription ?? 'IRC met en oeuvre le Projet de Renforcement des Opportunités pour les Jeunes avec le partenariat de la «Mastercard Foundation», afin de répondre aux besoins de 10 000 jeunes ivoiriens de 15 à 30 ans défavorisés sur le plan économique sur une période de 5 ans.'; ?>"/>
<title>@yield('title')</title>
    <link rel="shortcut icon" href="{{ asset('storage/app/public/'.setting('site.favicon')) }}" type="image/png">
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
<link rel="stylesheet" href="{{ asset('public/assets/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('public/cssnew/font-awesome.min.css') }}">
<link rel="stylesheet" id="skins" href="{{ asset('public/cssnew/color-1.css') }}" type="text/css" media="all">
<link type="text/css" rel="stylesheet" href="{{ asset('public/plugins/lightgallery/css/lightgallery.min.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('public/css/pli.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/scroller/2.0.5/css/scroller.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/cssnew/photobox.css') }}">

    <script js="{{ asset('public/jsnew/modernizr.js') }}"></script>
    <script src="{{ asset('public/jsnew/vendor/jquery.js') }}"></script>
<script src="{{ asset('public/jsnew/vendor/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/jsnew/validator.min.js') }}"></script>
    <script type="text/javascript" src="<?php echo asset('public/assets/js/select2.min.js'); ?>"></script>
  <script type="text/javascript" src="<?php echo asset('public/assets/js/jquery.dataTables.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo asset('public/assets/js/dataTables.bootstrap.min.js'); ?>"></script>
<script type="text/javascript" src="https://cdn.datatables.net/scroller/2.0.5/js/dataTables.scroller.min.js"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('public/lecteur/audioplayerengine/initaudioplayer-1.css') }}">
 <script src="{{ asset('public/lecteur/audioplayerengine/amazingaudioplayer.js') }}"></script>
    <script src="{{ asset('public/lecteur/audioplayerengine/initaudioplayer-1.js') }}"></script>
    <script type="text/javascript" src="{{ asset('public/js/jquery.gdocsviewer.min.js') }}"></script>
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
  #header-navigation ul li .dropnav-container ul li a:hover {
    background: #0c0b0b;
    color: #FFF;
}
.top-left li, .top-right li a {
    color: #fff;
    position: relative;
    font-size: 12px;
}
.top-left li a {
    color: #fff;
}

.footer .theme-padding {
    padding-top: 20px !important;
    padding-bottom: 20px !important;
}

.footer .footer-widget {
    margin-bottom: 10px;
}

.footer .footer-columns {
    padding-top: 0;
    padding-bottom: 0;
}

.footer .sub-footer {
    padding-top: 8px;
    padding-bottom: 8px;
}

.footer .copyright-bar p {
    margin-bottom: 0;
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
                        @guest
                            <li><a href="{{ route('login') }}">Connexion/Créer un compte</a></li>
                        @else
                            <li><a href="{{ route('account') }}">Mon espace</a></li>
                            <li><a href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Déconnexion
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        @endguest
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
                        <div class="col-sm-1 col-md-1">
                            <!-- start:logo -->
                            <h1><a href="{{ url('') }}"><img src="{{ asset('storage/app/public/'.setting('site.logo')) }}" alt="" style="height: 90px;" /></a></h1>
                            <!-- end:logo -->
                        </div>
                        <!-- end:col -->

                        <!-- start:col -->
                        <div class="col-sm-11 col-md-11">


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
              <div class="col-lg-4 col-sm-4 col-xs-12 r-full-width bail-padding">
                <div class="footer-widget">
                <div class="row">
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
            <div class="col-lg-8 col-sm-8 col-xs-12 r-full-width bail-padding">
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
                    {{-- <h3>LES LIENS UTILES</h3> --}}
                    <div class="quick-links">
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
<script type="text/javascript">
  $('select').select2({
    search:true,
    width: '100%'
  });

</script>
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
<script type="text/javascript">

    $('.dataTable').DataTable({
 //   scrollY: 350,
    //   deferRender: true,
    // scroller: true,
    // scrollX: "100%",
    //   "searching": true,
    paging: true,
      pageLength : 20,
      "ordering": false,
      "searching": true,

      "oLanguage": {
   "sSearch": "Recherche rapide ",
   "sZeroRecords": "Aucun élément correspondant trouvé",
   "sEmptyTable": "Aucune donnée disponible dans le tableau",
    "sLengthMenu": "Afficher _MENU_",
    "sLoadingRecords": "Chargement...",
    "sProcessing": "Traitement...",
    "sZeroRecords": "Aucun élément correspondant trouvé",
    "sInfo": "Affichage de _START_ à _END_ sur _TOTAL_ éléments",
    "sInfoEmpty": "Affichage de 0 à 0 sur 0 éléments",
    "sInfoFiltered": "(filtrés depuis un total de _MAX_ éléments)",
    "sPaginate": {
        "sFirst": "Premier",
        "sLast": "Dernier",
        "sPrevious": "Précédent",
        "sNext": "Suiv"
    },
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



</body>
</html>
