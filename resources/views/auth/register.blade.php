@extends('layouts.app')

@section('title', 'Créer un compte')

@section('content')
<style>
    .password-toggle-group .form-control {
        border-right: 0;
    }

    .password-toggle {
        cursor: pointer;
        background: #fff;
        color: #555;
    }

    .password-toggle:hover,
    .password-toggle:focus {
        color: #000;
    }
</style>
<div class="container" style="padding: 60px 0;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading"><h3>Créer un compte</h3></div>

                <div class="panel-body">
                    @if ($errors->any())
                        <div class="alert alert-danger" style="color: #fff;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-group">
                            <label for="name">Nom</label>
                            <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus>
                        </div>

                        <div class="form-group">
                            <label for="prenom">Prénom</label>
                            <input id="prenom" type="text" class="form-control" name="prenom" value="{{ old('prenom') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Adresse e-mail</label>
                            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Mot de passe</label>
                            <div class="input-group password-toggle-group">
                                <input id="password" type="password" class="form-control" name="password" required>
                                <span class="input-group-addon password-toggle" role="button" tabindex="0" data-toggle-password="password" aria-label="Afficher le mot de passe" title="Afficher le mot de passe">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password-confirm">Confirmez le mot de passe</label>
                            <div class="input-group password-toggle-group">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                                <span class="input-group-addon password-toggle" role="button" tabindex="0" data-toggle-password="password-confirm" aria-label="Afficher le mot de passe" title="Afficher le mot de passe">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                S'inscrire
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    (function () {
        function togglePassword(button) {
            var input = document.getElementById(button.getAttribute('data-toggle-password'));
            var icon = button.querySelector('i');

            if (!input || !icon) {
                return;
            }

            var showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            icon.className = showPassword ? 'fa fa-eye-slash' : 'fa fa-eye';
            button.setAttribute('aria-label', showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            button.setAttribute('title', showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
        }

        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            button.addEventListener('click', function () {
                togglePassword(button);
            });

            button.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    togglePassword(button);
                }
            });
        });
    })();
</script>
@endsection
