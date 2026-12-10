<?php
require 'auth.php';
require 'baza.php';

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akcja = $_POST['akcja'] ?? '';

    if ($akcja === 'dodaj') {
        $nazwa = trim($_POST['nazwa'] ?? '');
        $cena = (int) ($_POST['cena'] ?? 0);

        if ($nazwa !== '' && $cena > 0) {
            $z = $pdo->prepare('INSERT INTO uslugi (nazwa, cena) VALUES (:nazwa, :cena)');
            $z->execute([
                'nazwa' => $nazwa,
                'cena' => $cena,
            ]);
            header('Location: admin.php?ok=dodano');
            exit;
        }
    }

    if ($akcja === 'usun') {
        $z = $pdo->prepare('DELETE FROM uslugi WHERE id = :id');
        $z->execute(['id' => (int) ($_POST['id'] ?? 0)]);
        header('Location: admin.php?ok=usunieto');
        exit;
    }
}

$uslugi = $pdo->query('SELECT id, nazwa, cena FROM uslugi ORDER BY nazwa')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf']) ?>">
    <title>Panel admina — Szprycha</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand">Szprycha — Panel CMS</span>
            <div class="d-flex align-items-center gap-3 text-white">
                <span>Zalogowany: <strong><?= htmlspecialchars($_SESSION['uzytkownik']) ?></strong></span>
                <a href="index.php" class="btn btn-sm btn-outline-light">Front</a>
                <a href="wyloguj.php" class="btn btn-sm btn-warning">Wyloguj</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div id="komunikat" role="status">
            <?php if (($_GET['ok'] ?? '') === 'dodano'): ?>
                <div class="alert alert-success">Usługa dodana.</div>
            <?php elseif (($_GET['ok'] ?? '') === 'usunieto'): ?>
                <div class="alert alert-warning">Usługa usunięta.</div>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Aktualny cennik</h2>
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Usługa</th>
                                    <th>Cena</th>
                                    <th class="text-end">Akcja</th>
                                </tr>
                            </thead>
                            <tbody id="lista-uslug">
                                <?php foreach ($uslugi as $usluga): ?>
                                    <tr data-id="<?= (int) $usluga['id'] ?>">
                                        <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
                                        <td><?= (int) $usluga['cena'] ?> zł</td>
                                        <td class="text-end">
                                            <form method="post" class="d-inline form-usun">
                                                <input type="hidden" name="akcja" value="usun">
                                                <input type="hidden" name="id" value="<?= (int) $usluga['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Usuń</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Dodaj usługę</h2>
                        <form method="post" id="formularz-dodaj">
                            <input type="hidden" name="akcja" value="dodaj">
                            <div class="mb-3">
                                <label for="nazwa" class="form-label">Nazwa usługi</label>
                                <input id="nazwa" name="nazwa" class="form-control" required maxlength="100">
                            </div>
                            <div class="mb-3">
                                <label for="cena" class="form-label">Cena (zł)</label>
                                <input id="cena" name="cena" type="number" min="1" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Dodaj</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const listaUslug = document.querySelector('#lista-uslug');
        const formularzDodaj = document.querySelector('#formularz-dodaj');
        const komunikat = document.querySelector('#komunikat');

        function pokazAlert(tresc, typ = 'success') {
            komunikat.innerHTML = '';
            const box = document.createElement('div');
            box.className = 'alert alert-' + typ;
            box.textContent = tresc;
            komunikat.append(box);
        }

        function utworzWierszUslugi(usluga) {
            const tr = document.createElement('tr');
            tr.dataset.id = usluga.id;

            const tdNazwa = document.createElement('td');
            tdNazwa.textContent = usluga.nazwa;

            const tdCena = document.createElement('td');
            tdCena.textContent = usluga.cena + ' zł';

            const tdAkcja = document.createElement('td');
            tdAkcja.className = 'text-end';

            const przyciskUsun = document.createElement('button');
            przyciskUsun.type = 'button';
            przyciskUsun.className = 'btn btn-sm btn-outline-danger';
            przyciskUsun.textContent = 'Usuń';
            przyciskUsun.addEventListener('click', function () {
                usunUsluge(usluga.id, tr);
            });

            tdAkcja.append(przyciskUsun);
            tr.append(tdNazwa, tdCena, tdAkcja);
            return tr;
        }

        async function usunUsluge(id, wiersz) {
            try {
                const odpowiedz = await fetch('api.php?id=' + encodeURIComponent(id), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-Token': csrfToken
                    }
                });
                const wynik = await odpowiedz.json();
                if (!odpowiedz.ok) {
                    throw new Error(wynik.blad || 'Błąd podczas usuwania.');
                }
                wiersz.remove();
                pokazAlert('Usługa została usunięta.', 'warning');
            } catch (blad) {
                pokazAlert(blad.message, 'danger');
            }
        }

        listaUslug.querySelectorAll('tr').forEach(function (wiersz) {
            const form = wiersz.querySelector('.form-usun');
            const id = wiersz.dataset.id;
            if (form && id) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    usunUsluge(id, wiersz);
                });
            }
        });

        formularzDodaj.addEventListener('submit', async function (e) {
            e.preventDefault();
            const poleNazwa = formularzDodaj.querySelector('#nazwa');
            const poleCena = formularzDodaj.querySelector('#cena');

            try {
                const odpowiedz = await fetch('api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': csrfToken
                    },
                    body: JSON.stringify({
                        nazwa: poleNazwa.value.trim(),
                        cena: Number(poleCena.value)
                    })
                });
                const wynik = await odpowiedz.json();
                if (!odpowiedz.ok) {
                    throw new Error(wynik.blad || 'Nie udało się dodać usługi.');
                }

                listaUslug.append(utworzWierszUslugi(wynik));
                formularzDodaj.reset();
                pokazAlert('Usługa została dodana.', 'success');
            } catch (blad) {
                pokazAlert(blad.message, 'danger');
            }
        });
    </script>
</body>
</html>