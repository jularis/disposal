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
            <div class="container-fluid">
                <div class="row">

                       <!-- comments area -->
                            <div class="col-md-10 col-md-offset-1 col-sm-12 mb-30">
                       
                                
                            </div>
                            <!-- comments area -->

                    <div class="col-md-12 col-sm-12">
                     
                        <div class="content">

                            <!-- blog detail -->
                            <div class="post-widget light-shadow white-bg">

                                <!-- blog artical -->
                                <article class="post"> 

                                    <!-- post detail -->
                                    <div class="post-info p-30"> 
                                        <!-- post description -->
                                        <div class="post-desc">
                                           <div id="googleMap" style="height: 600px;"></div>
                                         
                                        </div>
                                        <!-- post description --> 
                                        
                                    </div>

                                    <!-- post detail -->

                                </article>
                                <!-- blog artical -->
                               
                            </div>
                            <!-- blog detail --> 

                            <!-- comments area -->
                            <div class="col-md-10 col-md-offset-1 col-sm-12 mb-30">
                                 
                                
                            </div>
                            <!-- comments area -->
 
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
   
    <?php
if(isset($liste1) && count($liste1)){
  $liste1 = $liste1[0];
  ?>
 var lgt='<?php echo $liste1->longitude; ?>';
    var ltt='<?php echo $liste1->latitude; ?>';
    var z=12;
  <?php
}else{
  ?>
var lgt='7.4554021';
    var ltt='-5.7272106';
    var z=7;
  <?php
}
    ?>
    var locations = [
    <?php
    if(count($liste))
    {
$i=1;
foreach ($liste as  $res) {
 ?>
  ['<?php echo addslashes($res->nom); ?><?php echo addslashes($res->description); ?>', <?php echo $res->longitude; ?>, <?php echo $res->latitude; ?>, 12]<?php if(count($liste)>$i){echo ',';}?>
 <?php
 $i++;
}
}
else
{
  ?>
  ['<?php echo addslashes($liste1->nom); ?> <?php echo addslashes($liste1->description); ?>', <?php echo $liste1->longitude; ?>, <?php echo $liste1->latitude; ?>, 12] 
  <?php
} 

?>
      
    ];

    var map = new google.maps.Map(document.getElementById('googleMap'), {
      zoom: z,
      center: new google.maps.LatLng(lgt, ltt), 
      mapTypeId: google.maps.MapTypeId.ROADMAP
    });

    var infowindow = new google.maps.InfoWindow();

    var marker, i;

    for (i = 0; i < locations.length; i++) { 
      marker = new google.maps.Marker({
        position: new google.maps.LatLng(locations[i][1], locations[i][2]),
        map: map,
       // animation: google.maps.Animation.BOUNCE,
        icon: new google.maps.MarkerImage("<?php echo asset('storage/app/public/markup-icon.png'); ?>")
      });

      google.maps.event.addListener(marker, 'click', (function(marker, i) {
        return function() {
          infowindow.setContent(locations[i][0]);
          infowindow.open(map, marker);
        }
      })(marker, i));
    }
  </script>
    <?php } ?>
                
 @endsection