<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Livro;
use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index()
    {
        $reservas = Reserva::with("livro", "cliente")->get();
        return view("reservas.index", compact("reservas"));
    }

    public function create()
    {
        $clientes = Cliente::get();
        $livros = Livro::get();
        return view("reservas.create", compact("clientes", "livros"));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            "livro_id" => "required|int|exists:livros,id",
            "cliente_id" => "required|int|exists:clientes,id",
            "data_devolucao" => "required|date",
            "data_reserva" => "required|date",
        ]);
        Reserva::create($data);
        return redirect()->back()->with("sucesso", "Reserva cadastrado!");
    }

    public function edit($id)
    {
        $reserva = Reserva::find($id);
        return view("reservas.edit", compact("reserva"));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            "nome" => "required|string",
            "cpf" => "required|string",
        ]);
        $reserva = Reserva::find($id);
        $reserva->update($data);
        return redirect("reservas")->with("sucesso", "Reserva editado!");
    }

    public function destroy($id)
    {
        $reserva = Reserva::find($id);
        $reserva->delete();
        return redirect()->back()->with("sucesso", "Reserva excluído!");
    }
}
