@extends('layouts.app')
@section('title', 'Dados Do Curso')
@section('content')
    <h1>Dados Do Curso</h1>
    <p>Nome: {{$curso->nome}}</p>
@endsection