@extends('layouts.app')

@section('title', 'Actions du jour')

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
                        Actions du jour
                    </h3>
                </div>
                <div class="panel-body">
                    <p style="color: #5f7182; margin-bottom: 20px;">Priorités recommandées pour aujourd'hui.</p>

                    <ul class="list-group">
                        @foreach ($actions as $action)
                            <li class="list-group-item" style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                                <div>
                                    <strong>{{ $action['title'] }}</strong><br>
                                    @if ($action['done'])
                                        <span class="label label-success">Terminé</span>
                                    @else
                                        <span class="label label-warning">À faire</span>
                                    @endif
                                </div>
                                <a href="{{ $action['cta_url'] }}" class="btn btn-primary btn-sm">{{ $action['cta_label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
