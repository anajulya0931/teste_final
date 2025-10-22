@extends('layouts.app')
@section('title', 'Editar Professor')
@section('content')
      <h1>Editar Professor</h1> 
   <form action="{{  route("Professor.update",$Professor) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label for="">Nome</label>
    <input type="text" name="nome" id="nome" value="{{ $Professor->nome }}">
    <label for="">Disciplina</label>
    <input type="text" name="disciplina" id="disciplina" value="{{ $Professor->disciplina }}">
     <label for="Email"></label>
     <input type="text" name="email" id="email" value="{{ $Professor->email }}">
     <label for="">Telefone</label>
    <input type="number" name="telefone" id="telefone" value="{{$Professor->contatoProfessor->telefone}}">
     <div>
        <label for="">Foto</label>
    <img src="{{ asset($Professor->foto) }}" alt="" style="max-width: 400px">
    <button type="submit">Salvar</button>
    </div>
   </form>
@endsection