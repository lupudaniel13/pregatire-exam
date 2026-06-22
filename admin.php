<?php
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

$conexiune = mysqli_connect("localhost", "root", "", "pregatire_examen");
if (!$conexiune) die("Eroare conectare: " . mysqli_connect_error());

$mesaj = "";

// DELETE
if (isset($_GET['sterge'])) {
    $id = (int) $_GET['sterge'];
    mysqli_query($conexiune, "DELETE FROM produs WHERE id = $id");
    header("Location: admin.php?mesaj=sters");
    exit;
}

// ADD sau EDIT (submit form)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nume      = mysqli_real_escape_string($conexiune, $_POST['nume']);
    $descriere = mysqli_real_escape_string($conexiune, $_POST['descriere']);
    $imagine   = mysqli_real_escape_string($conexiune, $_POST['imagine']);
    $pret      = (float) $_POST['pret'];

    if (!empty($_POST['id'])) {
        $id = (int) $_POST['id'];
        $ok = mysqli_query($conexiune, "UPDATE produs SET nume='$nume', descriere='$descriere', imagine='$imagine', pret=$pret WHERE id=$id");
        if (!$ok) die("Eroare UPDATE: " . mysqli_error($conexiune));
        header("Location: admin.php?mesaj=actualizat");
    } else {
        $ok = mysqli_query($conexiune, "INSERT INTO produs (nume, descriere, imagine, pret) VALUES ('$nume', '$descriere', '$imagine', $pret)");
        if (!$ok) die("Eroare INSERT: " . mysqli_error($conexiune));
        header("Location: admin.php?mesaj=adaugat");
    }
    exit;
}

// Editare - incarca datele produsului
$produs_edit = null;
if (isset($_GET['editeaza'])) {
    $id = (int) $_GET['editeaza'];
    $res = mysqli_query($conexiune, "SELECT * FROM produs WHERE id = $id");
    $produs_edit = mysqli_fetch_assoc($res);
}

$produse = mysqli_query($conexiune, "SELECT * FROM produs ORDER BY id DESC");

