@extends('layouts.app')
@section('content')
<div style="padding: 48px; text-align: center;">
    <h1>Dashboard Customer</h1>
    <p>Selamat datang, {{ auth()->user()->name }}!</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</div>
@endsection