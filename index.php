<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cálculo de Frete</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

.container {
    width: 400px;
    margin: 50px auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
}

input, select {
    width: 100%;
    padding: 8px;
    margin: 8px 0;
}

button {
    width: 100%;
    padding: 10px;
    background: #333;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background: #555;
}
</style>

</head>
<body>

<div class="container">
    <h2>Calcular Frete</h2>

    <form action="processa.php" method="POST">
        <label>Nome</label>
        <input type="text" name="nome" required>

        <label>Valor da Compra</label>
        <input type="number" name="valor" step="0.01" required>

        <label>Peso (kg)</label>
        <input type="number" name="peso" step="0.1" required>

        <label>Distância (km)</label>
        <input type="number" name="distancia" required>

        <label>Tipo do Produto</label>
        <select name="produto">
            <option value="normal">Normal</option>
            <option value="fragil">Frágil</option>
        </select>

        <label>Tipo de Entrega</label>
        <select name="entrega">
            <option value="economica">Econômica</option>
            <option value="normal">Normal</option>
            <option value="expressa">Expressa</option>
            <option value="retirada">Retirada</option>
        </select>

        <button type="submit">Calcular</button>
    </form>
</div>

</body>
</html>