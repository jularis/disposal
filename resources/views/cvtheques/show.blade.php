<?php use App\Http\Controllers\FindsubmitController; ?>
@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
<?php use Illuminate\Support\Str; ?>
<style type="text/css">
    .post-thumb .post-badge::before{
        display:none !important;
    }
    </style>
   <!-- Inner Bnner -->

        <!-- Inner Bnner -->
        <section class="banner-parallax overlay-dark" data-image-src="" data-parallax="scroll"> 
        <div class="inner-banner">
        <h1 style="font-size: 58px;color: #FFFFFF;"><?php echo stripslashes($pageTitle); ?></h1> 
        </div>
    </section>


    <!-- Main Content -->
    <main class="wrapper"> 
        <div class="theme-padding">
            <div class="container">

                <!-- Main Content Row -->
                <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12">
                    
                    <div class="pull-right"> 
                        <a href="<?php echo route('cvtheques.index'); ?>"><button class="btn btn-warning"><i class="fa fa-reply fa-3x"></i> RETOUR AUX CVTHEQUES</button></a>
                    </div>
                    <div class="pull-right">
                    <a href="<?php echo route('cvtheques.show', $res->slug); ?>?download=pdf"><button class="btn btn-success"><i class="fa fa-download fa-3x"></i> TELECHARGER EN PDF</button></a>
                    </div>
                </div>

                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <!-- latest  news slider -->
                        
                        <!-- Slider Widget -->

                        <!-- latest list posts -->
                        <div class="post-widget m-0">

                            <!-- Post List -->
                            
                            <!-- Post List -->
                             <div class="p-30 list-posts" id="catPage_listing"> 
                                  
                                        <div class="row">
                                        

                                        <!-- post detail -->
                                        <div class="col-sm-12 col-xs-12 col-md-12">

                                            <div class="post-content">  
                                            <?php
$file = json_decode($res->cv);
$file = $file[0];
$file_path =  asset('storage/app/public/'.$file->download_link); 
    ?>
    <embed src="<?php echo $file_path; ?>" width="100%" height="800" type="application/pdf" />
                                                <!-- <a href="" id="viewer" style="width: 100%; height: 100vh;">Download file</a> -->
                                            </div>

                                        </div>
                                        <!-- post detail -->
                                        </div> 
                            </div>
                           
                            <!-- Post List -->
                            <!-- Post List -->
 

                        </div>
                        <!-- latest list posts -->

                    </div>
 
                </div>   
                <!-- Main Content Row -->

            </div>
        </div>  
    </main>
    <!-- main content -->
  
<script>
$('#viewer').gdocsViewer();
</script>

    @endsection