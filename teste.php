<?php

// --- DADOS DO PERFIL ---
$nome = "Maria Eduarda Rocha";
$bio = "17 anos, vida social péssima, e mal humorada";
$imagem = "dudacgpt.png"; // Foto
$links = [
    "Instagram" => "https://instagram.com/maria.kjka",
    "WhatsApp" => "https://wa.me/5517996512350",
    "Meu Jogo Favorito" => "https://www.roblox.com/pt",
    "Música do Momento" => "https://www.youtube.com/watch?v=O5HQ1sZseKg"
];

// Escolha aqui qual é o link VIP:
$linkVIP = "Instagram";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BioLink de <?php echo $nome; ?></title>

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <img src="<?php echo $imagem; ?>" alt="Foto de Perfil" class="avatar">
        <h1><?php echo $nome; ?></h1>
        <p><?php echo $bio; ?></p>

        <div class="lista-links">

            <?php
                foreach ($links as $texto => $url) {

                    // Se o texto do link atual for igual ao VIP → aplica destaque
                    if ($texto === $linkVIP) {
                        $classe_extra = "destaque";
                    } else {
                        $classe_extra = "";
                    }

                    echo "<a href='$url' class='btn $classe_extra' target='_blank'>$texto</a>";
                }
            ?>

        </div>
    </div>
</body>

</html>