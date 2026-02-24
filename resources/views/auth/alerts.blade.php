@extends('layouts.app')

@section('title', 'Alertes non lues')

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
                        Alertes non lues
                    </h3>
                </div>
                <div class="panel-body">
                    <p style="color: #5f7182; margin-bottom: 20px;">Consultez les notifications importantes de votre espace.</p>

                    @foreach ($alerts as $alert)
                        @php
                            $boxClass = 'alert-info';
                            $boxStyle = 'background:#1f7a8c;border-color:#1f7a8c;color:#fff;';
                            if ($alert['type'] === 'warning') {
                                $boxClass = 'alert-warning';
                                $boxStyle = 'background:#a86f00;border-color:#a86f00;color:#fff;';
                            } elseif ($alert['type'] === 'success') {
                                $boxClass = 'alert-success';
                                $boxStyle = 'background:#1f7a4d;border-color:#1f7a4d;color:#fff;';
                            }
                        @endphp

                        <div class="alert {{ $boxClass }}" style="margin-bottom: 15px; {{ $boxStyle }}">
                            <h4 style="margin-top: 0; color:#fff;">{{ $alert['title'] }}</h4>
                            <p style="margin-bottom: 10px; color:#fff;">{{ $alert['message'] }}</p>
                            <a href="{{ $alert['action_url'] }}" class="btn btn-sm" style="border:1px solid #fff; color:#fff; background:transparent;">{{ $alert['action_label'] }}</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
