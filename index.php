<?php
$conexiune = mysqli_connect("localhost", "root", "", "pregatire_examen");
if (!$conexiune) die("Eroare conectare: " . mysqli_connect_error());

$rezultat = mysqli_query($conexiune, "SELECT * FROM produs");
if (!$rezultat) die("Eroare SQL: " . mysqli_error($conexiune));
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pregatire examen</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }


        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .lista-produse {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .produs {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .produs:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }

        .produs img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .produs h2 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .produs p {
            font-size: 14px;
            color: #666;
            margin-bottom: 12px;
        }

        .pret {
            font-size: 22px;
            font-weight: bold;
            color: #e74c3c;
        }

        @media (max-width: 900px) {
            .lista-produse { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 560px) {
            .lista-produse { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>


<div class="container">
<div class="lista-produse">
<?php while ($rand = mysqli_fetch_assoc($rezultat)): ?>
    <div class="produs">
        <img src="<?= $rand['imagine'] ?>" alt="produs">
        <h2><?= $rand['nume'] ?></h2>
        <p><?= $rand['descriere'] ?></p>
        <p class="pret"><?= $rand['pret'] ?> lei</p>
    </div>
<?php endwhile; ?>
</div>
</div>

</body>
</html>
