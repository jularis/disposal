@extends('layouts.app')

@section('title', 'Mes offres de Disposal')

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
                        Mes offres de Disposal
                    </h3>
                </div>

                <div class="panel-body">
                    <p style="color: #5f7182; margin-bottom: 20px;">Retrouvez ici la liste de vos enchérissements enregistrés sur les articles Disposal.</p>

                    @if ($offers->count())
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" style="margin-bottom: 10px;">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Article</th>
                                        <th>Quantité</th>
                                        <th>Montant de l'offre</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($offers as $offer)
                                        <tr>
                                            <td>{{ optional($offer->created_at)->format('d/m/Y H:i') ?: '-' }}</td>
                                            <td>{{ optional($offer->article)->nom ?: 'Article supprimé ou indisponible' }}</td>
                                            <td>{{ $offer->encherisseur_qte }}</td>
                                            <td>{{ number_format((float) $offer->encherisseur_offre, 0, ',', ' ') }} FCFA</td>
                                            <td>
                                                @if ($offer->article)
                                                    <a class="btn btn-xs btn-primary" href="{{ url('disposal-categorie/' . $offer->disposal_articles_id . '/' . $offer->article->slug) }}">
                                                        Voir l'article
                                                    </a>
                                                @else
                                                    <span class="label label-default">N/A</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div>
                            {{ $offers->links() }}
                        </div>
                    @else
                        <div class="alert alert-info" style="margin-bottom: 0;">
                            Vous n'avez encore soumis aucune offre sur Disposal.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
