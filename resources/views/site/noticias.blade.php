@extends('layouts.app')
@section('title')
    Zaite Padrão - Notícias
@endsection
@section('content')
<br><br>
<section class="lista-noticias">

  <div class="title-section">
    <h1>Todas as Notícias</h1>
  </div>

  <div class="container-mais-noticias">
    @foreach($noticias as $noticia)
      <div class="card-noticia">
        <img src="{{ asset('assets_site/images/banner.png') }}" alt="imagem notícia">
        <div class="info-noticia">
          <h2>{{ $noticia->titulo }}</h2>
          <h4>{{ $noticia->subtitulo }}</h4>
          <p>{{ $noticia->texto}}</p>
          <span>
              {{ \Carbon\Carbon::parse($noticia->data_publicacao)->format('d/m/Y') }},
              por {{ $noticia->autor }}
          </span>
          <a href="{{ route('noticias.show', $noticia->id) }}" 
            class="inline-block bg-white text-green-600 font-semibold py-2 px-4 rounded-lg hover:bg-gray-200 transition">
            Ver notícia
          </a>
          <br><br><br>

        </div>
      </div>
    @endforeach
    

  </div>

  {{-- Paginação --}}
  <div class="paginacao">
    {{ $noticias->links() }}
  </div>

</section>

@endsection

