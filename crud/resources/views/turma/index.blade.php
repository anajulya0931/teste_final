@extends('layouts.app')
@section('title', 'Lista de Turmas')
@section('content')
    <h1>Lista de Turmas</h1>
    <h2>Turmas com id maior que 10:</h2>
    @foreach ($turma_id_10 as $turma)
    <p> {{ $turma->nome }} </p>
    @endforeach
    <h2>Quantidade de turmas cadastradas: {{ $total_turmas }}</h2>
    <table class="table table-bordered">
     <thead class="thead-light">
            <th>Nome</th>
        </thead>
        <tbody>
            <tr>
            @foreach($turmas as $turma)
            <td>{{$turma->nome}}</td>
             <td>
                <a class="btn btn-success" href="{{ route('curso.edit', $turma->id) }}">Editar</a>
            </td>
                <form action="{{ route('curso.destroy',$turma->id) }}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Excluir</button>
                </form>
            </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection'