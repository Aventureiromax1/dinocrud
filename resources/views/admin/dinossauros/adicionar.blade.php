@extends('layout.site')

@section('titulo', 'Cadastrar Dinossauro – DinoCRUD')

@section('conteudo')
<div class="row">
    <div class="col s12 m10 offset-m1">
        <div class="card black-card z-depth-5" style="margin-top: 20px; border: 1px solid #444; border-radius: 12px; background: #121212;">
            <div class="card-content white-text">
                <h4 class="center-align amber-text text-lighten-2" style="font-family:'Playfair Display',serif; font-weight: bold; margin-bottom: 25px;">
                    <i class="material-icons medium left" style="vertical-align:middle">add_circle</i> Cadastrar Dinossauro
                </h4>

                <form method="POST" action="{{ route('admin.dinossauros.salvar') }}" enctype="multipart/form-data">
                    @csrf
                    @include('admin.dinossauros._form')

                    <div class="row center-align" style="margin-top: 30px;">
                        <a href="{{ route('admin.dinossauros') }}" class="btn waves-effect waves-light grey darken-2" style="margin-right: 10px;">
                            Cancelar
                        </a>
                        <button type="submit" class="btn waves-effect waves-light green darken-2 btn-large">
                            <i class="material-icons left">save</i> Salvar Registro
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
