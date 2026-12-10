<?php
require 'baza.php';

$firma = 'Szprycha';
$rok = date('Y');
$cennik = $pdo->query('SELECT nazwa, cena FROM uslugi ORDER BY cena')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Szprycha - Pracownia Rowerowa</title>
    <script src="app.js" defer></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <a class="logo" href="#">
            <svg viewBox="0 0 120 64" width="72" height="38" role="img" aria-labelledby="logo-tytul">
                <title id="logo-tytul">Szprycha</title>
                <circle cx="28" cy="42" r="18" fill="none" stroke="#d97706" stroke-width="5"/>
                <circle cx="92" cy="42" r="18" fill="none" stroke="#d97706" stroke-width="5"/>
                <polyline points="28,42 48,14 80,14 92,42" fill="none" stroke="#1e293b" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                <polyline points="48,14 60,42 80,14" fill="none" stroke="#1e293b" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Szprycha</span>
        </a>
        <button class="menu-toggle" aria-expanded="false" aria-label="Menu">☰ Menu</button>
        <nav class="menu">
            <a href="#uslugi">Usługi</a>
            <a href="#cennik">Cennik</a>
            <a href="#kontakt">Kontakt</a>
        </nav>
    </header>

    <main>
        <section id="uslugi">
            <h2>Nasze usługi</h2>
            <div class="cards">
                <article class="card">
                    <h3>Przegląd podstawowy</h3>
                    <p>Sprawdzenie stanu technicznego, regulacja przerzutek i hamulców, smarowanie łańcucha.</p>
                    <p class="card_price">od 120 zł</p>
                </article>
                <article class="card card--highlight">
                    <h3>Przegląd rozszerzony</h3>
                    <p>Kompleksowe mycie, centrowanie kół, regulacja napędu i pełne smarowanie.</p>
                    <p class="card_price">od 250 zł</p>
                </article>
                <article class="card">
                    <h3>Serwis amortyzatora</h3>
                    <p>Czyszczenie, wymiana oleju i uszczelek w widelcach przednich oraz damperach.</p>
                    <p class="card_price">od 180 zł</p>
                </article>
            </div>
        </section>

        <section id="cennik">
            <h2>Cennik szczegółowy</h2>
            <p>
                <label for="max">Maksymalna cena (zł): </label>
                <input type="number" id="max" min="0" step="10" placeholder="np. 150">
            </p>
            <p id="status" role="status"></p>
            <table class="price-table">
                <thead>
                    <tr>
                        <th>Usługa</th>
                        <th class="num">Cena</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cennik as $usluga): ?>
                        <tr>
                            <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
                            <td class="num"><?= (int) $usluga['cena'] ?> zł</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h3>Popularność usług</h3>
            <svg id="wykres" width="500" height="160" role="img" aria-label="Wykres popularności usług"></svg>
        </section>
    </main>

    <footer id="kontakt">
        <p>Pracownia Rowerowa Szprycha</p>
        <p>&copy; <?= $rok ?> <?= $firma ?></p>
        <p>ul. Rowerowa 12, 85-001 Bydgoszcz</p>
        <p>Telefon: <a href="tel:+48500100200">500 100 200</a></p>
        <p>Email: <a href="mailto:serwis@szprycha.pl">serwis@szprycha.pl</a></p>
    </footer>

</body>
</html>