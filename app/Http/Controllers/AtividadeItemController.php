<?php

namespace App\Http\Controllers;
use App\Models\AtividadeItem;
use Illuminate\Http\Request;

class AtividadeItemController extends Controller
{
    public function create(Atividade $atividade)
    {
        return view('atividade_iten', compact('atividade'));
    }

    public function store(Request $request, Atividade $atividade)
    {
        $data = $request->validate([
            'conteudo' => 'required|string|max:255',
            'palavra' => 'nullable|string|max:255',
            'imagem' => 'nullable|image|max:2048',
            'audio' => 'nullable|mimes:mp3,wav|max:10240',
            'ordem' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('vogais', 'public');
        }

        if ($request->hasFile('audio')) {
            $data['audio'] = $request->file('audio')->store('vogais', 'public');
        }

        $atividade->itens()->create($data);

        return redirect()->route('atividades.show', $atividade->id)->with('success', 'Item adicionado com sucesso!');
    }
}
