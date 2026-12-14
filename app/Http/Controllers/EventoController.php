<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
// use Illuminate\Support\Facades\DB;
use App\Models\Evento;
use App\Models\Tipo;

class EventoController extends Controller
{
    public function index(Request $request): View 
    {
        $tipo = $request->query('tipo');
        $disponibilidade = $request->query('disponibilidade');

        $eventos = Evento::query()
            ->when($tipo, fn ($consulta) => $consulta->whereRelation('tipo', 'slug', $tipo))
            ->when($disponibilidade === 'Esgotados',
                fn($consulta) => $consulta->whereColumn('inscritos', '>=', 'vagas'))
            ->when($disponibilidade === 'Disponíveis',
                fn($consulta) => $consulta->whereColumn('inscritos', '<', 'vagas'))
            ->orderby('data')
            ->get();
        // $eventos = config('eventos');
        // $tipo = request('tipo');
        // $disponibilidade = request('disponibilidade');

        // if($tipo) {
        //     $eventos = array_filter($eventos, 
        //         fn ($evento) => $evento['tipo'] === $tipo);
        // }

        // if($disponibilidade === 'Esgotados') {
        //     $eventos = array_filter($eventos, 
        //         fn ($evento) => $evento['inscritos'] >= $evento['vagas']
        //     );
        // } elseif ($disponibilidade === 'Disponíveis') {
        //     $eventos = array_filter($eventos,
        //         fn($evento) => $evento['inscritos'] < $evento['vagas']
        //     );
        // }

        return view('eventos.index', [
            'eventos' => $eventos,
            'tipo' => $tipo,
            'disponibilidade' => $disponibilidade,
            'tipos' => Tipo::orderBy('nome')->get(),
        ]);
    }
    public function proximos(): view
    {
        $eventos = Evento::query()
            ->where('data', '>=', now()->toDateString())
            ->orderBy('data')
            ->get();
        // $eventos = config('eventos');
        // $hoje = date('Y-m-d');

        // $eventos = array_filter(
        //     $eventos,
        //     fn($evento) => $evento['data'] >= $hoje
        // );

        // usort(
        //     $eventos,
        //     fn($a, $b) => $a['data'] <=> $b['data']
        // );

        return view('eventos.index', [
            'eventos' => $eventos,
            'tipo' => null,
            'disponibilidade' => null,
            'tipos' => Tipo::orderBy('nome')->get(),
        ]);
    }
    /**
     * Mostrar a forma para criar um novo recurso.
     */
    public function create()
    {
        return view('eventos.create', [
            'evento' => new Evento(),
            'tipos' => Tipo::orderBy('nome')->get(),
        ]);
    }
    /**
     * Armazenar um novo recurso criado no armazenamento.
     */
    public function store(Request $request): RedirectResponse
    {
        // dd($request->all());
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'tipo_id' => ['required', 'exists:tipos,id'],
            'data' => ['required', 'date', 'after_or_equal:today'],
            'local' => ['required', 'string', 'max:100'],
            'vagas' => ['required', 'integer', 'min:1', 'max:500'],
            'descricao' => ['required', 'string', 'max:2000']
        ]);

        $evento = Evento::create($dados);

        return redirect()->route('eventos.show', $evento)
            ->with('sucesso', 'Evento criado.');
    }
    /**
     * Mostrar um recurso específico.
     */
    public function show(Evento $evento): View
    {
        // $evento = $this->procurar($id);
        // $evento = Evento::find($id);

        // if($evento === null) {
        //     abort(404);
        // }

        return view('eventos.show', ['evento' => $evento]);
    }

    // private function procurar(int $id): ?array
    // {
    //     foreach (config('eventos') as $evento) {
    //         if($evento['id'] === $id) {
    //             return $evento;
    //         }
    //     }

    //     return null;
    // }

    public function porTipo(string $tipo): View 
    {
        // // Obtém os eventos definidos em config/eventos.php
        // $eventos = config('eventos');

        // // Reune os tipos existentes para validar o parâmetro recebido no URL
        // $tipos = array_column($eventos, 'tipo');

        // // Se o tipo não existir, apresentar um 404
        // if (!in_array($tipo, $tipos)) {
        //     abort(404);
        // }

        // // Mostrar apenas os eventos do tipo pedido
        // $eventos = array_filter(
        //     $eventos,
        //     fn ($evento) => $evento['tipo'] === $tipo
        // );

        $eventos = Evento::query()
            ->whereRelation('tipo', 'slug', $tipo)
            ->orderby('data')
            ->get();
        
        // Se não houver eventos deste, o tipo não existe: 404
        if($eventos->isEmpty()) {
            abort(404);
        }  

        return view('eventos.index', [
            'eventos' => $eventos,
            'tipo' => $tipo,
            'disponibilidade' => null,
            'tipos' => Tipo::orderBy('nome')->get(),
        ]);
    }
    /**
     * Mostrar a forma para editar um recurso específico.
     */
    public function edit(string $id)
    {
        //
    }
    /**
     * Atualizar o recurso específico no armazenamento.
     */
    public function update(Request $request, string $id)
    {
        //
    }
    /**
     * Remover o recurso específico no armazenamento.
     */
    public function destroy(string $id)
    {
        //
    }
}
