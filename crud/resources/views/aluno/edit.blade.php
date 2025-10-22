@extends('layouts.app')
@section('title', 'Editar Aluno')
@section('content')
     <h1>Editar Aluno</h1> 
   <form action="{{  route("aluno.update",$aluno) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label for="">Matrícula</label>
    <input type="text" name="matricula" id="matricula" value="{{ $aluno->matricula }}">
    <label for="">Nome</label>
    <input type="text" name="nome" id="nome" value="{{ $aluno->nome }}">
    <label for="Email"></label>
     <input type="text" name="email" id="email" value="{{ $aluno->email }}">
    <label for="Data De Nascimento"></label>
    <input type="date" name="data_nascimento" id="data_nascimento" value="{{ $aluno->data_nascimento }}">
    <input type="file" name="foto" id="foto">
    <label for="">Telefone</label>
    <input type="number" name="telefone" id="telefone" value="{{$aluno->contatoAluno->telefone}}">
    <div>
        <label for="">Foto</label>
    <img src="{{ asset($aluno->foto) }}" alt="" style="max-width: 400px">
        <label for="">Turma:</label>
        <select class="form-control" name="turma_id" id="turma_id">
            <option value="">Selecione</option>
            @foreach ($turmas as $turma)
            <option value="{{ $turma->id}}">{{ $turma->descricao}}</option>
            @endforeach
        </select>
    </div>
    <button type="submit">Salvar</button>
    </div>
   </form>
@endsection