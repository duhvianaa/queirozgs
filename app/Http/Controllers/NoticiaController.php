<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Noticia;

class NoticiaController extends Controller
{
    public function formulario(request $request)
    {
        return view('formulario');
    }
    public function salva_formulario(Request $request)
    {
        $noticia = new Noticia();
        $noticia->titulo = $request->input('titulo');
        $noticia->conteudo = $request->input('conteudo');
        $noticia->autor = $request->input('autor');
        $noticia->categoria = $request->input('categoria');
        $noticia->save();

        return redirect('/formulario')->with('success', 'Notícia cadastrada com sucesso!');
    }

    
    public function visualiza_formulario($id)
    {

      //  $noticia = Noticia::find($id);

      $formula1 = Noticia::get()->all();

        return view('formulario_visualizar')->with('noticia', $formula1);
    }



    public function formulario_alterar($id)
    {
        $noticia = Noticia::find($id);

        return view('altera_formulario')->with('noticia', $noticia);
    }


    
    public function noticia($id)
    {
        $noticia = Noticia::find($id);

        return view('noticia')->with('noticia', $noticia);
    }


    public function muda_formulario(Request $request)
    {
        $noticia = Noticia::find($request->id);
        $noticia->titulo = $request->input('titulo');
        $noticia->conteudo = $request->input('conteudo');
        $noticia->autor = $request->input('autor');
        $noticia->categoria = $request->input('categoria');
        $noticia->save();

        return redirect('/formulario');
    }



    public function formulario_deletar($id)
    {
        $noticia = Noticia::find($id);

        return view('deleta_formulario')->with('noticia', $noticia);
    }



public function ver_noticias(Request $request)
    {
        $noticias = Noticia::get()->all();
        return view('tabelanoticias')->with('noticias', $noticias);
    }
}
