<?php
$jml = isset($_GET['jml']) ? (int)$_GET['jml'] : 0;

if ($jml <= 0) {
    echo "<h3 style='color:red;'>Error: Parameter 'jml' tidak ditemukan atau tidak valid.</h3>";
    echo "<p>Contoh penggunaan: <code>?jml=4</code></p>";
    return;
}

echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse:collapse;'>";
for ($a = $jml; $a > 0; $a--) {
    $total = ($a * ($a + 1)) / 2;

    echo "<tr><td colspan='" . $jml . "' style='background:#f8f9fa; font-weight:bold;'>TOTAL: $total</td></tr>\n";

    echo "<tr>";
    for ($b = $a; $b > 0; $b--) {
        echo "<td style='text-align:center;'>$b</td>";
    }
    echo "</tr>\n";
}
echo "</table>";
?>
