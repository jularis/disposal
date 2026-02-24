@extends('layouts.app')

@section('title', 'Modifier mon profil')

@section('content')
<div class="container" style="padding: 60px 0;">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 style="margin: 0;">
                        <a href="{{ route('account') }}" onclick="if (window.history.length > 1) { event.preventDefault(); window.history.back(); }" style="display: inline-block; color: #12344d; margin-right: 10px;" aria-label="Retour" title="Retour">
                            <i class="fa fa-arrow-left" aria-hidden="true"></i>
                        </a>
                        Modifier mon profil
                    </h3>
                </div>

                <div class="panel-body">
                    @if (session('status'))
                        <div class="alert alert-success" style="color: #fff;">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" style="color: #fff;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label for="name">Nom</label>
                                    <input id="name" type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" required autofocus>
                                </div>

                                <div class="form-group">
                                    <label for="prenom">Prénom</label>
                                    <input id="prenom" type="text" class="form-control" name="prenom" value="{{ old('prenom', $user->prenom) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="phone">Numéro de téléphone</label>
                                    <input id="phone" type="text" class="form-control" name="phone" value="{{ old('phone', $user->phone) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="cni_number">Numéro CNI</label>
                                    <input id="cni_number" type="text" class="form-control" name="cni_number" value="{{ old('cni_number', $user->cni_number) }}">
                                </div>

                                {{-- profile photo removed --}}

                                <div class="form-group">
                                    <label for="email">Adresse e-mail</label>
                                    <input id="email" type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        Enregistrer les modifications
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="col-md-4">
                            @if(session('status_password'))
                                <div class="alert alert-success" style="color: #fff;">
                                    {{ session('status_password') }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('profile.password') }}">
                                @csrf
                                <h4>Modifier le mot de passe</h4>

                                <div class="form-group">
                                    <label for="current_password">Mot de passe actuel</label>
                                    <input id="current_password" type="password" class="form-control" name="current_password" required>
                                </div>

                                <div class="form-group">
                                    <label for="password">Nouveau mot de passe</label>
                                    <input id="password" type="password" class="form-control" name="password" required>
                                </div>

                                <div class="form-group">
                                    <label for="password-confirm">Confirmer le nouveau mot de passe</label>
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-warning">
                                        Changer le mot de passe
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
