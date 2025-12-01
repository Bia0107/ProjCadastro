<?php
require_once("conexao.php");
$nome = $_POST["nomecad"];
$dataNasc = $_POST["nasc"];
$genero = $_POST["genero"];
$estCivil =  $_POST["est-civil"];
$dataCad = date('Y-m-d');
$sql ="insert into tbCadastroAluno(NomeAluno, Sexo, EstadoCivil, DataNasc, DataCad)
                values(:NomeAluno, :Sexo, :EstadoCivil, :DataNasc, :DataCad)"; // O $ INDICA QUE É UMA VÁRIAVEL

$comando = $con -> prepare($sql);
$comando -> bindParam(":NomeAluno",$nome);
$comando -> bindParam(":Sexo",$genero);
$comando -> bindParam(":EstadoCivil",$estCivil);
$comando -> bindParam(":DataNasc",$dataNasc);
$comando -> bindParam(":DataCad",$dataCad);

try {
    $comando -> execute();
    echo "Dados Gravados Com Sucesso";
} 
catch (PDOexception $erro) {
    echo "Ocorreu um erro ao tentar gravar os Dados" .$erro -> getMessage();
} 
?>