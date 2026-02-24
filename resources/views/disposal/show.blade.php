@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
<?php use Illuminate\Support\Str; ?>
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
    .fw-bold{
        font-weight: bolder;
    }
    .alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 10px;
    color: #fff;
}
  </style>

        <!-- Inner Bnner -->
        <section class="banner-parallax overlay-dark" data-image-src="images/inner-banner.jpg" data-parallax="scroll">
        <div class="inner-banner">
            <h3><?php echo stripslashes($res->nom);?></h3>
            <ul class="tm-breadcrum">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>">Accueil</a></li>
                <li>Toutes les Ventes aux Enchères</li>
                <li><?php echo stripslashes($res->nom);?></li>

            </ul>
        </div>
    </section>
    <!-- Inner Bnner -->

    <!-- Main Content -->
    <main class="main-wrap" id="post-detail">
        <div class="theme-padding">
            <div class="container">
                <div class="row">

                    <div class="col-lg-12 col-md-12 col-sm-12 white-bg">
                        <div class="content">

                            <!-- blog detail -->
                            <div class="post-widget light-shadow white-bg">

                                <!-- blog artical -->
                                <article class="post">
                                    <a href="<?php echo url('/disposal-categorie/'.$res->lot->slug); ?>" class="btn btn-primary btn-lg active" role="button" aria-pressed="true"><i class="fa fa-angle-left" aria-hidden="true"></i> Retour aux Enchères</a>

                                    <!-- post detail -->
                                    <div class="">

                                        <?php
                                        use Carbon\Carbon;
                                        use App\Models\Encherissement;
                                                        if(isset($res))
                                                        {


                                                            $dateButoir = Carbon::parse($res->lot->date_cloture);
                                                            $aujourdhui = Carbon::now();
                                                            $joursRestants = $aujourdhui->diffInDays($dateButoir);
                                                            // $offre_eleve = $res->encherissements->orderby('encherisseur_offre','desc')->first();
                                                            $offre_eleve = Encherissement::select('encherisseur_offre')-> where('disposal_articles_id',$res->id)->orderby('encherisseur_offre','desc')->first();
                                                            if($offre_eleve){
                                                                $montantBase = $offre_eleve->encherisseur_offre;
                                                            }else{
                                                                $montantBase = $res->prix;
                                                            }

                                                        ?>
                                                                    <!-- Post List -->
                                                                        <!-- thumbnail -->
                                                                        <div class="col-md-12">
                                                                            @if(session('notify'))
                                                                                <div class="alert alert-{{ session('notify')[0]['type'] }}" role="alert">
                                                                                    {{ session('notify')[0]['message'] }}
                                                                                </div>
                                                                            @endif
                                                                          </div>
                                                                        <div class="col-sm-12 col-xs-12 p-30 ">
                                                                            <div class="card light-shadow white-bg">

                                                                                  <div class="row">

                                                                                    <div class="col-md-6">
                                                                                        <div class="row mb-4">
                                                                                            <div class="col-md-12 image-box"  id="lightgallery">
                                                                                                @if($res->image)
                                                                                                <span data-exthumbimage="{{ asset('storage/app/public/'.$res->image) }}" data-src="{{ asset('storage/app/public/'.$res->image) }}" class="icon-bx-xs check-km" title="<?php echo stripslashes($pageTitle);?>">
                                                                                                    <a href="javascript:void();" class=""> <img src="{{ asset('storage/app/public/'.$res->image) }}" alt="images" onerror="this.onerror=null;this.src='{{ asset('storage/app/public/no_image_available.jpg') }}';"></a>
                                                                                                  </span>
                                                                                                @else
                                                                                                <img src="{{ asset('storage/app/public/no_image_available.jpg') }}" alt="">
                                                                                                @endif
                                                                                                <?php
                                                                                                if($res->images)
                                                                                                {
                                                                                                    $i=0; $images = json_decode($res->images);
                                                                                                    foreach($images as $datas)
                                                                                                    {
                                                                                                        ?>
                                                                                                        <span data-exthumbimage="{{asset('storage/app/public/'.$datas)}}" data-src="{{asset('storage/app/public/'.$datas)}}" class="icon-bx-xs check-km" title="<?php echo stripslashes($pageTitle);?>" style="width: 20%;float:left;">
                                                                                                            <a href="javascript:void();" class=""> <img src="{{asset('storage/app/public/'.$datas)}}" alt="images" onerror="this.onerror=null;this.src='{{ asset('storage/app/public/no_image_available.jpg') }}';"></a>
                                                                                                        </span>

                                                                                                                <?php
                                                                                                        $i++;
                                                                                                        }
                                                                                                    }
                                                                                                ?>

                                                                                            </div>
                                                                                            <div class="col-md-12">
                                                                                                <div class="mb-3">
                                                                                                    <label class="form-label fw-bold">Description</label>
                                                                                                    <div class="input-group" style="margin: 0 5px 10px;">
                                                                                                        <span class="input-group-addon left " style="background-color: #eeeeee;">
                                                                                                            <i class="fa fa-info"></i>
                                                                                                        </span>
                                                                                                    <div class="form-control textarea" id="" style="min-height: 115px;">{{$res->description}}</div>
                                                                                                </div>
                                                                                                  </div>
                                                                                            </div>
                                                                                          </div>

                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                      <div class="row mb-3" style="margin-right: -5px;">
                                                                                        <div class="col-md-10">
                                                                                            <div class="title">{{ $res->nom }}</div>
                                                                                          </div>
                                                                                          <div class="col-md-2 text-end">
                                                                                            @if($aujourdhui > $dateButoir)
                                                                                    <div class="statusoff">🔨 INACTIF</div>
                                                                                    @else
                                                                                    <div class="status">🔨 ACTIF</div>
                                                                                    @endif
                                                                                          </div>

                                                                                        <div class="col-md-4">
                                                                                          <label class="form-label fw-bold">État</label>
                                                                                          <div class="input-group">
                                                                                            <span class="input-group-addon left" style="background-color: #eeeeee;"> 🛠</span>
                                                                                        <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$res->condition}}</div>
                                                                                        </div>
                                                                                        </div>



                                                                                        <div class="col-md-4">
                                                                                          <label class="form-label fw-bold">Lot</label>
                                                                                          <div class="input-group">
                                                                                            <span class="input-group-addon left" style="background-color: #eeeeee;"> 🏷️</span>
                                                                                        <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{ Str::before($res->lot->name,':') }}</div>
                                                                                        </div>
                                                                                        </div>

                                                                                        @if($res->immatriculation)
                                                                                        <div class="col-md-4">
                                                                                            <label class="form-label fw-bold">Immatriculation</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$res->immatriculation}}</div>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif

                                                                                          @if($res->marque)
                                                                                        <div class="col-md-4">
                                                                                            <label class="form-label fw-bold">Marque</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$res->marque}}</div>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif

                                                                                          @if($res->model)
                                                                                        <div class="col-md-4">
                                                                                            <label class="form-label fw-bold">Model</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$res->model}}</div>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif

                                                                                          @if($res->numero_chassis)
                                                                                        <div class="col-md-4">
                                                                                            <label class="form-label fw-bold">Numero chassis</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$res->numero_chassis}}</div>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif

                                                                                          @if($res->emplacement)
                                                                                        <div class="col-md-4">
                                                                                            <label class="form-label fw-bold">Emplacement</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$res->emplacement}}</div>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif



                                                                                          @if($res->date_acquisition)
                                                                                        <div class="col-md-4">
                                                                                            <label class="form-label fw-bold">Date acquisition</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{ Str::before($res->date_acquisition,' ') }}</div>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif

                                                                                          @if($res->numero_serie)
                                                                                        <div class="col-md-4">
                                                                                            <label class="form-label fw-bold">Numero serie</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$res->numero_serie}}</div>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif

                                                                                          @if($res->type_equipement)
                                                                                        <div class="col-md-4">
                                                                                            <label class="form-label fw-bold">Type equipement</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$res->type_equipement}}</div>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif

                                                                                          @if($res->numero_actif)
                                                                                        <div class="col-md-4">
                                                                                            <label class="form-label fw-bold">Numero Asset</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$res->numero_actif}}</div>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif

                                                                                          @if($res->ram_go)
                                                                                        <div class="col-md-4">
                                                                                            <label class="form-label fw-bold">RAM (GB)</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$res->ram_go}}</div>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif

                                                                                          @if($res->hdd_go)
                                                                                        <div class="col-md-4">
                                                                                            <label class="form-label fw-bold">HDD (GO)</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{$res->hdd_go}}</div>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif
                                                                                          @php
                                                                                            $currentUser = Auth::user();
                                                                                            $profileComplete = $currentUser
                                                                                                && !empty($currentUser->name)
                                                                                                && !empty($currentUser->prenom)
                                                                                                && !empty($currentUser->phone)
                                                                                                && !empty($currentUser->email);
                                                                                            $canSubmitOffer = ($aujourdhui < $dateButoir) && $profileComplete;
                                                                                            $lockBidFields = !$canSubmitOffer;
                                                                                            $lockedFieldStyle = $lockBidFields ? 'background-color: #f5f5f5; cursor: not-allowed;' : '';
                                                                                          @endphp
                                                                                          <form action="{{ route('encherisseur.offre') }}" method="POST">
                                                                                            @csrf
                                                                                          <div class="col-md-12">
                                                                                          <div class="bidding-information"><div style="border-bottom: 1px solid #000099; color: #000099; font-size: 1.2em; "><i class="fa fa-info-circle"></i> Information Financière</div></div>
                                                                                          </div>
                                                                                          @if($res->montant_douane)
                                                                                        <div class="col-md-6">
                                                                                            <label class="form-label fw-bold">Montant douane</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center align-items-center"  style="padding-top: 10px;">{{number_format($res->montant_douane,0,""," ") }}</div>
                                                                                          <span class="input-group-addon left" style="background-color: #eeeeee;"> FCFA</span>
                                                                                          </div>
                                                                                          </div>
                                                                                          @endif

                                                                                          <div class="col-md-6">
                                                                                            <label class="form-label fw-bold">Prix initial</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center" style="padding-top: 10px;background-color: #eeeeee;">{{ number_format($res->prix,0,""," ") }}</div>
                                                                                          <span class="input-group-addon left" style="background-color: #eeeeee;"> FCFA</span>
                                                                                          </div>
                                                                                          </div>

                                                                                          <div class="col-md-6">
                                                                                            <label class="form-label fw-bold">Meilleur Offre</label>
                                                                                            <div class="input-group">
                                                                                          <div class="form-control input text-center" style="padding-top: 10px;">{{ number_format($montantBase,0,""," ") }}</div>
                                                                                          <span class="input-group-addon left" style="background-color: #eeeeee;"> FCFA</span>
                                                                                          </div>
                                                                                          </div>
                                                                                          <div class="col-md-6">
                                                                                            <label class="form-label fw-bold">Votre offre(Quantité)<sup style="color:#ff0000">*</sup></label>
                                                                                            <div class="input-group">
                                                                                                <input type="number" class="form-control input text-center" id="encherisseur_qte" name="encherisseur_qte" value="{{ $res->quantite}}" min="1" max="{{ $res->quantite}}" required style="{{ $lockedFieldStyle }}" {{ $lockBidFields ? 'disabled' : '' }}>
                                                                                          <span class="input-group-addon left" style="background-color: #eeeeee;"></span>
                                                                                          </div>
                                                                                          </div>

                                                                                          <div class="col-md-6">
                                                                                            <input type="hidden" name="id" value="{{ $res->id }}">
                                                                                            <label class="form-label fw-bold">Votre offre(Montant)<sup style="color:#ff0000">*</sup></label>
                                                                                            <div class="input-group">
                                                                                                <input type="text" inputmode="numeric" class="form-control input text-center" id="encherisseur_offre" name="encherisseur_offre" data-min="{{ $res->prix }}" required style="{{ $lockedFieldStyle }}" {{ $lockBidFields ? 'disabled' : '' }}>
                                                                                          <span class="input-group-addon left" style="background-color: #eeeeee;"> FCFA</span>
                                                                                          </div>
                                                                                          </div>
                                                                                          <div class="col-md-12">
                                                                                            <div class="bidding-information"><div style="border-bottom: 1px solid #000099; color: #000099; font-size: 1.2em; "><i class="fa fa-info-circle"></i> Information Enchérisseur</div></div>
                                                                                            </div>
                                                                                            <div class="col-md-6">
                                                                                              <label class="form-label fw-bold">Nom<sup style="color:#ff0000">*</sup></label>
                                                                                              <div class="input-group">
                                                                                                @auth
                                                                                                  <input type="text" class="form-control input text-center" id="encherisseur_nom" name="encherisseur_nom" value="{{ old('encherisseur_nom', Auth::user()->name) }}" readonly style="{{ $lockedFieldStyle }}" {{ $lockBidFields ? 'disabled' : '' }}>
                                                                                                @else
                                                                                                  <input type="text" class="form-control input text-center" id="encherisseur_nom" name="encherisseur_nom" required style="{{ $lockedFieldStyle }}" {{ $lockBidFields ? 'disabled' : '' }}>
                                                                                                @endauth
                                                                                              <span class="input-group-addon left" style="background-color: #eeeeee;"><i class="fa fa-user"></i></span>
                                                                                              </div>
                                                                                              </div>
                                                                                              <div class="col-md-6">
                                                                                              <label class="form-label fw-bold">Prenom(s)<sup style="color:#ff0000">*</sup></label>
                                                                                              <div class="input-group">
                                                                                                @auth
                                                                                                  <input type="text" class="form-control input text-center" id="encherisseur_prenom" name="encherisseur_prenom" value="{{ old('encherisseur_prenom', Auth::user()->prenom) }}" readonly style="{{ $lockedFieldStyle }}" {{ $lockBidFields ? 'disabled' : '' }}>
                                                                                                @else
                                                                                                  <input type="text" class="form-control input text-center" id="encherisseur_prenom" name="encherisseur_prenom" required style="{{ $lockedFieldStyle }}" {{ $lockBidFields ? 'disabled' : '' }}>
                                                                                                @endauth
                                                                                              <span class="input-group-addon left" style="background-color: #eeeeee;"><i class="fa fa-user"></i></span>
                                                                                              </div>
                                                                                              </div>
                                                                                              <div class="col-md-6">
                                                                                              <label class="form-label fw-bold">Adresse Email</label>
                                                                                              <div class="input-group">
                                                                                                @auth
                                                                                                  <input type="text" class="form-control input text-center" id="encherisseur_email" name="encherisseur_email" value="{{ old('encherisseur_email', Auth::user()->email) }}" readonly style="{{ $lockedFieldStyle }}" {{ $lockBidFields ? 'disabled' : '' }}>
                                                                                                @else
                                                                                                  <input type="text" class="form-control input text-center" id="encherisseur_email" name="encherisseur_email" style="{{ $lockedFieldStyle }}" {{ $lockBidFields ? 'disabled' : '' }}>
                                                                                                @endauth
                                                                                              <span class="input-group-addon left" style="background-color: #eeeeee;"><i class="fa fa-envelope"></i></span>
                                                                                              </div>
                                                                                              </div>
                                                                                              <div class="col-md-6">
                                                                                              <label class="form-label fw-bold">Numéro de téléphone<sup style="color:#ff0000">*</sup></label>
                                                                                              <div class="input-group">
                                                                                                @auth
                                                                                                  <input type="text" class="form-control input text-center" id="encherisseur_contact" name="encherisseur_contact" value="{{ old('encherisseur_contact', Auth::user()->phone) }}" readonly style="{{ $lockedFieldStyle }}" {{ $lockBidFields ? 'disabled' : '' }}>
                                                                                                @else
                                                                                                  <input type="text" class="form-control input text-center" id="encherisseur_contact" name="encherisseur_contact" required style="{{ $lockedFieldStyle }}" {{ $lockBidFields ? 'disabled' : '' }}>
                                                                                                @endauth
                                                                                              <span class="input-group-addon left" style="background-color: #eeeeee;"><i class="fa fa-phone"></i></span>
                                                                                              </div>
                                                                                              </div>
                                                                                              @if($aujourdhui < $dateButoir)
                                                                                                @if($canSubmitOffer)
                                                                                                  <div class="col-md-12">
                                                                                                   <button type="submit" class="btn btn-primary btn-lg btn-block">SOUMETTRE</button>
                                                                                                  </div>
                                                                                                @elseif(!Auth::check())
                                                                                                  <div class="col-md-12">
                                                                                                    <a href="{{ route('login') }}" class="btn btn-warning btn-lg btn-block">SE CONNECTER</a>
                                                                                                  </div>
                                                                                                @else
                                                                                                  <div class="col-md-12">
                                                                                                    <div class="alert alert-warning">Veuillez <a href="{{ route('profile.edit') }}">compléter votre profil</a> (nom, prénom, email, téléphone) pour pouvoir soumettre une offre.</div>
                                                                                                    <a href="{{ route('profile.edit') }}" class="btn btn-warning btn-lg btn-block">COMPLÉTER MON PROFIL</a>
                                                                                                  </div>
                                                                                                @endif
                                                                                              @endif

                                                                                            </form>
                                                                                          </div>

                                                <script>
                                                  (function(){
                                                    function formatNumberString(value){
                                                      if(!value) return '';
                                                      var digits = String(value).replace(/\D/g,'');
                                                      return new Intl.NumberFormat('fr-FR').format(digits);
                                                    }

                                                    var offerInput = document.getElementById('encherisseur_offre');
                                                    if(offerInput){
                                                      // format on input
                                                      offerInput.addEventListener('input', function(e){
                                                        var caret = this.selectionStart;
                                                        var original = this.value;
                                                        var digits = original.replace(/\D/g,'');
                                                        if(digits === ''){ this.value = ''; return; }
                                                        this.value = formatNumberString(digits);
                                                        try{ this.setSelectionRange(this.value.length, this.value.length); } catch(err){}
                                                      });

                                                      // ensure numeric value before submit
                                                      var form = offerInput.closest('form');
                                                      if(form){
                                                        form.addEventListener('submit', function(e){
                                                          var v = offerInput.value.replace(/\D/g,'');
                                                          offerInput.value = v;
                                                        });
                                                      }
                                                    }
                                                  })();
                                                </script>




                                                                                    </div>
                                                                                  </div>

                                                                              </div>
                                                                        </div>

                                                                      <?php

                                                }
                                                   ?>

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

    @endsection


    @push('script')
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) alert.style.display = 'none';
        }, 3000); // 3 secondes
    </script>

    @endpush
