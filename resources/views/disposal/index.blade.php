<?php use App\Http\Controllers\FindsubmitController; ?>
@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
<?php use Illuminate\Support\Str; ?>
   <!-- Inner Bnner -->
   <style>
    body {
      font-family: Arial, sans-serif;
    }
    .card {
      border: 1px solid #ddd;
      border-radius: 8px;
      min-height: 295px;
      padding: 16px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .status {
      background-color: #4CAF50;
      color: white;
      padding: 4px 10px;
      border-radius: 4px;
      font-size: 12px;
      display: inline-block;
    }
    .statusoff {
      background-color: #ff0000;
      color: white;
      padding: 4px 10px;
      border-radius: 4px;
      font-size: 12px;
      display: inline-block;
    }
    .title {
      color: #00008B;
      font-size: 24px;
      margin-top: 10px;
    }
    .info {
      margin-top: 10px;
      color: #333;
    }
    .info small {
      display: block;
      color: green;
    }
    .bottom-section {
      display: flex;
      margin-top: 20px;
      border-top: 1px solid #ddd;
      padding-top: 10px;
    }
    .bottom-section div {
      flex: 1;
      text-align: center;
    }
    .bottom-section div:not(:last-child) {
      border-right: 1px solid #ddd;
    }
    .icon-text {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 5px;
      font-size: 14px;
    }
    .count {
      font-size: 28px;
      margin-bottom: 4px;
    }
    .image-box img {
      width: 100%;
      border-radius: 5px;
    }
    .puce {
    margin-left: 40px;
    padding: 0;
    list-style:square;
}
  </style>
        <!-- Inner Bnner -->
        <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll">
        <div class="inner-banner">
            <h3>{{ $pageTitle }}</h3>
            <ul class="tm-breadcrum">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>">Accueil</a></li>
                <li>Toutes les Ventes aux Enchères</li>
            </ul>
        </div>
    </section>


    <!-- Main Content -->
    <main class="wrapper">
        <div class="theme-padding">
            <div class="container">

                <!-- Main Content Row -->
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-30">
                <div class="alert alert-light" role="alert" style="background: #FFFFFF;">
  <?php echo setting('site.desc_disposal'); ?>
</div>
                  </div>

                        <!-- latest  news slider -->
                            <?php
use Carbon\Carbon;
                if(isset($res) && count($res))
                {

                foreach($res as $data)
                {

                    $dateButoir = Carbon::parse($data->date_cloture);
                    $aujourdhui = Carbon::now();
                    $joursRestants = $aujourdhui->diffInDays($dateButoir);
                    $lotActif = strtoupper((string) $data->statut) === 'ACTIVE';
                ?>
                            <!-- Post List -->
                                <!-- thumbnail -->
                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 p-30">
                                    <div class="card light-shadow white-bg row">
                                        <div class="col-md-12 col-lg-12">
                                            @if(!$lotActif)
                                        <div class="statusoff">🔨 INACTIF</div>
                                        @else
                                        <div class="status">🔨 ACTIF</div>
                                        @endif
                                        </div>
                                        <div class="col-md-4 col-lg-4 image-box">
                                            @if($data->image)
                                                        <img src="{{ asset('storage/app/public/'.$data->image) }}" alt="" onerror="this.onerror=null;this.src='{{ asset('storage/app/public/no_image_available.jpg') }}';">
                                                        @else
                                                        <img src="{{ asset('storage/app/public/no_image_available.jpg') }}" alt="">
                                                        @endif
                                        </div>
                                        <div class="col-md-8 col-lg-8">
                                             @if(!$lotActif)
                                        <div class="title">{{ $data->name }}</div>
                                        @else
                                        <a href="<?php echo url('disposal-categorie/'.$data->slug); ?>"><div class="title">{{ $data->name }}</div></a>
                                        @endif

                                        <div class="info">
                                          <strong>DATE DE CLÔTURE:</strong> <?php echo date('d/m/Y', strtotime($data->date_cloture));?> <?php echo Carbon::parse($data->date_cloture)->format('H:i:s');?><br>
                                          <small>GMT+0000 (GREENWICH TIME)</small>
                                        </div>
                                        </div>

                                        <div class="bottom-section col-md-12 col-lg-12">
                                          <div>
                                            <div class="count">{{ $data->article->where('etat',1)->count()}}</div>
                                            <div class="icon-text">📃
                                                @if ($data->article->count()>1)
                                                Articles
                                                @else
                                                Article
                                            @endif en vente aux enchères</div>
                                          </div>
                                          <div>
                                            <div class="count">{{ $joursRestants }}</div>
                                            <div class="icon-text">📅 Jours avant la clôture</div>
                                          </div>
                                        </div>
                                      </div>
                                </div>

                              <?php
                }

        }
           ?>


                </div>
                <!-- Main Content Row -->

            </div>
        </div>
    </main>
    <!-- main content -->
    @endsection
