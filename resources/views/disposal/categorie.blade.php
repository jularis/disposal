<?php use App\Http\Controllers\FindsubmitController; ?>
@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
<?php use Illuminate\Support\Str; ?>
   <!-- Inner Bnner -->
   <style>

    .statusoff {
      background-color: #ff0000;
      color: white;
      padding: 4px 10px;
      border-radius: 4px;
      font-size: 12px;
      display: inline-block;
    }
    .status {
        background-color: #4CAF50;
      color: white;
      padding: 4px 10px;
      border-radius: 4px;
      font-size: 12px;
      display: inline-block;
    }
    .image-box img {
      width: 100%;
      border-radius: 5px;
    }
    .description {
      width: 100%;
      height: 100px;
    }
    .bid-section {
      background-color: #f1f9ff;
      border: 1px solid #cce4f7;
      padding: 10px;
      border-radius: 5px;
    }
    .view-button {
      background-color: #007bff;
      color: white;
      font-weight: bold;
      padding: 12px;
      border: none;
      border-radius: 5px;
      width: 100%;
    }
    .view-button:hover {
      background-color: #0069d9;
    }
    .icon {
      margin-right: 5px;
    }
    .title {
      color: #00008B;
      font-size: 24px;
      margin-top: 10px;
    }
  </style>
        <!-- Inner Bnner -->
        <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll">
        <div class="inner-banner">
            <h3>{{ $pageTitle }}</h3>
            <ul class="tm-breadcrum">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>">Accueil</a></li>
                <li><a href="<?php echo url('/disposal-categorie'); ?>">Toutes les Ventes aux Enchères</a></li>
                <li>{{$pageTitle}}</li>
            </ul>
        </div>
    </section>


    <!-- Main Content -->
    <main class="wrapper">
        <div class="theme-padding">
            <div class="container">

                <!-- Main Content Row -->
                <div class="row">
                    <div class="col-sm-12 col-xs-12 p-30 white-bg">
                        <a href="<?php echo url('/disposal-categorie'); ?>" class="btn btn-primary btn-lg active" role="button" aria-pressed="true"><i class="fa fa-angle-left" aria-hidden="true"></i> Retour aux Enchères</a>
                    </div>

                    <div class="col-sm-12 col-xs-12 p-30 white-bg">
                        <form method="GET" action="">
                            @csrf
                            <div class="d-flex flex-wrap gap-4 row">
                    <div class="flex-grow-1 col-md-2">
                                <label>N° Asset</label>
                               <input type="text" name="search" value="{{ request()->search }}" class="form-control" style="height: 35px;">
                            </div>
                            <div class="flex-grow-1 col-md-3">
                                <label>Nom de l'équipement</label>
                               <input type="text" name="nom" value="{{ request()->nom }}" class="form-control" style="height: 35px;">
                            </div>
                            <div class="flex-grow-1 col-md-2">
                                <label>Emplacement</label>
                                <select name="emplacement" class="form-control">
                                    <option value="">Tous</option>
                                    <option value="YAMOUSSOUKRO" {{ request()->emplacement == 'YAMOUSSOUKRO' ? 'selected' : '' }}>YAMOUSSOUKRO</option>

                                    <option value="MAN" {{ request()->emplacement == 'MAN' ? 'selected' : '' }}>MAN</option>
                                    <option value="ABIDJAN" {{ request()->emplacement == 'ABIDJAN' ? 'selected' : '' }}>ABIDJAN</option>
                                </select>
                            </div>
                            <div class="flex-grow-1 col-md-2">
                                <label>Condition</label>
                                <select name="condition" class="form-control">
                                    <option value="">Tous</option>
                                    <option value="Reparable" {{ request()->condition == 'Reparable' ? 'selected' : '' }}>Reparable</option>
                                    <option value="Utilisable" {{ request()->condition == 'Utilisable' ? 'selected' : '' }}>Utilisable</option>

                                </select>
                            </div>
                            <div class="flex-grow-1 col-md-2">
                                <label>Type equipement</label>
                                <select name="type_equipement" class="form-control">
                                    <option value="">Tous</option>
                                    <option value="MOTORCYCLE" {{ request()->type_equipement == 'MOTORCYCLE' ? 'selected' : '' }}>MOTORCYCLE</option>
                                    <option value="VEHICULE" {{ request()->type_equipement == 'VEHICULE' ? 'selected' : '' }}>VEHICULE</option>
                                    <option value="ROUTER" {{ request()->type_equipement == 'ROUTER' ? 'selected' : '' }}>ROUTER</option>
                                    <option value="DESKTOP" {{ request()->type_equipement == 'DESKTOP' ? 'selected' : '' }}>DESKTOP</option>
                                    <option value="LAPTOP" {{ request()->type_equipement == 'LAPTOP' ? 'selected' : '' }}>LAPTOP</option>
                                    <option value="SWITCH" {{ request()->type_equipement == 'SWITCH' ? 'selected' : '' }}>SWITCH</option>
                                    <option value="Server" {{ request()->type_equipement == 'Server' ? 'selected' : '' }}>Server</option>
                                    <option value="FIREWALL" {{ request()->type_equipement == 'FIREWALL' ? 'selected' : '' }}>FIREWALL</option>
                                    <option value="BOX INTERNET" {{ request()->type_equipement == 'BOX INTERNET' ? 'selected' : '' }}>BOX INTERNET</option>
                                    <option value="SCANNER" {{ request()->type_equipement == 'SCANNER' ? 'selected' : '' }}>SCANNER</option>
                                    <option value="IMPRIMANTE" {{ request()->type_equipement == 'IMPRIMANTE' ? 'selected' : '' }}>IMPRIMANTE</option>
                                    <option value="TABLETTE" {{ request()->type_equipement == 'TABLETTE' ? 'selected' : '' }}>TABLETTE</option>
                                    <option value="Groupe électrogène" {{ request()->type_equipement == 'Groupe électrogène' ? 'selected' : '' }}>Groupe électrogène</option>
                                    <option value="Conteneur préfabriqué" {{ request()->type_equipement == 'Conteneur préfabriqué' ? 'selected' : '' }}>Conteneur préfabriqué</option>
                                </select>
                            </div>
                            <div class="flex-grow-1 col-md-2">
                                <label>Model</label>
                                <select name="model" class="form-control">
                                    <option value="">Tous</option>
                                    <option value="250 G6" {{ request()->model == '250 G6' ? 'selected' : '' }}>250 G6</option>
                                    <option value="250G7" {{ request()->model == '250G7' ? 'selected' : '' }}>250G7</option>
                                    <option value="5 KVA" {{ request()->model == '5 KVA' ? 'selected' : '' }}>5 KVA</option>
                                    <option value="B310S-927" {{ request()->model == 'B310S-927' ? 'selected' : '' }}>B310S-927</option>
                                    <option value="B315s-22" {{ request()->model == 'B315s-22' ? 'selected' : '' }}>B315s-22</option>
                                    <option value="B612-233" {{ request()->model == 'B612-233' ? 'selected' : '' }}>B612-233</option>
                                    <option value="COMPAQ 610" {{ request()->model == 'COMPAQ 610' ? 'selected' : '' }}>COMPAQ 610</option>
                                    <option value="CR35iNG" {{ request()->model == 'CR35iNG' ? 'selected' : '' }}>CR35iNG</option>
                                    <option value="CR50iNG" {{ request()->model == 'CR50iNG' ? 'selected' : '' }}>CR50iNG</option>
                                    <option value="DUSTER" {{ request()->model == 'DUSTER' ? 'selected' : '' }}>DUSTER</option>
                                    <option value="DWR-932" {{ request()->model == 'DWR-932' ? 'selected' : '' }}>DWR-932</option>
                                    <option value="FORTUNER" {{ request()->model == 'FORTUNER' ? 'selected' : '' }}>FORTUNER</option>
                                    <option value="G2410" {{ request()->model == 'G2410' ? 'selected' : '' }}>G2410</option>
                                    <option value="GALAXY TAB A7 LITE" {{ request()->model == 'GALAXY TAB A7 LITE' ? 'selected' : '' }}>GALAXY TAB A7 LITE</option>
                                    <option value="HILUX" {{ request()->model == 'HILUX' ? 'selected' : '' }}>HILUX</option>
                                    <option value="HP 250 G6" {{ request()->model == 'HP 250 G6' ? 'selected' : '' }}>HP 250 G6</option>
                                    <option value="HP Compaq dx 7400" {{ request()->model == 'HP Compaq dx 7400' ? 'selected' : '' }}>HP Compaq dx 7400</option>
                                    <option value="IR1133" {{ request()->model == 'IR1133' ? 'selected' : '' }}>IR1133</option>
                                    <option value="L480" {{ request()->model == 'L480' ? 'selected' : '' }}>L480</option>
                                    <option value="L490" {{ request()->model == 'L490' ? 'selected' : '' }}>L490</option>
                                    <option value="LANDCRUISER" {{ request()->model == 'LANDCRUISER' ? 'selected' : '' }}>LANDCRUISER</option>
                                    <option value="LASERJET M428 DW" {{ request()->model == 'LASERJET M428 DW' ? 'selected' : '' }}>LASERJET M428 DW</option>
                                    <option value="LIVEBOX RZ2" {{ request()->model == 'LIVEBOX RZ2' ? 'selected' : '' }}>LIVEBOX RZ2</option>
                                    <option value="LODGY" {{ request()->model == 'LODGY' ? 'selected' : '' }}>LODGY</option>
                                    <option value="M125nw" {{ request()->model == 'M125nw' ? 'selected' : '' }}>M125nw</option>
                                    <option value="M428 FDW" {{ request()->model == 'M428 FDW' ? 'selected' : '' }}>M428 FDW</option>
                                    <option value="MFP M428FDW" {{ request()->model == 'MFP M428FDW' ? 'selected' : '' }}>MFP M428FDW</option>
                                    <option value="M506" {{ request()->model == 'M506' ? 'selected' : '' }}>M506</option>
                                    <option value="M720Q" {{ request()->model == 'M720Q' ? 'selected' : '' }}>M720Q</option>
                                    <option value="P15S" {{ request()->model == 'P15S' ? 'selected' : '' }}>P15S</option>
                                    <option value="P2015" {{ request()->model == 'P2015' ? 'selected' : '' }}>P2015</option>
                                    <option value="P2035n" {{ request()->model == 'P2035n' ? 'selected' : '' }}>P2035n</option>
                                    <option value="P490" {{ request()->model == 'P490' ? 'selected' : '' }}>P490</option>
                                    <option value="PRO4500fn1" {{ request()->model == 'PRO4500fn1' ? 'selected' : '' }}>PRO4500fn1</option>
                                    <option value="R320" {{ request()->model == 'R320' ? 'selected' : '' }}>R320</option>
                                    <option value="SCANJET 5590" {{ request()->model == 'SCANJET 5590' ? 'selected' : '' }}>SCANJET 5590</option>
                                    <option value="SF1008D" {{ request()->model == 'SF1008D' ? 'selected' : '' }}>SF1008D</option>
                                    <option value="SF300-24" {{ request()->model == 'SF300-24' ? 'selected' : '' }}>SF300-24</option>
                                    <option value="SG300-28" {{ request()->model == 'SG300-28' ? 'selected' : '' }}>SG300-28</option>
                                    <option value="THINK PAD X270" {{ request()->model == 'THINK PAD X270' ? 'selected' : '' }}>THINK PAD X270</option>
                                    <option value="T540P" {{ request()->model == 'T540P' ? 'selected' : '' }}>T540P</option>
                                    <option value="X270" {{ request()->model == 'X270' ? 'selected' : '' }}>X270</option>
                                    <option value="X280" {{ request()->model == 'X280' ? 'selected' : '' }}>X280</option>
                                    <option value="X390" {{ request()->model == 'X390' ? 'selected' : '' }}>X390</option>
                                    <option value="ZTE ZXHN F680" {{ request()->model == 'ZTE ZXHN F680' ? 'selected' : '' }}>ZTE ZXHN F680</option>
                                    <option value="i3" {{ request()->model == 'i3' ? 'selected' : '' }}>i3</option>
                                </select>
                            </div>
                            <div class="flex-grow-1 col-md-2">
                                <label>Marque</label>
                                <select name="marque" class="form-control">
                                    <option value="">Tous</option>
                                    <option value="CANON" {{ request()->marque == 'CANON' ? 'selected' : '' }}>CANON</option>
                                    <option value="CISCO" {{ request()->marque == 'CISCO' ? 'selected' : '' }}>CISCO</option>
                                    <option value="CYBEROAM" {{ request()->marque == 'CYBEROAM' ? 'selected' : '' }}>CYBEROAM</option>
                                    <option value="D-LINK" {{ request()->marque == 'D-LINK' ? 'selected' : '' }}>D-LINK</option>
                                    <option value="Dell" {{ request()->marque == 'Dell' ? 'selected' : '' }}>Dell</option>
                                    <option value="HP" {{ request()->marque == 'HP' ? 'selected' : '' }}>HP</option>
                                    <option value="HUAWEI" {{ request()->marque == 'HUAWEI' ? 'selected' : '' }}>HUAWEI</option>
                                    <option value="HUAWEI ORANGE" {{ request()->marque == 'HUAWEI ORANGE' ? 'selected' : '' }}>HUAWEI ORANGE</option>
                                    <option value="HONDA" {{ request()->marque == 'HONDA' ? 'selected' : '' }}>HONDA</option>
                                    <option value="Lenovo" {{ request()->marque == 'Lenovo' ? 'selected' : '' }}>Lenovo</option>
                                    <option value="LENOVO" {{ request()->marque == 'LENOVO' ? 'selected' : '' }}>LENOVO</option>
                                    <option value="RENAULT" {{ request()->marque == 'RENAULT' ? 'selected' : '' }}>RENAULT</option>
                                    <option value="SAMSUNG" {{ request()->marque == 'SAMSUNG' ? 'selected' : '' }}>SAMSUNG</option>
                                    <option value="SUZUKI" {{ request()->marque == 'SUZUKI' ? 'selected' : '' }}>SUZUKI</option>
                                    <option value="TOYOTA" {{ request()->marque == 'TOYOTA' ? 'selected' : '' }}>TOYOTA</option>
                                    <option value="TP-LINK" {{ request()->marque == 'TP-LINK' ? 'selected' : '' }}>TP-LINK</option>
                                    <option value="YAMAHA" {{ request()->marque == 'YAMAHA' ? 'selected' : '' }}>YAMAHA</option>
                                    <option value="ZONGSHEN" {{ request()->marque == 'ZONGSHEN' ? 'selected' : '' }}>ZONGSHEN</option>
                                    <option value="ZTE" {{ request()->marque == 'ZTE' ? 'selected' : '' }}>ZTE</option>
                                </select>
                            </div>
                            <div class="flex-grow-1 col-md-1">
                                <label>&nbsp;</label>
                                <button class="btn btn-info" style="height: 35px;"><i class="fa fa-filter"></i>
                                    Filtrer</button>
                            </div>
                            </div>
                        </form>
                    </div>


          <div class="col-sm-12 col-xs-12 p-30 white-bg" style="padding-top: 10px; padding-bottom: 10px;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:nowrap; overflow-x:auto;">
              <div style="color: #5f7182; white-space: nowrap;">
                Affichage de {{ $res->firstItem() ?? 0 }} à {{ $res->lastItem() ?? 0 }} sur {{ $res->total() }} article(s)
              </div>
              <div style="white-space: nowrap; margin-left: auto;">
                {{ $res->onEachSide(1)->links('vendor.pagination.disposal-visible') }}
              </div>
            </div>
          </div>
                        <!-- latest  news slider -->
                            <?php
