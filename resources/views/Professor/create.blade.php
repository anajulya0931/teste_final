@extends('layouts.app')
@section('title', 'Cadastro Do Professor')
@section('content')
     <h1>Cadastro Do Professor</h1> 
     <form action="{{  route("Professor.store") }}" method="post" enctype="multipart/form-data">
    @csrf
      <div class="row mb-3'>
      <div class="col-md-6">
    <label for="">Nome</label>
    <input type="text" name="nome" id="nome">
</div>
<br>
  <div class="row mb-3'>
      <div class="col-md-6">
    <label for="">Disciplina</label>
     <input type="text" name="disciplina" id="disciplina">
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
          <label for="" class="form-label">Telefone</label>
          <input type="text" name="telefone" id="telefone">
</div>
      <input type="file" name="foto" id="foto">
 
    <button class="btn btn primary" type="submit">Salvar</button>
   </form>
@endsection