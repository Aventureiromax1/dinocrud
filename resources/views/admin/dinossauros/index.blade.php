@extends('layout.site')

@section('titulo', 'Painel de Controle – DinoCRUD')

@section('conteudo')
<div class="row">
    <div class="col s12">
        <div class="card black-card z-depth-5" style="margin-top: 20px; border: 1px solid #444; border-radius: 12px; background: #121212;">
            <div class="card-content white-text">
                <h4 class="center-align amber-text text-lighten-2" style="font-family:'Playfair Display',serif; font-weight: bold; margin-bottom: 25px;">
                    <span style="font-size:2.2rem">🦖</span> Gerenciador de Dinossauros (Admin)
                </h4>

                @if(session('msg'))
                <div class="card-panel green darken-4 white-text" style="padding: 10px 15px; border-radius: 6px; margin-bottom: 20px;">
                    ✅ {{ session('msg') }}
                </div>
                @endif

                <div class="row" style="margin-bottom: 25px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">
                    <!-- Busca -->
                    <form method="GET" action="{{ route('admin.dinossauros') }}" style="display:flex; gap:10px; align-items:center; flex:1; min-width:280px;">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="🔍 Buscar por nome, período, dieta..." style="color:#fff; border-bottom:1px solid #666; margin:0;">
                        <button type="submit" class="btn waves-effect waves-light grey darken-3">Filtrar</button>
                        @if(request('q'))
                            <a href="{{ route('admin.dinossauros') }}" class="btn-flat grey-text">Limpar</a>
                        @endif
                    </form>

                    <a href="{{ route('admin.dinossauros.adicionar') }}" class="btn waves-effect waves-light amber darken-3" style="font-weight:600">
                        <i class="material-icons left">add</i> Novo Dinossauro
                    </a>
                </div>

                <table class="highlight responsive-table" style="color: #e0e0e0;">
                    <thead>
                        <tr style="border-bottom: 1px solid #333;">
                            <th>Foto</th>
                            <th>Nome</th>
                            <th>Período</th>
                            <th>Dieta</th>
                            <th>Tipo</th>
                            <th class="center-align">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                        <tr style="border-bottom: 1px solid #222;">
                            <td>
                                @if($row->imagem_url)
                                    <img src="{{ $row->imagem_url }}" alt="{{ $row->nome }}" style="width: 55px; height: 55px; object-fit: cover; border-radius: 8px; border: 2px solid #444;">
                                @else
                                    <span style="font-size:2rem">🦴</span>
                                @endif
                            </td>
                            <td style="font-weight:600; font-size:1.05rem;">{{ $row->nome }}</td>
                            <td>{{ $row->periodo ?? '—' }}</td>
                            <td>
                                @if($row->dieta)
                                <span class="chip grey darken-3 white-text">{{ $row->dieta }}</span>
                                @else
                                —
                                @endif
                            </td>
                            <td>
                                <span class="chip {{ $row->tipo_cadastro === 'automatico' ? 'teal darken-3' : 'grey darken-3' }} white-text" style="font-size:0.75rem">
                                    {{ $row->tipo_cadastro === 'automatico' ? '🤖 Wikipedia' : '✏️ Manual' }}
                                </span>
                            </td>
                            <td class="center-align">
                                <a href="{{ route('admin.dinossauros.editar', $row->id) }}" class="btn-small waves-effect waves-light blue darken-3" title="Editar">
                                    <i class="material-icons">edit</i>
                                </a>
                                <a href="{{ route('admin.dinossauros.excluir', $row->id) }}" class="btn-small waves-effect waves-light red darken-3" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir «{{ $row->nome }}»?');">
                                    <i class="material-icons">delete</i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="center-align grey-text" style="padding: 40px;">
                                <span style="font-size:3rem">🦴</span>
                                <p>Nenhum dinossauro encontrado.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-action center-align" style="border-top:1px solid #333; background: #0c0c0c;">
                <a href="{{ route('home') }}" class="amber-text text-lighten-3"><i class="material-icons tiny">arrow_back</i> Voltar para a Galeria Pública</a>
            </div>
        </div>
    </div>
</div>
@endsection
