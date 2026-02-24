@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
<?php use Illuminate\Support\Str; ?>  
   <!-- Inner Bnner -->
    <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll"> 
        <div class="inner-banner">
            <h3><?php echo stripslashes($pageTitle);?></h3>
            <ul class="tm-breadcrum">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>">Accueil</a></li>
               <li><?php echo stripslashes($pageTitle);?></li>
            </ul>
        </div>
    </section>
    <!-- Inner Bnner -->
    <!-- Main Content -->
    <main class="main-wrap" id="post-detail"> 
        <div class="theme-padding">
            <div class="container">
                <div class="row">

                     

                    <div class="col-md-12 col-sm-12">
                        <div class="content">
                      
                            <!-- blog detail -->
                            <div class="post-widget light-shadow white-bg">
                                           <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-6 m-b30">
                        <div class="icon-bx-wraper bx-style-1 p-a30 center">
                            <div class="icon-xl text-primary m-b20"> <a href="contact-4.html#" class="icon-cell"><i class="fa fa-map-marker"></i></a> </div>
                            <div class="icon-content">
                                <h5 class="dez-tilte text-uppercase">Adresse</h5>
                                <p>{{ setting('site.ContactAddr') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 m-b30">
                        <div class="icon-bx-wraper bx-style-1 p-a30 center">
                            <div class="icon-xl text-primary m-b20"> <a href="contact-4.html#" class="icon-cell"><i class="fa fa-envelope"></i></a> </div>
                            <div class="icon-content">
                                <h5 class="dez-tilte text-uppercase">Email</h5>
                                <p>{{ setting('site.ContactEmail') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 m-b30">
                        <div class="icon-bx-wraper bx-style-1 p-a30 center">
                            <div class="icon-xl text-primary m-b20"> <a href="contact-4.html#" class="icon-cell"><i class="fa fa-phone"></i></a> </div>
                            <div class="icon-content">
                                <h5 class="dez-tilte text-uppercase">Telephone</h5>
                                <p>{{ setting('site.ContactPhone') }}<br>{{ setting('site.ContactFix') }}</p>
                            </div>
                        </div>
                    </div>
                    
                </div>
                                <!-- blog artical -->
                                <article class="post"> 

                                    <!-- post detail -->
                                    <div class="post-info p-30"> 
                                        <!-- post description -->
                                        <div class="post-desc">
                                          <div id="kp-map" style="border:0; width:100%; min-height:350px; height: 100%;" ></div>
                                         
                                        </div>
                                        <!-- post description --> 
                                        
                                    </div>

                                    <!-- post detail -->

                                </article>
                                <!-- blog artical -->
                               
                            </div>
                            <!-- blog detail --> 

                             
                        </div>



                    </div>
 

                </div>
            </div>
            <!-- Content -->
        </div>       
    </main>
    <!-- main content -->
 
 
    

 
<!--End location map area--> 
<?php if(trim(setting('site.googleMaps')) != null && trim(setting('site.googleApi')) != null) { ?>
<script type='text/javascript' src="https://maps.googleapis.com/maps/api/js?key=<?php echo setting('site.googleApi'); ?>"></script>   
 <?php $coordinates = explode(',',setting('site.googleMaps')); ?>
<script type="text/javascript">
    var lgt='<?php echo $coordinates[0]; ?>';
    var ltt='<?php echo $coordinates[1]; ?>';
    var myCenter = new google.maps.LatLng(lgt, ltt);
  function initialize() {
            var mapProp = {
                center: myCenter,
                scrollwheel: false,
                zoom: 19,
                zoomControl: true,
                mapTypeControl: false,
                streetViewControl: false,
                mapTypeId: google.maps.MapTypeId.ROADMAP,
                styles: []
            };

            var map = new google.maps.Map(document.getElementById("kp-map"), mapProp);

            var marker = new google.maps.Marker({
                position: myCenter,
                animation: google.maps.Animation.BOUNCE,
            });
            marker.setMap(map);
        }

        google.maps.event.addDomListener(window, 'load', initialize);
</script>
    <?php } ?>
                
<script type="text/javascript">
    var requestForm = $('#contactForm');
     
var racine = '<?php echo url(''); ?>'; 
   var urlbase= racine+'formsubmit/';

    if (requestForm.length) {
        requestForm.validator().on('submit', function (e) {
            var $this = $(this),
                $target = requestForm.find('#success');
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
@endsection