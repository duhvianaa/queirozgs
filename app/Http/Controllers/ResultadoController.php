<?php

namespace App\Http\Controllers;
use App\Models\Resultado;
use Illuminate\Http\Request;

class ResultadoController extends Controller
{
    public function resultado(request $request)
    {
        return view('resultado');
    }

    public function salva_resultado(Request $request)
    {
        $resultado = new Resultado();
        $resultado->premio = $request->input('premio');
        $resultado->ganhador = $request->input('ganhador');
        $resultado->equipe = $request->input('equipe');
        $resultado->tempo = $request->input('tempo');
        $resultado->voltas = $request->input('voltas');
        $resultado->data = $request->input('data');
        $resultado->save();

        return redirect('/resultado')->with('success', 'Resultado cadastrado com sucesso!');
    }

    public function muda_resultado(Request $request)
    {
        $resultado = Resultado::find($request->id);
        $resultado->premio = $request->input('premio');
        $resultado->ganhador = $request->input('ganhador');
        $resultado->equipe = $request->input('equipe');
        $resultado->tempo = $request->input('tempo');
        $resultado->voltas = $request->input('voltas');
        $resultado->data = $request->input('data');
        $resultado->save();

        return redirect('/resultado')->with('success', 'Resultado alterado com sucesso!');
    }

    public function altera_resultado($id)
    {
       
        $resultado = Resultado::find($id);

        return view('alterar_resultado')->with('resultado', $resultado);
    }

    public function deleta_resultado($id)
    {
       
        $resultado = Resultado::find($id);

        return view('deleta_resultado')->with('resultado', $resultado);
    }

    public function corridas()
    {
        $resultados = Resultado::all();
        return view('corridas', ['corridas' => $resultados]);
    }

     public function deleta(Request $request)
    {
        resultado::where('id', $request->id)->delete();

        return redirect('/resultado');
    }
}
