@extends('auth.layout')

@section('title', 'Ampere | Login')
@section('showroom-title', 'Spark your journey with seamless support')
@section('showroom-text', 'Inquiries, leads, orders, AMC and service for Chirag Automotive, in one place.')
@section('showroom-photo', asset('assets/pdf/images/nexus/1.jpg'))

@section('heading', 'Sign in to Ampere')
@section('intro', 'Use the login name your admin gave you.')

@section('form')
    @include('auth.form', ['action' => route('auth.login'), 'field' => 'name', 'label' => 'User name'])
    <p class="panel-help">Forgot your password? Ask your admin to reset it.</p>
@endsection
