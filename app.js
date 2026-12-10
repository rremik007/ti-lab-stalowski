const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

if (przycisk && menu) {
    przycisk.addEventListener('click', function () {
        const otwarte = menu.classList.toggle('menu--open');
        przycisk.setAttribute('aria-expanded', otwarte);
    });
}

const statusInfo = document.querySelector('#status');
const cialoTabeli = document.querySelector('.price-table tbody');
const poleMax = document.querySelector('#max');
const wykres = document.querySelector('#wykres');

function pokazTabele(uslugi) {
    if (!cialoTabeli) return;
    cialoTabeli.innerHTML = '';

    uslugi.forEach(function (usluga) {
        const wiersz = document.createElement('tr');

        const komorkaNazwa = document.createElement('td');
        komorkaNazwa.textContent = usluga.nazwa;

        const komorkaCena = document.createElement('td');
        komorkaCena.className = 'num';
        komorkaCena.textContent = usluga.cena + ' zł';

        wiersz.append(komorkaNazwa, komorkaCena);
        cialoTabeli.append(wiersz);
    });
}

function rysujWykres(uslugi) {
    if (!wykres) return;
    wykres.innerHTML = '';

    const SVG_NS = 'http://www.w3.org/2000/svg';
    const najwieksza = Math.max(1, ...uslugi.map(function (u) { return u.popularnosc; }));
    wykres.setAttribute('height', Math.max(40, uslugi.length * 40));

    uslugi.forEach(function (usluga, i) {
        const y = i * 40;

        const etykieta = document.createElementNS(SVG_NS, 'text');
        etykieta.setAttribute('x', 0);
        etykieta.setAttribute('y', y + 20);
        etykieta.setAttribute('fill', '#1e293b');
        etykieta.textContent = usluga.nazwa;

        const pasek = document.createElementNS(SVG_NS, 'rect');
        pasek.setAttribute('x', 180);
        pasek.setAttribute('y', y);
        const dlugosc = (usluga.popularnosc / najwieksza) * 260;
        pasek.setAttribute('width', dlugosc);
        pasek.setAttribute('height', 28);
        pasek.setAttribute('rx', 4);
        pasek.setAttribute('fill', '#d97706');

        const wartosc = document.createElementNS(SVG_NS, 'text');
        wartosc.setAttribute('x', 180 + dlugosc + 8);
        wartosc.setAttribute('y', y + 20);
        wartosc.setAttribute('fill', '#1e293b');
        wartosc.textContent = usluga.popularnosc;

        wykres.append(etykieta, pasek, wartosc);
    });
}

async function wczytajUslugi(max = '') {
    try {
        const adres = max === ''
            ? 'api.php'
            : 'api.php?max=' + encodeURIComponent(max);

        const odpowiedz = await fetch(adres);
        if (!odpowiedz.ok) throw new Error('HTTP ' + odpowiedz.status);
        const uslugi = await odpowiedz.json();

        pokazTabele(uslugi);
        rysujWykres(uslugi);
        if (statusInfo) statusInfo.textContent = '';
    } catch (blad) {
        if (statusInfo) statusInfo.textContent = 'Nie udało się wczytać cennika.';
    }
}

if (poleMax) {
    let opoznienie;
    poleMax.addEventListener('input', function () {
        clearTimeout(opoznienie);
        opoznienie = setTimeout(function () {
            wczytajUslugi(poleMax.value.trim());
        }, 300);
    });
}

wczytajUslugi();