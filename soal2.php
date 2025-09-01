<?php
$step = isset($_POST['step']) ? (int)$_POST['step'] : 1;

$nama = isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '';
$umur = isset($_POST['umur']) ? htmlspecialchars($_POST['umur']) : '';
$hobi = isset($_POST['hobi']) ? htmlspecialchars($_POST['hobi']) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Soal 2 - Form Multi Step</title>
</head>
<body style="font-family: Arial; margin: 40px;">

<?php if ($step === 1): ?>
    <form method="post" action="">
        <label>Nama Anda:</label>
        <input type="text" name="nama" required>
        <input type="hidden" name="step" value="2">
        <br><br>
        <button type="submit">SUBMIT</button>
    </form>

<?php elseif ($step === 2): ?>
    <form method="post" action="">
        <label>Umur Anda:</label>
        <input type="number" name="umur" required>
        <input type="hidden" name="nama" value="<?= $nama ?>">
        <input type="hidden" name="step" value="3">
        <br><br>
        <button type="submit">SUBMIT</button>
    </form>

<?php elseif ($step === 3): ?>
    <form method="post" action="">
        <label>Hobi Anda:</label>
        <input type="text" name="hobi" required>
        <input type="hidden" name="nama" value="<?= $nama ?>">
        <input type="hidden" name="umur" value="<?= $umur ?>">
        <input type="hidden" name="step" value="4">
        <br><br>
        <button type="submit">SUBMIT</button>
    </form>

<?php elseif ($step === 4): ?>
    <h3>Data Anda:</h3>
    <p><strong>Nama:</strong> <?= $nama ?></p>
    <p><strong>Umur:</strong> <?= $umur ?></p>
    <p><strong>Hobi:</strong> <?= $hobi ?></p>
    <br>
    <a href="soal2.php">Input Ulang</a>
<?php endif; ?>

</body>
</html>
