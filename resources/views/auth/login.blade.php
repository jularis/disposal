@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="container" style="padding: 60px 0; min-height: 70vh; display: flex; align-items: center; justify-content: center;">
    <div class="row" style="width: 100%; display: flex; justify-content: center;">
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading"><h3>Connexion</h3></div>

                <div class="panel-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group">
                            <label for="email">Adresse e-mail</label>
                            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="form-group">
                            <label for="password">Mot de passe</label>
                            <input id="password" type="password" class="form-control" name="password" required>
                        </div>

                        <div class="form-group">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="remember"> Se souvenir de moi
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                Se connecter
                            </button>
                        </div>
                        <div class="form-group">
                            <p>Pas de compte ?
                                <a class="btn btn-sm btn-success" href="{{ route('register') }}" style="font-weight:600;">
                                    Créer un compte
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
