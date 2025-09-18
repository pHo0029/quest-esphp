 <?php
    $usuario ="admin";
    $senha =1234;
    if($usuario == "admin" && $senha == 1234){
        echo "Bem-vindo, admin";   
    }else if($usuario == "admin" && $senha !== 1234){
        echo "Senha Incorreta";
    }else if($usuario !== "admin"){
        echo "Acesso negado";
    }
    ?>