use Carbon\Carbon;
use App\Models\Encherissement;
                if(isset($res) && count($res))
                {

                foreach($res as $data)
                {

                    $dateButoir = Carbon::parse($data->lot->date_cloture);
                    $aujourdhui = Carbon::now();
                    $joursRestants = $aujourdhui->diffInDays($dateButoir);
                    $offre_eleve = Encherissement::select('encherisseur_offre')-> where('disposal_articles_id',$data->id)->orderby('encherisseur_offre','desc')->first();
                                                            if($offre_eleve){
                                                                $montantBase = $offre_eleve->encherisseur_offre;
                                                            }else{
                                                                $montantBase = $data->prix;
                                                            }
                ?>
                            <!-- Post List -->
                                <!-- thumbnail -->
                                <div class="col-sm-12 col-xs-12 p-30">
                                    <div class="card light-shadow white-bg">

                                          <div class="row">

                                            <div class="col-md-3">
                                                <div class="row mb-3">
                                                    <div class="col-md-12 image-box">
                                                        @if($data->image)
                                                        <img src="{{ asset('storage/app/public/'.$data->image) }}" alt="" onerror="this.onerror=null;this.src='{{ asset('storage/app/public/no_image_available.jpg') }}';">
                                                        @else
                                                        <img src="{{ asset('storage/app/public/no_image_available.jpg') }}" alt="">
                                                        @endif
                                                        <a href="<?php echo url('disposal-categorie/'.$data->lot->slug.'/'.$data->slug); ?>"> <button class="view-button">VOIR CET ARTICLE</button></a>
                                                    </div>
                                                  </div>

                                            </div>
                                            <div class="col-md-9">
                                              <div class="row mb-3" style="margin-right: -5px;">
                                                <div class="col-md-10">
                                                    <a href="<?php echo url('disposal-categorie/'.$data->lot->slug.'/'.$data->slug); ?>"><div class="title">{{ $data->nom }}</div></a>
                                                  </div>
                                                  <div class="col-md-2 text-end">

                                        @if($aujourdhui > $dateButoir)
                                        <div class="statusoff">🔨 INACTIF</div>
                                        @else
                                        <div class="status">🔨 ACTIF</div>
                                        @endif
                                                  </div>
                                                   <div class="col-md-4">
                                                  <label class="form-label fw-bold">Prix initial</label>

                                                  <div class="input-group">
                                                <div class="form-control input text-center" style="padding-top: 10px;background-color: #eeeeee;">{{ number_format($data->prix,0,""," ") }}</div>
                                                <span class="input-group-addon left" style="background-color: #eeeeee;"> FCFA</span>
                                                </div>
                                                   </div>
                                                <div class="col-md-4">
                                                  <label class="form-label fw-bold">Meilleur Offre</label>

                                                  <div class="input-group">
                                                <div class="form-control input text-center" style="padding-top: 10px;">{{ number_format($montantBase,0,""," ") }}</div>
                                                <span class="input-group-addon left" style="background-color: #eeeeee;"> FCFA</span>
                                                </div>

                                                </div>
                                                <div class="col-md-4">
                                                  <label class="form-label fw-bold">État</label>
                                                  <div class="input-group">
                                                    <span class="input-group-addon left" style="background-color: #eeeeee;"> 🛠</span>
                                                <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$data->condition}}</div>
                                                </div>

                                                </div>
                                                <div class="col-md-4">
                                                  <label class="form-label fw-bold">Lot</label>
                                                  <div class="input-group">
                                                    <span class="input-group-addon left" style="background-color: #eeeeee;"> 🏷️</span>
                                                <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{ Str::before($data->lot->name,':') }}</div>
                                                </div>


                                                </div>
                                              </div>

                                              <div class="mb-3">
                                                <label class="form-label fw-bold">Description</label>
                                                <div class="input-group" style="margin: 0 5px 10px;">
                                                    <span class="input-group-addon left " style="background-color: #eeeeee;">
                                                        <i class="fa fa-info"></i>
                                                    </span>
                                                <div class="form-control textarea" id="" style="min-height: 115px;">{{$data->description}}</div>
                                            </div>
                                              </div>


                                            </div>
                                          </div>

                                      </div>
                                </div>

                              <?php
                }

        }
           ?>

        <div class="col-sm-12 col-xs-12 p-30 white-bg" style="padding-top: 10px;">
          <div class="text-center">
            {{ $res->onEachSide(1)->links('vendor.pagination.disposal-visible') }}
          </div>
        </div>
                </div>
                <!-- Main Content Row -->

            </div>
        </div>
    </main>
    <!-- main content -->
    @endsection
    @push('script')
    <script>
    $('form select').on('change', function() {
        $(this).closest('form').submit();
    });
</script>
@endpush
