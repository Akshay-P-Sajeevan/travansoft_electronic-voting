@extends('layouts.app')

@section('title', 'Voter Registration')
@section('body_class', 'body--login')
@section('main_class', 'main--login')
@section('split_panel', true)

@section('content')
@include('partials.split-panel-auth', [
    'imageUrl' => asset('images/register.svg'),
    'imageClass' => 'split-panel__image--register',
    'tagline' => 'Join the election. Create your account and cast your vote.',
    'title' => 'Create account',
    'subtitle' => 'Register as a voter to participate in the election',
    'demoEmail' => null,
    'formAction' => route('voter.register'),
    'formContentView' => 'partials.register-form-fields',
    'formViewData' => [],
    'links' => [
        ['url' => route('voter.login'), 'text' => 'Already have an account? Log in'],
        ['url' => route('home'), 'text' => '← Back to home'],
    ],
])
@endsection
