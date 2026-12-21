@extends('layouts.public')
@section('title', 'MR Chemie · NDT Consumables')
@section('content')
    @include('consumables.catalog')
    @include('partials.website-content-items', ['section' => 'consumables'])
@endsection