$mesaje = [
    'adaugat'    => ['text' => 'Produs adaugat cu succes!',    'tip' => 'success'],
    'actualizat' => ['text' => 'Produs actualizat cu succes!', 'tip' => 'success'],
    'sters'      => ['text' => 'Produs sters cu succes!',      'tip' => 'danger'],
];
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Produse</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { font-family: Arial, sans-serif; background: #f4f4f4; color: #333; }

        header {
            background: #2c3e50;
            color: white;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a { color: #aed6f1; text-decoration: none; font-size: 14px; }
        header a:hover { color: white; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .alert.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert.danger  { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 24px;
            margin-bottom: 30px;
        }

        .card h2 { margin-bottom: 20px; font-size: 20px; color: #2c3e50; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .form-grup { display: flex; flex-direction: column; gap: 6px; }
        .form-grup.full { grid-column: 1 / -1; }

        label { font-size: 13px; font-weight: bold; color: #555; }

        input, textarea {
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            width: 100%;
            transition: border-color 0.2s;
        }

        input:focus, textarea:focus { outline: none; border-color: #2980b9; }

        textarea { resize: vertical; min-height: 80px; }

        .btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn-primary { background: #2980b9; color: white; }
        .btn-primary:hover { background: #1f618d; }
        .btn-secondary { background: #95a5a6; color: white; }
        .btn-secondary:hover { background: #7f8c8d; }
        .btn-edit { background: #f39c12; color: white; }
        .btn-edit:hover { background: #d68910; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-delete:hover { background: #c0392b; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }

        .form-actiuni { margin-top: 16px; display: flex; gap: 10px; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f8f9fa; font-weight: bold; color: #555; }
        tr:hover td { background: #fafafa; }

        .img-preview { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; }

        .actiuni { display: flex; gap: 8px; }

        @media (max-width: 700px) {
            .form-grid { grid-template-columns: 1fr; }
            table, thead, tbody, th, td, tr { display: block; }
            th { display: none; }
            td { border: none; padding: 6px 0; }
            td::before { font-weight: bold; content: attr(data-label) ": "; }
            .actiuni { justify-content: flex-start; }
        }
    </style>
</head>
<body>

<header>
    <span style="font-size:18px; font-weight:bold;">Admin - Produse</span>
    <a href="index.php">← Inapoi la site</a>
</header>

<div class="container">

    <?php if (isset($_GET['mesaj']) && isset($mesaje[$_GET['mesaj']])): ?>
        <div class="alert <?= $mesaje[$_GET['mesaj']]['tip'] ?>">
            <?= $mesaje[$_GET['mesaj']]['text'] ?>
        </div>
    <?php endif; ?>

    <!-- Formular adaugare / editare -->
    <div class="card">
        <h2><?= $produs_edit ? 'Editeaza produs' : 'Adauga produs nou' ?></h2>
        <form method="POST" action="admin.php">
            <?php if ($produs_edit): ?>
                <input type="hidden" name="id" value="<?= $produs_edit['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-grup">
                    <label for="nume">Nume produs</label>
                    <input type="text" id="nume" name="nume" required
                           value="<?= $produs_edit ? htmlspecialchars($produs_edit['nume']) : '' ?>">
                </div>

                <div class="form-grup">
                    <label for="pret">Pret (lei)</label>
                    <input type="number" id="pret" name="pret" step="0.01" min="0" required
                           value="<?= $produs_edit ? $produs_edit['pret'] : '' ?>">
                </div>

                <div class="form-grup full">
                    <label for="descriere">Descriere</label>
                    <textarea id="descriere" name="descriere" required><?= $produs_edit ? htmlspecialchars($produs_edit['descriere']) : '' ?></textarea>
                </div>

                <div class="form-grup full">
                    <label for="imagine">Cale imagine (ex: images/produs.jpg)</label>
                    <input type="text" id="imagine" name="imagine" required
                           value="<?= $produs_edit ? htmlspecialchars($produs_edit['imagine']) : '' ?>">
                </div>
            </div>

            <div class="form-actiuni">
                <button type="submit" class="btn btn-primary">
                    <?= $produs_edit ? 'Salveaza modificarile' : 'Adauga produs' ?>
                </button>
                <?php if ($produs_edit): ?>
                    <a href="admin.php" class="btn btn-secondary">Anuleaza</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Tabel produse -->
    <div class="card">
        <h2>Toate produsele</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Imagine</th>
                    <th>Nume</th>
                    <th>Descriere</th>
                    <th>Pret</th>
                    <th>Actiuni</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($p = mysqli_fetch_assoc($produse)): ?>
                <tr>
                    <td data-label="ID"><?= $p['id'] ?></td>
                    <td data-label="Imagine">
                        <img src="<?= htmlspecialchars($p['imagine']) ?>" alt="produs" class="img-preview"
                             onerror="this.onerror=null; this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2260%22 height=%2260%22><rect width=%2260%22 height=%2260%22 fill=%22%23eee%22/><text x=%2250%%22 y=%2250%%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23aaa%22 font-size=%2210%22>N/A</text></svg>'">
                    </td>
                    <td data-label="Nume"><?= htmlspecialchars($p['nume']) ?></td>
                    <td data-label="Descriere"><?= htmlspecialchars($p['descriere']) ?></td>
                    <td data-label="Pret"><strong><?= $p['pret'] ?> lei</strong></td>
                    <td data-label="Actiuni">
                        <div class="actiuni">
                            <a href="admin.php?editeaza=<?= $p['id'] ?>" class="btn btn-edit btn-sm">Editeaza</a>
                            <a href="admin.php?sterge=<?= $p['id'] ?>"
                               class="btn btn-delete btn-sm"
                               onclick="return confirm('Esti sigur ca vrei sa stergi acest produs?')">Sterge</a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
