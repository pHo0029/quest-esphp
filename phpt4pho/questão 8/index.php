  <?php
    $alunos =[
        "Pedro Oliveira" => 10,
        "David" => 5,
        "Bruno"=> 8,
    ];
    foreach ($alunos as $nome => $nota){
        echo "Aluno: $nome - Nota: $nota<br>";
    }
    ?>