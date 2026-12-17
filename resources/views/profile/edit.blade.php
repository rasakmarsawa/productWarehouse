@extends('layouts.app')

@section('title', __('Profile') . ' - ' . config('app.name'))

@section('content_header_title', __('Profile'))

@section('content')
    <div class="card card-outline card-primary mt-3">
        <div class="card-header with-border">
            <h3 class="card-title">{{ __('Ubah Informasi Profil') }}</h3>
        </div>
        <div class="card-body">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="card card-outline card-primary mt-3">
        <div class="card-header with-border">
            <h3 class="card-title">{{ __('Ubah Kata Sandi') }}</h3>
        </div>
        <div class="card-body">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="card card-outline card-danger mt-3">
        <div class="card-header with-border">
            <h3 class="card-title">{{ __('Hapus Akun') }}</h3>
        </div>
        <div class="card-body">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection
