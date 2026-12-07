@extends('layouts.app')

@section('content')
    @include('default')
    <div class="container">
        <p>Nama: {{ Auth::user()->name }}</p>
        <p>Email: {{ Auth::user()->email }}</p>
    </div>
@endsection

