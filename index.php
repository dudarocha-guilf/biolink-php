<?php

 // --- DADOS DO PERFIL (PREENCHA COM SEUS DADOS) ---
 $nome = "Maria Eduarda Rocha";

 $bio = "17 anos, vida social péssima, e mal humorada";
 $imagem = "dudacgpt.png"; // Pegue o link da SUA foto.
 $links = [
"Instagram" => "https://instagram.com/maria.kjka",
"WhatsApp" => "https://wa.me/(17)99651-2350",
"Meu Jogo Favorito" => "https://www.roblox.com/pt",
"Música do Momento" => "https://www.youtube.com/watch?v=O5HQ1sZseKg"
];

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

            <div class="area-contato">
                <a href="contato.php" class="btn-msg">📧 Mandar Mensagem</a
>           </div>

            <?php

                foreach ($links as $texto => $url) {
                    $classe_extra ="";
                // DESAFIO: Se o texto for "WhatsApp" (ou outro que você queira), mude a variável $classe_extra para "destaque". Escreva o IF aqui:
                
                 if ($texto == "Instagram")
                    $classe_extra = "destaque";

                    // O PHP constrói o botão HTML
                echo "<a href='$url' class='btn $classe_extra' target='_blank'>$texto</a>";

                }

            ?>
        </div>
    </div>

 </body>

 </html>
