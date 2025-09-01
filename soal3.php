<?php
$pdo = new PDO(
    "mysql:host=127.0.0.1;dbname=test-terakorp;charset=utf8mb4",
    "root",
    "new_password", // TODO : Sesuaikan dengan password local database
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]
);

function likeParam(string $s): string {
    return '%'.addcslashes($s, '\%_').'%';
}

$nama   = isset($_GET['nama'])   ? trim($_GET['nama'])   : '';
$alamat = isset($_GET['alamat']) ? trim($_GET['alamat']) : '';
$hobi   = isset($_GET['hobi'])   ? trim($_GET['hobi'])   : '';

$conds = [];
$binds = [];

if ($nama !== '') {
    $conds[] = 'p.nama LIKE :nama';
    $binds[':nama'] = likeParam($nama);
}
if ($alamat !== '') {
    $conds[] = 'p.alamat LIKE :alamat';
    $binds[':alamat'] = likeParam($alamat);
}
if ($hobi !== '') {
    $conds[] = 'EXISTS (SELECT 1 FROM hobi h2 WHERE h2.person_id=p.id AND h2.hobi LIKE :hobi)';
    $binds[':hobi'] = likeParam($hobi);
}

$where = $conds ? ('WHERE '.implode(' AND ', $conds)) : '';

$sql = "
    SELECT 
        p.id,
        p.nama,
        p.alamat,
        COALESCE(GROUP_CONCAT(DISTINCT h.hobi ORDER BY h.hobi SEPARATOR ', '), '-') AS hobi_list
    FROM person p
    LEFT JOIN hobi h ON h.person_id = p.id
    $where
    GROUP BY p.id, p.nama, p.alamat
    ORDER BY p.id ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($binds);
$rows = $stmt->fetchAll();
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Soal 3 - Listing Person + Hobi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 24px;
        }
        .card {
            border:1px solid #ddd;
            border-radius:8px;
            padding:16px;
            max-width:900px;
        }
        table {
            border-collapse: collapse;
            width:100%;
            margin-top:12px;
        }
        th, td {
            border:1px solid #ddd;
            padding:10px 12px;
            text-align:left;
        }
        th {
            background:#f7f7f7;
        }
        .form-grid {
            display:grid;
            grid-template-columns: 120px 1fr;
            gap:8px 12px;
            align-items:center;
        }
        .btn {
            padding:8px 14px;
            border:1px solid #222;
            background:#fff;
            cursor:pointer;
        }
        .btn:hover {
            background:#f3f3f3;
        }
        .muted {
            color:#666;
            font-size:12px;
        }

    </style>
</head>
<body>

<h2>Soal 3 — Person & Hobi</h2>

<div class="card" style="margin-bottom:16px;">
    <form method="get" action="">
        <div class="form-grid">
            <label>Nama :</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" placeholder="mis. Sentot">
            <label>Alamat :</label>
            <input type="text" name="alamat" value="<?= htmlspecialchars($alamat) ?>" placeholder="mis. Bandung">
            <label>Hobi :</label>
            <input type="text" name="hobi" value="<?= htmlspecialchars($hobi) ?>" placeholder="mis. Futsal">
            <div></div>
            <div>
                <button class="btn" type="submit">SEARCH</button>
                <a class="btn" href="soal3.php">RESET</a>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th style="width:60px;">#</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Hobi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$rows): ?>
            <tr><td colspan="4" style="text-align:center;color:#666;">Tidak ada data</td></tr>
        <?php else: ?>
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= htmlspecialchars($r['nama']) ?></td>
                    <td><?= htmlspecialchars($r['alamat']) ?></td>
                    <td><?= htmlspecialchars($r['hobi_list']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
