# Kožarska radnja

Veb aplikacija za poručivanje kožnih proizvoda po meri. Kupac bira proizvod, vrstu i boju kože i unosi dimenzije, a sistem računa potrošnju kože i cenu i proverava zalihe. Majstor prihvata ili odbija porudžbine i vodi ih kroz izradu do preuzimanja.

Projekat iz predmeta Uvod u softversko inženjerstvo, 2026/2027.

## Potrebni alati

| Alat | Verzija |
|---|---|
| PHP | 8.0 ili noviji |
| Composer | 2.x |
| MySQL ili MariaDB | XAMPP |
| Node.js i npm | 18 ili noviji |
| Git | bilo koja novija |

Laravel 9.52 se instalira preko Composera. Tačne verzije zavisnosti su zaključane u `composer.lock` i `package-lock.json`.

## Preuzimanje projekta

```bash
git clone https://github.com/Jovancelik6522it/kozarska-radnja.git
cd kozarska-radnja
```

## Instaliranje zavisnosti

```bash
composer install
npm install
```

## Konfigurisanje aplikacije

```bash
cp .env.example .env
php artisan key:generate
```

Na Windowsu, umesto `cp`, koristi `copy .env.example .env`.

U `.env` proveri podešavanja baze:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kozarska_laravel
DB_USERNAME=root
DB_PASSWORD=
```

## Priprema baze podataka

1. Pokreni **Apache** i **MySQL** u XAMPP Control Panelu.
2. U phpMyAdminu (`http://localhost/phpmyadmin`) napravi bazu `kozarska_laravel`, kolacija `utf8mb4_unicode_ci`.
3. Napravi tabele i unesi početne podatke:

```bash
php artisan migrate --seed
```

Početni podaci: 3 kategorije, 3 proizvoda, 3 vrste kože, probni kupac i jedna porudžbina.

## Priprema frontend resursa

```bash
npm run build
```

## Pokretanje i zaustavljanje

```bash
php artisan serve
```

Aplikacija je dostupna na `http://127.0.0.1:8000`. Zaustavlja se sa `Ctrl + C` u terminalu.

## Demonstracioni korisnici

| Uloga | E-mail | Lozinka |
|---|---|---|
| Kupac | kupac@example.com | password |

## REST API

Resurs proizvoda, JSON odgovori, bez autentifikacije u lokalnom okruženju:

| Metoda | Ruta | Opis |
|---|---|---|
| GET | `/api/product` | lista svih proizvoda |
| GET | `/api/product/{id}` | jedan proizvod |
| POST | `/api/product` | dodavanje proizvoda |
| PUT/PATCH | `/api/product/{id}` | izmena proizvoda |
| DELETE | `/api/product/{id}` | brisanje proizvoda |

Primer:

```bash
curl -H "Accept: application/json" http://127.0.0.1:8000/api/product
```

## Automatizovani testovi

Testovi koriste posebnu bazu `kozarska_testing`, podešenu u `phpunit.xml`. Pre prvog pokretanja napravi je u phpMyAdminu.

Svi testovi:

```bash
php artisan test
```

Jedan test:

```bash
php artisan test --filter=test_kupac_moze_da_poruci_proizvod_po_meri
```

Provera stila koda:

```bash
vendor/bin/pint --test
```

GitHub Actions automatski pokreće testove i Pint pri svakom push-u i pull requestu, na svim granama.

## Licenca

Projekat je objavljen pod MIT licencom. Pogledaj fajl [LICENSE](LICENSE).