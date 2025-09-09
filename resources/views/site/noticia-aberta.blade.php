@extends('layouts.app')
@section('title') Zaite Padrão - Notícia @endsection
@section('content')

<section class="noticia-aberta">

    <!-- Container da Notícia Principal -->
    @if(isset($noticia))
    <div class="container-noticia">
        <div class="infos-noticia">
            <h1>{{ $noticia->titulo }}</h1>
            <span>{{ \Carbon\Carbon::parse($noticia->data_publicacao)->format('d/m/Y') }}, por {{ $noticia->autor }}</span>
        </div>
        <div class="content-noticia">
            <h3>{{ $noticia->subtitulo }}</h3>
            <img src="{{ asset('public/assets_site/images/' . $noticia->imagem) }}" alt="">
            <p>{{ $noticia->texto }}</p>
            <small>Autor: {{ $noticia->autor }} - {{ \Carbon\Carbon::parse($noticia->data_publicacao)->format('d/m/Y') }}</small>
            <a class="download" href="">Clique aqui para fazer o download</a>
        </div>
    </div>
    @endif
    
    <hr>
    
    <!-- Seção de 'Mais Notícias' -->
    @if(isset($maisNoticias))
        <div class="mais-noticias">
            <div class="title-section">
                <h1>Mais Notícias</h1>
            </div>
            <div class="container-mais-noticias">
                @foreach($maisNoticias as $item)
                    <div class="card-noticia">
                        <img src="{{ asset('assets_site/images/' . $item->imagem) }}" alt="imagem notícia">
                        <div class="info-noticia">
                            <h2>{{ $item->titulo }}</h2>
                            <span>{{ \Carbon\Carbon::parse($item->data_publicacao)->format('d/m/Y') }}, por {{ $item->autor }}</span>
                            <p>{{ Str::limit($item->texto, 120) }}</p>
                            <a href="{{ route('noticias.show', $item->id) }}">Ver notícia</a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="paginacao">
                <ul>
                    <li>&laquo;</li>
                    <li>1</li>
                    <li>2</li>
                    <li>3</li>
                    <li>&raquo;</li>
                </ul>
            </div>
        </div>
    @endif
</section>

@endsection




