// JavaScript - Formulário de Cadastro
$(document).ready(function () {
    $("#Formulario_cadastro").submit(function (e) {
        e.preventDefault();

        var dados = $(this).serialize();
        $.ajax({
            url: "cadastro.php",
            type: "POST",
            data: dados,
            dataType: "json",
            success: function (response) {
                if (response.status === "ok") {
                    window.location.href = "home.php";
                } else {
                    console.log("Sucesso errado");
                }

            },
            error: function () {
                console.log("ERROR!");
            }
        });
    })
});

// JavaScript - Formulário de Login
$(document).ready(function () {
    $("#Formulario_login").submit(function (e) {
        e.preventDefault();

        var dados = $(this).serialize();

        $.ajax({
            url: "login.php",
            type: "POST",
            data: dados,
            dataType: "json",
            success: function (response) {
                if (response.status === "ok") {
                    window.location.href = "home.php";
                } else {
                    document.body.innerHTML('<div id="response" style="color: red;">Sucesso no erro!</div>');
                }
                
            },
            error: function () {
                document.body.innerHTML('<div id="response" style="color: red;">Erro!</div>');
            }
        });
    })
});