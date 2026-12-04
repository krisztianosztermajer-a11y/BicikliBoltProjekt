# PedálPont – kerékpár alkatrész weboldal

## Funkciók
- Nyilvános terméklista kategória- és szöveges keresővel
- Admin belépés
- Alkatrész hozzáadása, szerkesztése és törlése
- Ár, készlet, leírás és termékkép kezelése
- MySQL adatbázis, PDO és előkészített SQL lekérdezések

## Telepítés XAMPP alatt
1. Másold a `bicikli_alkatresz_webshop` mappát a `xampp/htdocs/` könyvtárba.
2. Indítsd el az Apache és MySQL szolgáltatást a XAMPP vezérlőpultban.
3. Nyisd meg a phpMyAdmin felületet: `http://localhost/phpmyadmin`.
4. Importáld a projekt `database.sql` fájlját.
5. Nyisd meg a `config.php` fájlt, és állítsd be a MySQL felhasználónevet/jelszót.
6. Böngészőben: `http://localhost/MindenAmiBicikliAlkatresz/`

## Admin belépés
- Felhasználónév: `admin`
- Jelszó: `admin123`

A `config.php` fájlban az `ADMIN_USER` és `ADMIN_PASS` értékét változtasd meg, mielőtt internetre teszed az oldalt.

## Fontos éles használat előtt
- Állíts be erős admin jelszót, és használj HTTPS-t.
- A PHP-felhasználónak legyen írási joga az `uploads/` mappára. A mappa automatikusan létrejön az első kép feltöltésekor.
- A feltöltött fájlok MIME-típusát ellenőrzi a rendszer, a fájlneveket véletlenszerűen generálja.
- Ez egy termékkatalógus és admin CRUD alap; nincs benne vásárlás, fizetés vagy vásárlói regisztráció.
