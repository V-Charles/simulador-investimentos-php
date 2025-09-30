<?php

$capitalInicial = $_POST['capital-inicial'];
$jurosAnual = $_POST['juros-anual'];
$tempoInvestido = $_POST['tempo-investido'];
$montanteFinal = $capitalInicial;

echo "<h2>Resultado do investimento</h2>";
echo "Capital inicial: R$ " . number_format($capitalInicial, 2, ',', '.') . "<br>";
echo "Juros anual: $jurosAnual% <br>";
echo "Tempo: $tempoInvestido anos <br>";
echo "<h2>Evolução do Investimento</h2>";
echo "<table border='1'>";
echo "<tr><th>Ano</th><th>Saldo(R$)</th></tr>";

$ano = 1;
while ($ano <= $tempoInvestido){
    $montanteFinal = $capitalInicial * (1 + $jurosAnual / 100)**$ano;
    echo "<tr><td>$ano</td><td>" . number_format($montanteFinal, 2, ',', '.')."<td></tr>";
    $ano++;
}
echo "</table>";
echo "Montante final: R$ " . number_format($montanteFinal, 2, ',', '.');
echo "<br><a href='index.html'>Voltar</a>";

?>