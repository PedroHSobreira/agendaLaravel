<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\registroModel;

class registroController extends Controller
{
    public function paginaInicial(){
        return view('paginas.index');
    }//fim da paginaInicial

    public function cad(){
        return view('paginas.cadastrar');
    }//fim do metodo que direciona para a pagina cadastrar

    public function inserir(Request $request){
        $data = $request->input('dataEvento');//coletando a data
        $descricao = $request->input('descricao');//coletando a descricao
        //chamar a model = vai inserir os dados no banco
        $model = new registroModel();
        $model->dataEvento = $data;
        $model->descricao  = $descricao;
        //Efetivar a inserçao no banco
        $model->save();
        //Depois de cadastrar permanece na pagina vazia ou vai para outra pagina
        return redirect('/cadastrar');
    }//fim do metodo inserir
    
    public function consultar(){
        $ids = registroModel::all();
        return view('paginas.consultar', compact('ids'));
    }//fim do consuktar




}//fim da classe
