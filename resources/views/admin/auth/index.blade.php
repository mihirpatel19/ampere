@extends('auth.layout')

@section('title', 'Ampere | Admin Login')
@section('body-class', 'is-admin')
@section('showroom-title', 'Ampere administration')
@section('showroom-text', 'Manage staff accounts, modules and access rights.')
@section('showroom-photo', asset('assets/pdf/images/nexus/3.jpg'))

@section('heading', 'Admin sign in')
@section('intro', 'For administrators only.')

@section('form')
    @include('auth.form', ['action' => route('admin.auth.login'), 'field' => 'user_name', 'label' => 'User name'])
    <p class="panel-help">Not an admin? <a href="{{ route('auth.show-login') }}">Go to staff login</a></p>
@endsection
