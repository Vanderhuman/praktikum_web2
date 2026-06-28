@extends('layouts.app')
@section('tittle ','Home')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-body">
                <h3 class="text-primary">Halo, Selamat datang User {{ Auth::user()->nama }}</h3>
                <p>Ini adalah halaman home</p>
            </div>
        </div>
    </div>
@endsection