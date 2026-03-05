<?php

class Task {
    public $id;
    public $descricao;
    public $prioridade;
    public $status;

    public function __construct($id, $descricao, $prioridade, $status) {
        $this->id = $id;
        $this->descricao = $descricao;
        $this->prioridade = $prioridade;
        $this->status = $status;
    }

    public function listarTarefas(){
        echo "ID: {$this->id}\n";
        echo "Descrição: {$this->descricao}\n";
        echo "Prioridade: {$this->prioridade}\n";
        echo "Status: {$this->status}\n";
    }

    public function buscarTarefa($id) {
        if ($this->id == $id) {
            $this->listarTarefas();
        } else {
            echo "Tarefa não encontrada.\n";
        }
    }

    public function editarTarefa($descricao, $prioridade, $status) {
        $this->descricao = $descricao;
        $this->prioridade = $prioridade;
        $this->status = $status;
        echo "Tarefa editada com sucesso!\n";
        echo "-------------------\n";
    }
    
    public function excluirTarefa() {
        echo "Tarefa excluída com sucesso!\n";
        echo "-------------------\n";
    }
}
