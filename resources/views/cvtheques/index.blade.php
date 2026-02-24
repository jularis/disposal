<?php use App\Http\Controllers\FindsubmitController; ?>
@extends('layouts.app')
@section('title', $pageTitle)
@section('content')
<?php use Illuminate\Support\Str; ?>
<!-- Styles -->
<link href="{{ asset('public/cv/css/app.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/cv/css/custom.css') }}" rel="stylesheet">
    <!-- Page header -->
    <header class="page-header bg-img size-lg" style="background-image: url(https://www.jobstreet.com.ph/career-resources/wp-content/uploads/sites/3/2020/12/Where-to-Find-Job-Opportunities-for-Students.jpg)">
      <div class="container page-name">
        <h1 class="text-center">CVTHEQUE DE BENEFICIAIRES EN ENERGIE</h1>
        <p class="lead text-center bg-green">Utilisez le champ de recherche suivant pour trouver les meilleurs candidats pour votre poste.</p>
      </div>

      <div class="container"> 
      @if($message = Session::get('success'))
          <div class="alert alert-success">
              <p>{{ $message }}</p>
          </div>
      @endif 
        <hr>

        <h5>Recherche</h5>
        <form action="{{ route('cvtheques.index',['search'=>'cv'])}}"> 
         @csrf
          <div class="row">
            <div class="form-group col-xs-12 col-sm-4">
              <input type="text" class="form-control" name="searchText" value="{{ request()->searchText }}" placeholder="Mot(s) clé(s)">
            </div>
            <div class="form-group col-xs-12 col-sm-4">
              <select class="form-control" name="genre">

                <option value="" selected>Genre</option>
                 
                <option value="Femme" @if(request()->genre=='Femme') selected @endif>Femme</option>
                <option value="Homme" @if(request()->genre=='Homme') selected @endif>Homme</option>
              </select>
            </div> 
            <div class="form-group col-xs-12 col-sm-4">
              <select class="form-control" name="residence" >

                <option value="" selected>Ville de résidence</option>
                @foreach($villes as $data)
                <option value="{{ $data->villes_nom }}" @if(request()->residence==$data->villes_nom) selected @endif>{{ $data->villes_nom }}</option>
                @endforeach 
              </select>
            </div> 

          </div>

          <div class="button-group">
            <div class="action-buttons"> 
            <button class="btn btn-primary" type="submit" name="search" value="cv">Appliquer le filtre</button>
           <button class="btn btn-success"><a href="{{ route('cvtheques.index') }}" style="color:#FFF;"> Réinitialiser la recherche</a></button>
              
            </div>
          </div>

        </form>
      </div>
    </header>
    <!-- END Page header -->


    <!-- Main container -->
    <main>
      <section class="no-padding-top bg-alt">
        <div class="container">
          <div class="row">
          <?php
                 
                 if(isset($liste) && count($liste))
                 {  
                    foreach($liste as $data)
                    {
                     
                                $libelle=Str::limit(strip_tags($data->description),200); 
                                
                                if($data->photo){
                                    $image = asset('storage/app/public/'.$data->photo);
                                }else{
                                    $image = "https://www.projeunes.org/public/imgs/default-image.jpg";
                                }
                                $file = json_decode($data->cv);
                                $file = $file[0];
                       
                    ?>

            <!-- Candidate item -->
            <div class="col-xs-12">
              <div class="item-block">
                <header>
                  <a href="{{ route('cvtheques.show', $data->slug)}}"><img class="resume-avatar img-circle" src="{{ $image }}" alt=""></a>
                  <div class="hgroup">
                    <h4>
                      <a href="{{ route('cvtheques.show', $data->slug)}}"><?php echo stripslashes($data->nom); ?></a> 
                    </h4>
                    <h5><?php echo stripslashes($data->poste); ?></h5>
                    
                  </div>
                  <div class="header-meta">
                    <span class="location"><?php echo stripslashes($data->residence); ?></span>
                    
                  </div>
                </header>
                <p style="padding: 20px;"><?php echo stripslashes($data->description); ?></p>
                <footer> 
                  <div class="status"><strong>Années d'expérience:</strong> <?php echo stripslashes($data->experience); ?> &nbsp;&nbsp; <strong><i class="fa fa-download"></i></strong> <?php echo stripslashes($data->visites); ?></div>

                  <div class="action-btn">
                    <a class="btn btn-xs btn-success" href="{{ route('cvtheques.show', $data->slug)}}">Télécharger CV</a>
                    <a class="btn btn-xs btn-danger" href="mailto:<?php echo stripslashes($data->email); ?>">Contact</a>
                   
                  </div>
                </footer>
              </div>
            </div>
            <!-- END Candidate item -->


            <?php
                    }
    } 
       ?>
 
 {{ $liste->links() }}

          </div>
        </div>
      </section>
    </main>
    <!-- END Main container -->
    <script src="{{ asset('public/cv/js/app.min.js') }}"></script>
    <script src="{{ asset('public/cv/js/custom.js') }}"></script>
    @endsection