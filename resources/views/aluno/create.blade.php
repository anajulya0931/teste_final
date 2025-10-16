@extends('layouts.app')
@section('title', 'Cadastro Do Aluno')
@section('content')
   <h1>Cadastro Do Aluno</h1> 
   <form action="{{  route("aluno.store") }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="row mb-3'>
      <div class="col-md-6">
    <label for="" class="form-label">Matricula:</label>
    <input type="text" name="matricula" id="matricula">
</div>
<br>
    <div class="row mb-3'>
      <div class="col-md-6">
    <label for="" class="form-label">Nome:</label>
    <input type="text" name="nome" id="nome">
</div>
<br>
      <div class="row mb-3'>
      <div class="col-md-6">
        <label for="" class="form-label">Email:</label>
     <input type="text" name="email" id="email">
</div>
<br>
      <div class="row mb-3'>
      <div class="col-md-6">
        <label for="" class="form-label">Data De Nascimento:</label>
    <input type="date" name="data_nascimento" id="data_nascimento">
</div>
<br>

    <input type="file" name="foto" id="foto">
<br>
<br>
     <div class="row mb-3'>
      <div class="col-md-6">
          <label for="" class="form-label">Telefone</label>
          <input type="text" name="telefone" id="telefone">
</div>
<br>

     <div class="row mb-3'>
    <div class="col-md-6">
        <label for="" class="form-label">Turma:</label>
        <select class="form-control" name="turma_id" id="turma_id">
            <option value="">Selecione</option>
            @foreach ($turmas as $turma)
            <option value="{{ $turma->id}}">{{ $turma->descricao}}</option>
            @endforeach
        </select>
    </div>
    <br>
    <button class="btn btn primary" type="submit">Salvar</button>
   </form>
@endsection