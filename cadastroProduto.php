<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Cadastrar Cliente</title>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Início</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" aria-current="page" href="cardapio.php">Cardápio</a>
                    <a class="nav-link active" aria-current="page" href="#">Feedback</a>
                    <a class="nav-link active" aria-current="page" href="#">Contato</a>

                </div>
            </div>
        </div>
    </nav>

    <nav style="margin-top:5%">
<center><h1>Faça seu pedido! 😋👇🏻</h1></center>
    </nav>

    <center>
        <form action="inserirProduto.php" style="margin-bottom: 50px;">

        <br><br>
        <h4>Nome:</h4>
        <input type="text" name="nome_cliente" id="">

            <h4 style="text-align:left;">Hamburguer:</h4>
            <select class="form-select form-select-lg mb-3" aria-label="Large select example" type="text" name="hamburguer">
                <option value="1">Carne</option>
                <option value="2">Frango</option>
            </select>

            <h4 style="text-align:left;">Acompanhamento:</h4>
            <select class="form-select form-select-lg mb-3" aria-label="Large select example" type="text" name="acompanhamento">
                <option value="1">Batata-Frita</option>
                <option value="2">Orion-Rings</option>
                <option value="3">Frango Frito</option>
                <option value="6">NENHUM</option>
            </select>

            <h4 style="text-align:left;">Bebida:</h4>
            <select class="form-select form-select-lg mb-3" aria-label="Large select example" type="text" name="bebida">
                <option value="1">Coca-Cola</option>
                <option value="2">Pepsi</option>
                <option value="3">Fanta</option>
                <option value="4">Água COM gás</option>
                <option value="5">Água SEM gás</option>
                <option value="6">NENHUM</option>
            </select>

            <br>

            <nav>
                <h4>Alguma Observação?</h4>
                <input type="text" name="descricao" id="">
            </nav>

            <br>

            <button type="submit" class="btn btn-success">
                Cadastrar Produto
            </button>
        </form>
    </center>

</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>

</html>