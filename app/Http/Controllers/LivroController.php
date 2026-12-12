<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;

class LivroController extends Controller
{
    public function index()
    {
        $livros = Livro::get();
        return view("livros.index", compact("livros"));
    }

    public function create()
    {
        return view("livros.create");
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            "titulo" => "required|string",
            "categoria" => "required|string",
            "quantidade" => "required|numeric|min:0",
            "autor" => "required|string",
        ]);
        Livro::create($data);
        return redirect()->back()->with("sucesso", "Livro cadastrado!");
    }

    public function edit($id)
    {
        $livro = Livro::find($id);
        return view("livros.edit", compact("livro"));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            "titulo" => "required|string",
            "categoria" => "required|string",
            "quantidade" => "required|numeric|min:0",
            "autor" => "required|string",
        ]);
        $livro = Livro::find($id);
        $livro->update($data);
        return redirect("livros")->with("sucesso", "Livro editado!");
    }

    public function destroy($id)
    {
        $livro = Livro::find($id);
        $livro->delete();
        return redirect()->back()->with("sucesso", "Livro excluído!");
    }
}
