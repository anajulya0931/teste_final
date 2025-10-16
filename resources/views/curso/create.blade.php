@extends('layouts.app')
@section('title', 'Cadastro Do Curso')
@section('content')
   <h1>Cadastro Do Curso</h1> 
   <form action="{{  route("curso.store") }}" method="post" enctype="multipart/form-data">
    @csrf
     <div class="col">
    <label for="">Nome</label>
    <input type="text" name="nome" id="nome">
    </div>
    <button class="btn btn primary" type="submit">Salvar</button>
   </form>
</body>
</html>