@extends('layouts.app')

@section('title', 'Voter Login')
@section('body_class', 'body--login')
@section('main_class', 'main--login')
@section('split_panel', true)

@section('content')
@include('partials.split-panel-auth', [
    'imageUrl' => asset('images/voter-login.svg'),
    'imageClass' => '',
    'tagline' => 'Your voice matters. Cast your vote securely.',
    'title' => 'Voter Login',
    'subtitle' => 'Sign in to cast your vote',
    'demoEmail' => 'voter@evoting.test',
    'formAction' => route('voter.login'),
    'formContentView' => 'partials.login-form-fields',
    'formViewData' => [
        'defaultEmail' => 'voter@evoting.test',
        'showRemember' => true,
        'submitText' => 'Log in',
    ],
    'links' => [
        ['url' => route('voter.register'), 'text' => 'Register as voter'],
        ['url' => route('home'), 'text' => '← Back to home'],
    ],
])
@endsection
