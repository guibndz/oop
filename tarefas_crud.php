<?php

$tarefas = [];

function cadastrarTarefa() {
    echo "====== | Cadastrar Tarefa | ======\n";
    
    global $tarefas;
    $id = rand(1, 100);
    $descricao = readline("Descrição: ");
    $prioridade = readline("Prioridade (1-5): ");
    $status = readline("Status (s/n): ");
    
    $tarefas [] = new Task($id, $descricao, $prioridade, $status);

    echo "Tarefa cadastrada com sucesso!\n";
    echo "-------------------\n";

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
    $input = trim(readline("Digite o ID ou descrição da tarefa: "));
    $encontrada = false;

    $isNumericSearch = is_numeric($input);
    $searchId = $isNumericSearch ? (int) $input : null;
    $searchDesc = strtolower($input);
    
    foreach ($tarefas as $tarefa) {
        if (
            ($isNumericSearch && $tarefa->id === $searchId) ||
            (!$isNumericSearch && strtolower(trim($tarefa->descricao)) === $searchDesc)
        ) {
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
    $id = readline("Digite o ID ou descrição da tarefa a ser editada: ");
    $encontrada = false;

    foreach ($tarefas as $tarefa) {
        if ($tarefa->id == $id || strtolower(trim($tarefa->descricao)) == strtolower(trim($id))) {
            $novaDescricao = readline("Nova descrição: ");
            if (!empty($novaDescricao)) {
                $descricao = $novaDescricao;
            } else {
                $descricao = $tarefa->descricao;
            }
            $novaPrioridade = readline("Nova prioridade (1-5): ");
            if (!empty($novaPrioridade)) {
                $prioridade = $novaPrioridade;
            } else {
                $prioridade = $tarefa->prioridade;
            }
            $novoStatus = readline("Novo status (s/n): ");
            if (!empty($novoStatus)) {
                $status = $novoStatus;
            } else {
                $status = $tarefa->status;
            }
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
    $id = readline("Digite o ID ou descrição da tarefa a ser excluída: ");
    $encontrada = false;
    
    foreach ($tarefas as $index => $tarefa) {
        if ($tarefa->id == $id || strtolower(trim($tarefa->descricao)) == strtolower(trim($id))) {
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
