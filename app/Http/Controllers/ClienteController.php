<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::get();
        return view("clientes.index", compact("clientes"));
    }

    public function create()
    {
        return view("clientes.create");
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            "nome" => "required|string",
            "cpf" => "required|string",
        ]);
        Cliente::create($data);
        return redirect()->back()->with("sucesso", "Cliente cadastrado!");
    }

    public function edit($id)
    {
        $cliente = Cliente::find($id);
        return view("clientes.edit", compact("cliente"));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            "nome" => "required|string",
            "cpf" => "required|string",
        ]);
        $cliente = Cliente::find($id);
        $cliente->update($data);
        return redirect("clientes")->with("sucesso", "Cliente editado!");
    }

    public function destroy($id)
    {
        $cliente = Cliente::find($id);
        $cliente->delete();
        return redirect()->back()->with("sucesso", "Cliente excluído!");
    }
}
