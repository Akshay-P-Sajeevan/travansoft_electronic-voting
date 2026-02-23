@extends('layouts.app')

@section('title', 'Admin Login')
@section('body_class', 'body--login')
@section('main_class', 'main--login')
@section('split_panel', true)

@section('content')
@include('partials.split-panel-auth', [
    'imageUrl' => asset('images/admin-login.svg'),
    'imageClass' => 'split-panel__image--admin',
    'tagline' => 'Manage elections and view results securely.',
    'title' => 'Admin Login',
    'subtitle' => 'Sign in to manage the election and view results',
    'demoEmail' => 'admin@evoting.test',
    'formAction' => route('admin.login'),
    'formContentView' => 'partials.login-form-fields',
    'formViewData' => [
        'defaultEmail' => 'admin@evoting.test',
        'showRemember' => false,
        'submitText' => 'Log in',
    ],
    'links' => [
        ['url' => route('home'), 'text' => '← Back to home'],
    ],
])
@endsection
