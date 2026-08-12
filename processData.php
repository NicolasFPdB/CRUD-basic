<?php
    header('Content-Type: application/json; charset=utf-8');
    
// Inclusão do Banco de Dados
    include_once('conection.php');

// Declaração de variáveis
    $name = $_POST["name"] ?? "";
    $email = $_POST["e-mail"] ?? "";
    $cpf = $_POST["CPF"] ?? "";
    $password = $_POST["password"] ?? "";
    $code = $_POST["code"];
    
    if ($code == "cadastro") {

    // Funções de cadastro
    NewUser($name);
    NewEmail($email);
    NewCPF($cpf);
    NewPassword($password);

    // SQL
    $Sql = "SELECT * FROM Users WHERE email = '$email'";
    
    $st = $pdo->prepare($Sql);
    $st->execute();
    
    $users = $st->fetchALL(PDO :: FETCH_ASSOC);

    // Check do usuário
    if (!$users) {
        if ($email == "Inválido!" || $cpf = "CPF deve conter no mínimo 11 caracteres") {
            $message = "E-mail ou CPF inválido!";
            $status = "Naok";
        }
        else {
        $Sql = "INSERT INTO User(nome, email, senha, cpf) ('$name', '$email', '$password', '$cpf');";
        $st = $pdo->prepare($Sql);
        $st->execute();
        }
    } 
    else {
            $message = "Cadastro inválido!";
            $status = "ok";
    }


    // Cadastro do nome
    function NewUser($user) {
        $name = $user;
        if (is_string($name)) {
            $aux = explode(" ", $name);
            $name = $aux[0]." ".end($aux);
            return "Usuário cadastrado";
        } else {
            return "Erro ao cadastrar usuário!";
        }
    }
    
    // Cadastro do email
    function NewEmail($email) {
        if (is_string($email)) {
            $procurador = strpos($email,".com");
            if ($procurador == TRUE) {
                return $email;
            } 
        
            else {
                return "Inválido!";
            }
        } 
        
        else {
            return "Erro ao digitar e-mail";
        }
    }
    
    // Cadastro da senha
    function NewPassword($password) {
        if (strlen($password) < 6) {
                $status = "error";
                $message = "Senha deve conter no mínimo 6 caracteres";
        } else {
                $status = "ok";
                $message = "Cadastrado com sucesso";
        }
    }
    
    // Formatação do cpf
    function NewCPF($nrocpf) {
        preg_replace("/\D/", " ", $nrocpf);

        if (strlen($nrocpf) != 11) {
            return "CPF deve conter no mínimo 11 caracteres";
        }

        else {
            substr($nrocpf, 0, 11);
            return preg_replace( "/(\d{3})(\d{3})(\d{3})(\d{2})/", "$1.$2.$3-$4", $nrocpf);
        }
    }
    }

    else {
    // SQL
    $sql = "SELECT * FROM Users WHERE email = '$email' AND senha = '$password'";
            
    $stmt = $pdo->prepare($sql);

    $stmt->execute();

    $users = $stmt->fetchALL(PDO :: FETCH_ASSOC);
    
    // Checagem do login
    if($users) {
            $message = "Sucesso ao logar!";
            $status = "ok";
    }
    else {
            $message = "Login inválido!";
            $status = "Naok";
    }
    }
    
    // Dados
    $data = array(
        "name" => $name,
        "e-mail" => $email,
        "CPF" => $cpf,
        "password" => $password,
        "status" => $status,
        "message" => $message
    );

    echo json_encode($data);
?>