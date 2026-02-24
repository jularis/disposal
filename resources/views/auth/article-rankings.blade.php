@extends('layouts.app')

@section('title', 'Classement des enchérisseurs par article')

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
                        Classement des enchérisseurs par article (Top 3)
                    </h3>
                </div>

                <div class="panel-body">
                    <p style="color: #5f7182; margin-bottom: 20px;">Vue réservée à votre compte. Chaque article affiche uniquement les 3 meilleures offres.</p>

                    <div style="margin-bottom: 16px;">
                        <a href="{{ route('account.article-rankings.download') }}" class="btn btn-success">
                            <i class="fa fa-download" aria-hidden="true"></i> Télécharger tout
                        </a>
                        <a href="{{ route('account.article-rankings.download-pdf') }}" class="btn btn-danger" style="margin-left: 8px;">
                            <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Télécharger PDF
                        </a>
                    </div>

                    @if ($classements->count())
                        @foreach ($classements as $item)
                            @php
                                $article = $item['article'];
                                $top = $item['top_encherisseurs'];
                            @endphp

                            <div class="panel panel-default" style="margin-bottom: 18px; border-radius: 8px;">
                                <div class="panel-heading" style="background: #f7f9fc;">
                                    <strong>{{ $article->nom }}</strong>
                                    @if ($article->lot)
                                        <span style="color: #6d7f90;"> · Lot: {{ $article->lot->name }}</span>
                                    @endif
                                    @if ($article->lot)
                                        <a href="{{ url('disposal-categorie/' . $article->lot->slug . '/' . $article->slug) }}" class="btn btn-xs btn-primary pull-right">
                                            Voir l'article
                                        </a>
                                    @endif
                                </div>
                                <div class="panel-body" style="padding-top: 12px;">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped" style="margin-bottom: 0;">
                                            <thead>
                                                <tr>
                                                    <th style="width: 90px;">Rang</th>
                                                    <th>Enchérisseur</th>
                                                    <th style="width: 180px;">Téléphone</th>
                                                    <th style="width: 180px;">Offre (FCFA)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($top as $index => $enchere)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ trim($enchere->encherisseur_nom . ' ' . $enchere->encherisseur_prenom) }}</td>
                                                        <td>{{ $enchere->encherisseur_contact ?: '-' }}</td>
                                                        <td>{{ number_format((float) $enchere->encherisseur_offre, 0, ',', ' ') }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="alert alert-info" style="margin-bottom: 0;">
                            Aucune enchère trouvée pour le moment.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
