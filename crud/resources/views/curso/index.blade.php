@extends('layouts.app')
@section('title', 'Lista de Cursos')
@section('content')
    <h1>Lista de Cursos</h1>
    <h2>Cursos diferentes de balé:</h2>
    @foreach ($cursos_diferente_artes as $curso)
    <p> {{ $curso->nome }} </p>
    @endforeach
    <br><br>    
    <h2>Cursos com o nome "administração" ou "gestão":</h2>
    @foreach ($cursos_diferentes_gestao as $curso)
    <p> {{ $curso->nome }} </p>
    @endforeach
    <table class="table table-bordered">
     <thead class="thead-light">
            <th>Nome</th>
        </thead>
        <tbody>
            <tr>
            @foreach($cursos as $curso)
            <td>{{$curso->nome}}</td>
             <td>
                <a class="btn btn-success" href="{{ route('curso.edit', $curso->id) }}">Editar</a>
            </td>
                <form action="{{ route('curso.destroy',$curso->id) }}" method="post">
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