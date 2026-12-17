@extends('layouts.app')

@section('title', __('Profile') . ' - ' . config('app.name'))

@section('content_header_title', __('Profile'))

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-primary">
                <div class="card-header with-border">
                    <h3 class="card-title">{{ __('Ubah Informasi Profil') }}</h3>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-primary">
                <div class="card-header with-border">
                    <h3 class="card-title">{{ __('Ubah Kata Sandi') }}</h3>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-danger">
                <div class="card-header with-border">
                    <h3 class="card-title">{{ __('Hapus Akun') }}</h3>
                </div>
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
@endsection
