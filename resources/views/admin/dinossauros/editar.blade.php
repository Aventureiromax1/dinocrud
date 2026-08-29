@extends('layout.site')

@section('titulo', 'Editar ' . $linha->nome . ' – DinoCRUD')

@section('conteudo')
<div class="row">
    <div class="col s12 m10 offset-m1">
        <div class="card black-card z-depth-5" style="margin-top: 20px; border: 1px solid #444; border-radius: 12px; background: #121212;">
            <div class="card-content white-text">
                <h4 class="center-align amber-text text-lighten-2" style="font-family:'Playfair Display',serif; font-weight: bold; margin-bottom: 25px;">
                    <i class="material-icons medium left" style="vertical-align:middle">edit</i> Editar «{{ $linha->nome }}»
                </h4>

                <form method="POST" action="{{ route('admin.dinossauros.atualizar', $linha->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.dinossauros._form')

                    <div class="row center-align" style="margin-top: 30px;">
                        <a href="{{ route('admin.dinossauros') }}" class="btn waves-effect waves-light grey darken-2" style="margin-right: 10px;">
                            Cancelar
                        </a>
                        <button type="submit" class="btn waves-effect waves-light blue darken-2 btn-large">
                            <i class="material-icons left">update</i> Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
