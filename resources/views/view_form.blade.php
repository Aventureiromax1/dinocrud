@extends('layout.site')

@section('titulo', 'Registrar Novo Dinossauro – DinoCRUD')

@section('conteudo')
<div class="row">
    <div class="col s12 m10 offset-m1">
        <div class="card black-card z-depth-5" style="margin-top: 20px; border: 1px solid #444; border-radius: 12px; background: #121212;">
            <div class="card-content white-text">
                <h4 class="center-align amber-text text-lighten-2" style="font-family:'Playfair Display',serif; font-weight: bold; margin-bottom: 25px;">
                    <span style="font-size:2.2rem">🦕</span> Registrar Novo Dinossauro
                </h4>
                <p class="center-align grey-text text-lighten-1" style="margin-bottom: 25px;">
                    Preencha o formulário abaixo ou use a busca automática via Wikipedia.
                </p>

                <form method="POST" action="{{ route('dinossauro.salvar_publico') }}" enctype="multipart/form-data">
                    @csrf
                    @include('admin.dinossauros._form')

                    <div class="row center-align" style="margin-top: 30px;">
                        <a href="{{ route('home') }}" class="btn waves-effect waves-light grey darken-2" style="margin-right: 10px;">
                            Voltar
                        </a>
                        <button type="submit" class="btn waves-effect waves-light amber darken-3 btn-large" style="font-weight:600">
                            <i class="material-icons left">send</i> Salvar no Catálogo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
