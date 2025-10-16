<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Professor;
use App\Models\ContatoProfessor;
class ProfessorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $Professor = Professor::all();
          $professores_nome_joao_silva = Professor::where('nome', 'like', 'Joao%%Silva')->get();
        return view ('Professor.index', compact('Professor', 'professores_nome_joao_silva'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view ('Professor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $foto = null;
        if ($request->hasFile('foto')){
        $nome_arquivo = pathinfo($request->foto->getClientOriginalName(), PATHINFO_FILENAME);
        $extensao_arquivo = $request->foto->getClientOriginalExtension();
        $foto = $nome_arquivo. '-' . time() . '.' . $extensao_arquivo;

        $request->foto->move(public_path('imagens'), $foto);
        }

        $professor = Professor::create([ 
             'nome'=>$request->nome,
            'disciplina'=>$request->disciplina,
             'email'=>$request->email,
                'foto'=> 'imagens/' . $foto,
        ]);
    

        $professor->contatoProfessor()->create([
              'email' =>$request->email,
            'telefone' =>$request->telefone
        ]);

        return redirect()->route('Professor.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $Professor = Professor::find($id);
        return view('Professor.show', compact('Professor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $Professor = Professor::find($id);
        return view ('Professor.edit', compact('Professor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $foto = null;
        if ($request->hasFile('foto')){
         $nome_arquivo = pathinfo($request->foto->getClientOriginalName(), PATHINFO_FILENAME);
        $extensao_arquivo = $request->foto->getClientOriginalExtension();
        $foto = $nome_arquivo. '-' . time() . '.' . $extensao_arquivo;

        $request->foto->move(public_path('imagens'), $foto);
        
        }

      $Professor = Professor::find($id);
      $Professor->update([ 
             'nome'=>$request->nome,
            'disciplina'=>$request->disciplina,
             'email'=>$request->email,
                'foto'=> 'imagens/' . $foto,
      ]);
      
      


        $professor->contatoProfessor()->update([
        'email' =>$request->email,
            'telefone' =>$request->telefone
        ]);
      return redirect()->route('Professor.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $Professor = Professor::find($id);
         $Professor->contatoProfessor()->delete();
        $Professor->delete();
        return redirect()->route('Professor.index');
    }
}
