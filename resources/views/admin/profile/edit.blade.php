@extends('layouts.admin')

@section('title', 'Update Profil')
@section('page-title', 'Update Profil')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">
        
        {{-- Form Informasi Profil --}}
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                @include('admin.profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Form Update Password --}}
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                @include('admin.profile.partials.update-password-form')
            </div>
        </div>
    </div>
@endsection