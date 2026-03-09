<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora renanzinho lindo</title>
</head>
<body>
    <form method="$_POST">
        <input name="n1" type="number" placeholder="Digite o primeiro número: " >
        <input name="n2" type="number" placeholder="Digite o segundo número: " >
        <button type="submit" name="soma">+</button>
        <button type="submit" name="subtracao">-</button>
        <button type="submit" name="divisao">÷</button>
        <button type="submit" name="multiplicacao">×</button>
    </form>
</body>
</html>

<?php 

class calculadora{
    public $n1;
    public $n2;
    public $operacao;

    function operacao($n1, $n2 ,$operacao){
        $this->$n1 = $n1;
        $this->$n2 = $n2;
    }
}

