<?php
ini_set('display_errors', '0');
session_start();
require 'baza.php';

header('Content-Type: application/json; charset=utf-8');

function odpowiedz(int $kod, array $dane): void {
    http_response_code($kod);
    echo json_encode($dane, JSON_UNESCAPED_UNICODE);
    exit;
}

function sprawdzAutoryzacje(): void {
    if (empty($_SESSION['uzytkownik'])) {
        odpowiedz(401, ['blad' => 'Brak autoryzacji. Zaloguj się ponownie.']);
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        odpowiedz(403, ['blad' => 'Nieprawidłowy token CSRF.']);
    }
}

$metoda = $_SERVER['REQUEST_METHOD'];

if ($metoda === 'GET') {
    if (isset($_GET['max']) && trim($_GET['max']) !== '') {
        $max = filter_var($_GET['max'], FILTER_VALIDATE_INT);
        if ($max === false || $max < 0) {
            odpowiedz(400, ['blad' => 'Nieprawidłowa maksymalna cena.']);
        }
        $z = $pdo->prepare('SELECT id, nazwa, cena, popularnosc FROM uslugi WHERE cena <= ? ORDER BY cena');
        $z->execute([$max]);
        $uslugi = $z->fetchAll();
    } else {
        $uslugi = $pdo->query('SELECT id, nazwa, cena, popularnosc FROM uslugi ORDER BY cena')->fetchAll();
    }
    odpowiedz(200, $uslugi);
}

if ($metoda === 'POST') {
    sprawdzAutoryzacje();

    $dane = json_decode(file_get_contents('php://input'), true);
    $nazwa = trim($dane['nazwa'] ?? '');
    $cena = filter_var($dane['cena'] ?? null, FILTER_VALIDATE_INT);

    if ($nazwa === '' || strlen($nazwa) > 200 || $cena === false || $cena <= 0) {
        odpowiedz(400, ['blad' => 'Podaj poprawną nazwę (1–100 znaków) oraz cenę większą od 0.']);
    }

    $z = $pdo->prepare('INSERT INTO uslugi (nazwa, cena) VALUES (?, ?)');
    $z->execute([$nazwa, $cena]);
    $id = (int) $pdo->lastInsertId();

    odpowiedz(201, [
        'id' => $id,
        'nazwa' => $nazwa,
        'cena' => $cena,
    ]);
}

if ($metoda === 'DELETE') {
    sprawdzAutoryzacje();

    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id === false || $id <= 0) {
        odpowiedz(400, ['blad' => 'Nieprawidłowe ID usługi.']);
    }

    $z = $pdo->prepare('DELETE FROM uslugi WHERE id = ?');
    $z->execute([$id]);

    if ($z->rowCount() === 0) {
        odpowiedz(404, ['blad' => 'Nie znaleziono usługi o podanym ID.']);
    }

    odpowiedz(200, ['ok' => true, 'id' => $id]);
}

header('Allow: GET, POST, DELETE');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);