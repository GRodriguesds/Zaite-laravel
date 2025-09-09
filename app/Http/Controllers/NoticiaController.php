<?php

namespace App\Http\Controllers;

use App\Models\Noticia;
use Illuminate\Http\Request;

class NoticiaController extends Controller
{   
    public function index()
    {
        // lista todas as notícias paginadas
        $noticias = Noticia::orderBy('data_publicacao', 'desc')->paginate(10);

        return view('site.noticias', compact('noticias'));
    }
    
    public function show($id)
    {
        $noticia = Noticia::findOrFail($id);

        // pega mais notícias, exceto a atual
        $maisNoticias = Noticia::orderBy('data_publicacao', 'desc')
            ->where('id', '!=', $noticia->id)
            ->take(6)
            ->get();

        return view('site.noticia-aberta', compact('noticia', 'maisNoticias'));
    }
}
