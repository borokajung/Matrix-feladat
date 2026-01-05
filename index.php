<?php
require 'Matrix.php';

$nev = "Jung Boroka";
$osztaly = "12.P";
$m = new Matrix();

function tablazatKirajzolas($adatok, $stats, $kellKekJeloles = false) {
    echo "<table>";
    foreach ($adatok as $sor) {
        echo "<tr>";
        foreach ($sor as $szam) {
            $class = "";
            if ($szam == $stats['min']) {
                $class = "min";
            } elseif ($szam == $stats['max']) {
                $class = "max";
            } elseif ($kellKekJeloles && $szam == $stats['mode']) {
                $class = "gyakori";
            } elseif ($szam % 2 == 0) {
                $class = "paros";
            }
            if (Matrix::isPrime($szam)) {
                $class .= " prim";
            }

            echo "<td class='$class'>$szam</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Mátrix Beadandó</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>PHP Mátrix Kezelés</h1>


    <div class="feladat-doboz">
        <h2>1. Feladat: Sorfolytonos</h2>
        <?php
            $mat1 = $m->generalSima();
            $stat1 = $m->getStatistinak($mat1);
            tablazatKirajzolas($mat1, $stat1, false);
        ?>
        <p>Számok összege: <b><?= $stat1['sum'] ?></b></p>
        <p>Hárommal oszthatóak összege: <b><?= $stat1['div3'] ?></b></p>
        <footer>Készítette: <?= $nev ?> (<?= $osztaly ?>)</footer>
    </div>

    <div class="feladat-doboz">
        <h2>2. Feladat: Véletlen számok</h2>
        <?php
            $mat2 = $m->generalVeletlen();
            $stat2 = $m->getStatistinak($mat2);
            tablazatKirajzolas($mat2, $stat2, true); 
        ?>
        <p>Számok összege: <b><?= $stat2['sum'] ?></b></p>
        <p>Hárommal oszthatóak összege: <b><?= $stat2['div3'] ?></b></p>
        <p>Leggyakoribb szám: <b style="color:blue"><?= $stat2['mode'] ?></b> (<?= $stat2['mode_count'] ?> db)</p>
        <p>Hiányzó számok: <small><?= $stat2['missing'] ?: "Nincs hiányzó" ?></small></p>
        <p>2. legnagyobb: <b><?= $stat2['sec_max'] ?></b>, 2. legkisebb: <b><?= $stat2['sec_min'] ?></b></p>
        <p>Prímszámok száma: <b><?= $stat2['prim_db'] ?></b></p>
        <footer>Készítette: <?= $nev ?> (<?= $osztaly ?>)</footer>
    </div>

    <div class="feladat-doboz">
        <h2>3. Feladat: Egyedi számok + Extra táblázat</h2>
        <?php
            $mat3 = $m->generalEgyedi();
            $stat3 = $m->getStatistinak($mat3);
            tablazatKirajzolas($mat3, $stat3, true);
        ?>
        <p>Hárommal oszthatóak összege: <b><?= $stat3['div3'] ?></b></p>
        <p>2. legnagyobb: <b><?= $stat3['sec_max'] ?></b>, 2. legkisebb: <b><?= $stat3['sec_min'] ?></b></p>
        <p>Prímszámok száma: <b><?= $stat3['prim_db'] ?></b></p>

        <hr>
        <h3>Soronkénti statisztika</h3>
        <table class="extra-table">
            <tr>
                <th>Sor</th><th>Min</th><th>Max</th><th>Összeg</th><th>Prímek összege</th>
            </tr>
            <?php foreach($mat3 as $index => $sor): 
                $sorOsszeg = array_sum($sor);
                $sorMin = min($sor);
                $sorMax = max($sor);
                $primOsszeg = 0;
                foreach($sor as $szam) {
                    if(Matrix::isPrime($szam)) $primOsszeg += $szam;
                }
            ?>
            <tr>
                <td><?= $index + 1 ?>. sor</td>
                <td><?= $sorMin ?></td>
                <td><?= $sorMax ?></td>
                <td><?= $sorOsszeg ?></td>
                <td><?= $primOsszeg ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <footer>Készítette: <?= $nev ?> (<?= $osztaly ?>)</footer>
    </div>

</body>
</html>
