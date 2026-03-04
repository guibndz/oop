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
}
    
    public function excluirTarefa() {
        echo "Tarefa excluída com sucesso!\n";
    }


}

$tarefas = [];

function main (){
echo "====== | Menu | ======\n";

echo " Digite a opção desejada:\n
1 - Cadastrar tarefa\n
2 - Listar tarefas\n
3 - Buscar tarefa\n
4 - Editar tarefa\n
5 - Excluir tarefa\n
6 - Tasks Prontas\n
0 - Sair\n";

$option = readline("Opção: ");

switch ($option) {
    case 1:
        cadastrarTarefa();
        break;
    case 2:
        listarTarefas();
        break;
    case 3:
        buscarTarefa();
        break;
    case 4:
        editarTarefa();
        break;
    case 5:
        excluirTarefa(); 
        break;
    case 6:
        tasksProntas();
        break;
    case 0:
        echo "Saindo...\n";
        exit;
    default:
        echo "Opção inválida. Tente novamente.\n";
        main();
}
}

main();


function cadastrarTarefa() {
    echo "====== | Cadastrar Tarefa | ======\n";
    
    global $tarefas;
    $id = rand(1, 100);
    $descricao = readline("Descrição: ");
    $prioridade = readline("Prioridade (1-5): ");
    $status = readline("Status (s/n): ");
    
    $tarefas [] = new Task($id, $descricao, $prioridade, $status);

    echo "Tarefa cadastrada com sucesso!\n";

    echo "====== | Menu | ======\n";
    echo " Digite a opção desejada:\n
    1 - Voltar ao menu\n
    0 - Sair\n";

    $option = readline("Opção: ");
    switch ($option) {
        case 1:
            main();
            break;
        case 0:
            echo "Saindo...\n";
            exit;
        default:
            echo "Opção inválida. Voltando ao menu...\n";
            main();
    }
}


function listarTarefas() {
    echo "====== | Listar Tarefas | ======\n";
    
    global $tarefas;

    foreach ($tarefas as $tarefa) {
        $tarefa->listarTarefas();
        echo "-------------------\n";
    }

    echo "====== | Menu | ======\n";
    echo " Digite a opção desejada:\n
    1 - Voltar ao menu\n
    0 - Sair\n";

    $option = readline("Opção: ");
    switch ($option) {
        case 1:
            main();
            break;
        case 0:
            echo "Saindo...\n";
            exit;
        default:
            echo "Opção inválida. Voltando ao menu...\n";
            main();
    }
}

function buscarTarefa() {
    echo "====== | Buscar Tarefa | ======\n";
    
    global $tarefas;
    $id = readline("Digite o ID ou descrição da tarefa: ");
    $encontrada = false;
    
    foreach ($tarefas as $tarefa) {
        if ($tarefa->id == $id || strtolower(trim($tarefa->descricao)) == strtolower(trim($id))) {
            $tarefa->listarTarefas();
            echo "-------------------\n";
            $encontrada = true;
        }
    }

    if (!$encontrada) {
        echo "Tarefa não encontrada.\n";
    }
 
    echo "====== | Menu | ======\n";
    echo " Digite a opção desejada:\n
    1 - Voltar ao menu\n
    0 - Sair\n";

    $option = readline("Opção: ");
    switch ($option) {
        case 1:
            main();
            break;
        case 0:
            echo "Saindo...\n";
            exit;
        default:
            echo "Opção inválida. Voltando ao menu...\n";
            main();
    }
}

function editarTarefa(){
    echo "====== | Editar Tarefa | ======\n";
    
    global $tarefas;
    $id = readline("Digite o ID da tarefa a ser editada: ");
    $encontrada = false;

    foreach ($tarefas as $tarefa) {
        if ($tarefa->id == $id) {
            $descricao = readline("Nova descrição: ");
            $prioridade = readline("Nova prioridade (1-5): ");
            $status = readline("Novo status (s/n): ");
            $tarefa->editarTarefa($descricao, $prioridade, $status);
            $encontrada = true;
            break;
        }
    }

    if (!$encontrada) {
        echo "Tarefa não encontrada.\n";
    }

    echo "====== | Menu | ======\n";
    echo " Digite a opção desejada:\n
    1 - Voltar ao menu\n
    0 - Sair\n";

    $option = readline("Opção: ");
    switch ($option) {
        case 1:
            main();
            break;
        case 0:
            echo "Saindo...\n";
            exit;
        default:
            echo "Opção inválida. Voltando ao menu...\n";
            main();
    }
}

function excluirTarefa(){
    echo "====== | Excluir Tarefa | ======\n";
    
    global $tarefas;
    $id = readline("Digite o ID da tarefa a ser excluída: ");
    $encontrada = false;
    
    foreach ($tarefas as $index => $tarefa) {
        if ($tarefa->id == $id) {
            $tarefa->excluirTarefa();
            unset($tarefas[$index]);
            $encontrada = true;
            break;
        }
    }

    if (!$encontrada) {
        echo "Tarefa não encontrada.\n";
    }

    echo "====== | Menu | ======\n";
    echo " Digite a opção desejada:\n
    1 - Voltar ao menu\n
    0 - Sair\n";

    $option = readline("Opção: ");
   switch ($option) {
        case 1:
            main();
            break;
        case 0:
            echo "Saindo...\n";
            exit;
        default:
            echo "Opção inválida. Voltando ao menu...\n";
            main();
    }
}

function tasksProntas(){
    echo "====== | Tasks Prontas | ======\n";
    
    global $tarefas;
    $encontrada = false;

    foreach ($tarefas as $tarefa) {
        if (strtolower(trim($tarefa->status)) == 's') {
            $tarefa->listarTarefas();
            echo "-------------------\n";
            $encontrada = true;
        }
    }

    if (!$encontrada) {
        echo "Nenhuma task pronta encontrada.\n";
    }

    echo "====== | Menu | ======\n";
    echo " Digite a opção desejada:\n
    1 - Voltar ao menu\n
    0 - Sair\n";

    $option = readline("Opção: ");
   switch ($option) {
        case 1:
            main();
            break;
        case 0:
            echo "Saindo...\n";
            exit;
        default:
            echo "Opção inválida. Voltando ao menu...\n";
            main();
    }
}