@extends('layouts.empty')

@section('content')
    <div class="form-wrapper">
        <form class="form" method="POST" action="{{ route('verification.resend') }}">
            @csrf

            <div class="form-header">
                <h2 class="form__title">RespawnPulse</h2>
                <p>{{ __('Verify Your Email Address') }}</p>
            </div>
            <div class="form-group-wrapper">
                @if (session('resent'))
                    <div class="alert alert-success" role="alert">
                        {{ __('A fresh verification link has been sent to your email address.') }}
                    </div>
                @endif
                <p>{{ __('Before proceeding, please check your email for a verification link.') }}</p>
                <p>{{ __('If you did not receive the email') }}</p>
                <button type="submit" class="btn-main btn-main-lg">{{ __('click here to request another') }}</button>
            </div>
        </form>
    </div>
@endsection
