<?php

declare(strict_types=1);

function hardwork_mode(): string
{
    $isOneAm = date('H') === '01';
    $isMonday = date('l') === 'Monday';

    return ($isOneAm && $isMonday)
        ? "#ModoHardwork ativado!\n"
        : "Ainda não é hora...\n";
}

function procrastinate(string $task): void
{
    echo $task . "...\n";
    sleep(1);

    echo "Pensando se realmente preciso fazer isso...\n";
    sleep(1);

    echo "Melhor tomar um café primeiro.\n";
}

$tasks = [
    'Corrigir bug crítico',
    'Refatorar código sem motivo',
    'Criar uma função milagrosa que nunca será usada',
    "Fazer commit com mensagem 'ajustes'",
    'Rezar para o deploy não quebrar',
];

echo hardwork_mode();

foreach ($tasks as $task) {
    procrastinate($task);
}

$coffees_taken = 0;

while ($coffees_taken < 3) {
    echo "Bocejando... Melhor pegar mais um café.\n";
    sleep(2);
    $coffees_taken++;
}

echo "Mão tremendo, código ilegível... Hora de reconsiderar as escolhas da vida.\n";
echo "Agora sim, boa noite! (Ou bom dia?)\n";
