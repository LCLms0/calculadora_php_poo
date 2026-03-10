<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora renanzinho lindo</title>
</head>
<body>
    <h1>Calculadora</h1>
    <form method="POST">
        <input name="n1" type="number" placeholder="Digite o primeiro número: " ><br><br>
        <input name="n2" type="number" placeholder="Digite o segundo número: " ><br><br>
        <button type="submit" name="soma">+</button>
        <button type="submit" name="subtracao">-</button>
        <button type="submit" name="divisao">÷</button>
        <button type="submit" name="multiplicacao">×</button>
    </form>
</body>
</html>

<?php 

class Calculadora{
    public $n1;
    public $n2;
    public $operacao;

    public function soma(){
        return $this->n1 + $this->n2;
    }  
     public function subtracao(){
        return $this->n1 - $this->n2;
    } 
     public function divisao(){
        return $this->n1 / $this->n2;
    }   
     public function multiplicacao(){
        return $this->n1 * $this->n2;
    }  
}
if(isset($_POST['n1']) && isset($_POST['n2'])){
    
$calc = new Calculadora();
$calc->n1 = $_POST['n1'];
$calc->n2 = $_POST['n2'];

if(isset($_POST['soma'])){
    $resultado = $calc->soma();
}
elseif(isset($_POST['subtracao'])){
    $resultado = $calc->subtracao();
}
elseif(isset($_POST['divisao'])){
    $resultado = $calc->divisao();
}
elseif(isset($_POST['multiplicacao'])){
    $resultado = $calc->multiplicacao();
}

echo "<h2>Resultado: $resultado</h2>";
}
?>

