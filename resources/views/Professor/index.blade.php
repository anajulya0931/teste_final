@extends('layouts.app')
@section('title', 'Lista de Professor')
@section('content')
    <h1>Lista de Professor</h1>
    <h2>Listar os professores com nome começando por "João" e terminando com "Silva":</h2>
    @foreach ($professores_nome_joao_silva as $Professor)
    <p> {{ $Professor->Nome }} </p>
    @endforeach
    <table class="table table-bordered">
     <thead class="thead-light">
            <th>Nome</th>
            <th>Disciplina</th>
            <th>Email</th>
        </thead>
        <tbody>
            <tr>
            @foreach($Professor as $Professor)
            <td>{{$Professor->Nome}}</td>
            <td>{{$Professor->disciplina}}</td>
            <td>{{$Professor->email}}</td>
            </tr>
             <td>
                 <a class="btn btn-success" href="{{ route('Professor.edit', $Professor->id) }}">Editar</a></td>
            <td>
                 <a class="btn btn-info" href="{{ route('Professor.show', $Professor->id) }}">Visualizar</a></td>
            <td>
                <form action="{{ route('Professor.destroy',$Professor->id) }}" method="post">
                @csrf
                @method('DELETE')
                 <button class="btn btn-danger" type="submit">Excluir</button>
                </form>
            </td>
            </tr>
            @endforeach
        </tbody>
</thead>
    </table>
@endsection