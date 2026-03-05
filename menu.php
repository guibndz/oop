<?php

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
