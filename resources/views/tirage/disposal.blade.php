@extends('layouts.app')

@section('title')
    {{ $pageTitle }}
@endsection

@section('content')
    <section class="theme-padding" style="background:#f5f7fa; min-height: 620px;">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div style="background:#ffffff; border:1px solid #dde5ec; border-radius:6px; padding:24px; margin-bottom:18px;">
                        <div class="row">
                            <div class="col-md-7">
                                <h2 style="margin-top:0; font-size:28px; color:#18324a;">Tirage au sort des articles Disposal</h2>
                                <p style="color:#607080; margin-bottom:0;">
                                    Articles concernes : lots 3, 4, 5 et 6. Chaque article est attribue a un staff distinct.
                                </p>
                            </div>
                            <div class="col-md-5 text-right">
                                <form method="POST" action="{{ route('tirage-disposal.draw') }}" class="tirage-draw-form">
                                    @csrf
                                    <div class="tirage-order-field">
                                        <label for="ordre_tri">Ordre tri</label>
                                        <input
                                            id="ordre_tri"
                                            type="number"
                                            min="0"
                                            step="1"
                                            name="ordre_tri"
                                            class="form-control"
                                            value="{{ old('ordre_tri', $ordreTri) }}"
                                            placeholder="Tous"
                                        >
                                    </div>
                                    <button type="submit" class="btn btn-success btn-lg" {{ $remainingArticles === 0 ? 'disabled' : '' }}>
                                        <i class="fa fa-random"></i> Lancer le tirage
                                    </button>
                                </form>

                                @if($results->count() > 0)
                                    <a href="{{ route('tirage-disposal.download') }}" class="btn btn-primary btn-lg" style="display:inline-block; margin-left:6px; margin-bottom:8px;">
                                        <i class="fa fa-download"></i> Telecharger la liste
                                    </a>

                                    <a href="{{ route('tirage-disposal.download-pdf') }}" class="btn btn-danger btn-lg" style="display:inline-block; margin-left:6px; margin-bottom:8px;">
                                        <i class="fa fa-file-pdf-o"></i> Telecharger PDF
                                    </a>

                                    <form method="POST" action="{{ route('tirage-disposal.reset') }}" style="display:inline-block; margin-left:6px; margin-bottom:8px;" onsubmit="return confirm('Reinitialiser tout le tirage ?');">
                                        @csrf
                                        <button type="submit" class="btn btn-default btn-lg">
                                            <i class="fa fa-refresh"></i> Reinitialiser
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if(session('status'))
                        <div class="alert alert-success tirage-alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if($ordreTri !== null)
                        <div class="alert alert-info">
                            Filtre actif : seuls les articles avec ordre_tri = {{ $ordreTri }} sont pris en compte pour le prochain tirage.
                            <a href="{{ route('tirage-disposal.index') }}" style="display:inline-block; color:#fff; font-weight:700; margin-left:8px;">Retirer le filtre</a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="row" style="margin-bottom:18px;">
                <div class="col-sm-4">
                    <div class="tirage-stat">
                        <span>Articles eligibles</span>
                        <strong>{{ $articlesCount }}</strong>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="tirage-stat">
                        <span>Staffs disponibles</span>
                        <strong>{{ $staffsCount }}</strong>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="tirage-stat">
                        <span>Articles restants</span>
                        <strong>{{ $remainingArticles }}</strong>
                    </div>
                </div>
            </div>

            @if(!$results->isEmpty())
                @php
                    $resultsByLot = $results->groupBy(function ($result) {
                        return (string) optional($result->article)->disposal_lots_id;
                    });
                @endphp

                <div class="row" style="margin-bottom:18px;">
                    @foreach([3, 4, 5, 6] as $lotId)
                        @php
                            $lotResults = $resultsByLot->get((string) $lotId, collect());
                            $lotName = optional(optional($lotResults->first())->article)->lot->name ?? 'LOT ' . $lotId;
                        @endphp
                        <div class="col-sm-6 col-md-3">
                            <div class="tirage-lot-card">
                                <span>{{ $lotName }}</span>
                                <strong>{{ $lotResults->count() }}</strong>
                                <small>article(s) tire(s)</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div style="background:#ffffff; border:1px solid #dde5ec; border-radius:6px; padding:18px;">
                        <h3 style="margin-top:0; font-size:20px; color:#18324a;">Resultats du tirage</h3>

                        @if($results->isEmpty())
                            <div class="alert alert-info" style="margin-bottom:0;">
                                Aucun tirage n'a encore ete effectue.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered tirage-results-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Lot</th>
                                            <th>Article</th>
                                            <th>No actif / Serie</th>
                                            <th>Matricule</th>
                                            <th>Staff gagnant</th>
                                            <th>Date tirage</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($results as $result)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ optional(optional($result->article)->lot)->name ?? 'Lot indisponible' }}</td>
                                                <td>{{ optional($result->article)->nom }}</td>
                                                <td>
                                                    {{ optional($result->article)->numero_actif ?: optional($result->article)->numero_serie ?: '-' }}
                                                </td>
                                                <td>{{ optional($result->staff)->matricule }}</td>
                                                <td>{{ optional($result->staff)->full_name }}</td>
                                                <td>{{ optional($result->drawn_at)->format('d/m/Y H:i') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .tirage-stat {
            background: #ffffff;
            border: 1px solid #dde5ec;
            border-radius: 6px;
            padding: 18px;
            min-height: 96px;
        }

        .tirage-stat span {
            display: block;
            color: #607080;
            font-size: 13px;
            text-transform: uppercase;
        }

        .tirage-stat strong {
            display: block;
            color: #18324a;
            font-size: 34px;
            line-height: 1.2;
            margin-top: 8px;
        }

        .tirage-alert-success {
            color: #ffffff !important;
            font-weight: 600;
        }

        .tirage-draw-form {
            display: inline-flex;
            align-items: flex-end;
            gap: 8px;
            margin-bottom: 8px;
        }

        .tirage-order-field {
            text-align: left;
            width: 120px;
        }

        .tirage-order-field label {
            color: #607080;
            font-size: 12px;
            margin-bottom: 3px;
        }

        .tirage-order-field .form-control {
            height: 46px;
        }

        .tirage-lot-card {
            background: #ffffff;
            border: 1px solid #dde5ec;
            border-radius: 6px;
            padding: 16px;
            min-height: 112px;
            margin-bottom: 12px;
        }

        .tirage-lot-card span,
        .tirage-lot-card small {
            display: block;
            color: #607080;
        }

        .tirage-lot-card span {
            min-height: 36px;
            font-weight: 600;
        }

        .tirage-lot-card strong {
            display: block;
            color: #18324a;
            font-size: 30px;
            line-height: 1.1;
            margin: 6px 0 2px;
        }
    </style>
@endsection
