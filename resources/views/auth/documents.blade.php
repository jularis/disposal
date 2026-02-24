@extends('layouts.app')

@section('title', 'Documents à vérifier')

@section('content')
<div class="container" style="padding: 50px 0 70px;">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default" style="border-radius: 10px; overflow: hidden;">
                <div class="panel-heading" style="background: #12344d; color: #fff; border: 0;">
                    <h3 style="margin: 0; color: #fff;">
                        <a href="{{ route('account') }}" onclick="if (window.history.length > 1) { event.preventDefault(); window.history.back(); }" style="display: inline-block; color: #fff; margin-right: 10px;" aria-label="Retour" title="Retour">
                            <i class="fa fa-arrow-left" aria-hidden="true"></i>
                        </a>
                        Documents à vérifier
                    </h3>
                </div>
                <div class="panel-body">
                    <p style="color: #5f7182;">Statut de vos informations de vérification.</p>

                    @if ($missingCount > 0)
                        <div class="alert alert-warning" style="color: #fff;">
                            {{ $missingCount }} élément(s) à compléter pour finaliser votre dossier.
                        </div>
                    @else
                        <div class="alert alert-success" style="color: #fff;">
                            Votre dossier est complet. Aucun document manquant.
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Élément</th>
                                    <th>Valeur actuelle</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($documents as $doc)
                                    <tr>
                                        <td>{{ $doc['label'] }}</td>
                                        <td>{{ $doc['value'] ?: 'Non renseigné' }}</td>
                                        <td>
                                            @if ($doc['status'])
                                                <span class="label label-success">Validé</span>
                                            @else
                                                <span class="label label-warning">À compléter</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="btn btn-primary">Mettre à jour mes informations</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
