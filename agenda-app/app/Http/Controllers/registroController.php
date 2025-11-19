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
    
    public function editar($id){
        $dado = registroModel::findOrFail($id);
        return view('paginas.editar', compact('dado'));
    }//fim do editar

    public function atualizar(Request $request, $id){
        registroModel::where('id',$id)->update($request->all());
        return redirect('/consultar');
    }//fim do atualizar

    public function excluir(Request $request, $id){
        registroModel::where('id',$id)->delete($request->all());
        return redirect('/consultar');
    }

}//fim da classe
