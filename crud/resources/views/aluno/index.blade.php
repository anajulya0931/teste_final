@extends('layouts.app')
@section('title', 'Lista de Aluno')
@section('content')
    <h1>Lista de Aluno</h1>
      <br><br>
    <h2>Alunos com data de nascimento igual a: 10/05/2005</h2>
    @foreach ($aluno_data_nascimento_1005 as $aluno)
    <p> {{ $aluno->nome }} </p>
    @endforeach 
    <br><br>
    <h2>Alunos com data de nascimento menor que 01/01/2006</h2>
    @foreach ($aluno_data_nascimento_0101 as $aluno)
    <p> {{ $aluno->nome }} </p>
    @endforeach 
    <br><br>
    <h2>Alunos com data de nascimento entre 2004-01-01 e 2006-12-31:</h2>
    @foreach ($alunos_datas_between as $aluno)
    <p> {{ $aluno->nome }} </p>
    @endforeach
    <br><br>
    <h2>Mostrar os alunos cujo nome contenha a palavra "Silva":</h2>
    @foreach ($alunos_nome_silva as $aluno)
    <p> {{ $aluno->nome }} </p> 
    @endforeach
     <br><br>
    <h2>Exibir os alunos que nasceram após "2005-01-01" e que tenham o email com domínio "gmail.com":</h2>
    @foreach ($aluno_data_nascimento_email as $aluno)
    <p> {{ $aluno->nome }} </p> 
    @endforeach
    <table class="table table-bordered">
     <thead class="thead-light">
            <th>Matricula</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Data De Nascimento</th>
            <th>Opções</th>
        </thead>
        <tbody>
            <tr>
            @foreach($alunos as $aluno)
            <td>{{$aluno->matricula}}</td>
            <td>{{$aluno->nome}}</td>
            <td>{{$aluno->email}}</td>
            <td>{{$aluno->data_nascimento}}</td>
            <td>
                <a class="btn btn-success" href="{{ route('aluno.edit', $aluno->id) }}">Editar</a></td>
            <td>
                <a class="btn btn-info" href="{{ route('aluno.show', $aluno->id) }}">Visualizar</a></td>
            
            <td>
                <form action="{{ route('aluno.destroy',$aluno->id) }}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Excluir</button>
                </form>
            </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection