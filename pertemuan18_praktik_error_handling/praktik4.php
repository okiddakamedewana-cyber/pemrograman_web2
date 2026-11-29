<?php
// Praktik 4: Mengatasi undefined variable dan undefined index
$a = 10;

if ($a > 0) {
    echo "Nilai A positif";
}

echo "<br>";

if (isset($_GET["test"])) {
    echo "Nilai GET: " . htmlspecialchars($_GET["test"]);
} else {
    echo "Parameter test belum tersedia";
}
?>
