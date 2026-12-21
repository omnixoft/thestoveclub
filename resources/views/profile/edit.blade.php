@extends('layouts.admin_new')

@section('title', 'My Profile')
@section('page-title', 'My Profile')
@section('page-subtitle', 'Account details & password')

@section('content')
<div class="grid g2">
  <div class="card pad">
    <h3 style="margin-top:0">Profile Information</h3>
    <form method="POST" action="{{ route('profile.update') }}">
      @csrf
      @method('patch')
      <div class="field">
        <label for="profName">Name</label>
        <input class="inp" id="profName" name="name" type="text" value="{{ old('name', $user->name) }}" required>
        @error('name')<small style="color:var(--red)">{{ $message }}</small>@enderror
      </div>
      <div class="field">
        <label for="profEmail">Email</label>
        <input class="inp" id="profEmail" name="email" type="email" value="{{ old('email', $user->email) }}" required>
        @error('email')<small style="color:var(--red)">{{ $message }}</small>@enderror
      </div>
      <button type="submit" class="btn btn-gold">Save Profile</button>
      @if (session('status') === 'profile-updated')
        <span class="badge b-delivered" style="margin-left:10px">Saved</span>
      @endif
    </form>
  </div>

  <div class="card pad">
    <h3 style="margin-top:0">Update Password</h3>
    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      @method('put')
      <div class="field">
        <label for="curPass">Current Password</label>
        <input class="inp" id="curPass" name="current_password" type="password" autocomplete="current-password">
        @error('current_password', 'updatePassword')<small style="color:var(--red)">{{ $message }}</small>@enderror
      </div>
      <div class="field">
        <label for="newPass">New Password</label>
        <input class="inp" id="newPass" name="password" type="password" autocomplete="new-password">
        @error('password', 'updatePassword')<small style="color:var(--red)">{{ $message }}</small>@enderror
      </div>
      <div class="field">
        <label for="confPass">Confirm Password</label>
        <input class="inp" id="confPass" name="password_confirmation" type="password" autocomplete="new-password">
      </div>
      <button type="submit" class="btn btn-green">Update Password</button>
      @if (session('status') === 'password-updated')
        <span class="badge b-delivered" style="margin-left:10px">Updated</span>
      @endif
    </form>
  </div>
</div>
@endsection
