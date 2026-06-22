# PetCare - Evidencija kućnih ljubimaca

PetCare je projekt čija je svrha napraviti aplikaciju koja će držati evidenciju o kućnim ljubimcima, njihovi medicinski zapisi (uključujući preglede, kontrole, cijepljenja...). 
Sekundarna svrha aplikacije je da možemo imati podsjetnike za nadolazeće preglede. 
Aplikacija je napravljena u svrhu zadovoljavanja uvjeta predmeta "Napredni razvoj web aplikacija".

## Postavljanje projekta

Projekt se sastoji od nekoliko glavnih komponenti. Osnovna podjela je na Frontend sloj (prezentacijski sloj koji se prilagođava korisniku), Backend sloj (sloj koji služi da dohvaćanje podataka kao i upravljanje autorizaijom i autentikaciju), kao i pomoćni sloj (dodatni alati koji služe za pokretanje projekta i dodatne funkcionalnosti).

### Frontend sloj 

Frontend sloj se sastoji od Vue.js aplikacije u kombinaciji sa Fetch API-em za kombinaciju sa Backend-om. Budući da u opisu projekta nije određeno koju tehnologiju moramo koristiti, odabran je Vue.js zbog lakše implementacije, prednosti pri sigurnosti (bolja XSS zaštita kao i upravljanje CSRF i JWT tokenima) kao i mnogo dodatnih funkcionalnosti koje mogu olakšati razvoj aplikacije. 

Odabrana verzija je Vue 3 osposobljena na portu 5173.

### Backend sloj 

Backend sloj predstavlja Laravel aplikacija koja služi za dohvat podataka iz baze. Također služi za autentikaciju korisnika kao i upravljanje autorizacijom korisnika za određivanje kojim podacima pojedini korisnik može pristupiti. 

Autentikacija korisnika se obavlja pomoću JWT tokena koji se generiraju na Backend sloju. JWT tokeni će se slati nazad u obliku cookie-sa te slati automatski. Zbog toga je potrebna dodatna zaštita pomoću CSRF tokena (objašnjeno kasnije).

Odabrana verzija Laravela je Laravel 10. Backend sloj je osposobljen kao API koji je osposobljen na portu 8000.

### Pomoćni sloj

Pomoćni sloj služi za osposobljavanje samog projekta i pomoćnih tehnologija i alata koji mogu pomoći pri razvoju, testiranju ili korištenju aplikacije. 

Primarni alat pomoćnog sloja je Laragon. Laragon je alat sličan WAMP ili XAMPP-u koji služi za omogućavanje pokretanje baze podataka lokalno na računalu. Preko njega pokrećemo SQL relacijsku bazu podataka u kojoj ćemo pohranjivati korisnike i njihove podatke.

Pri testiranju rada aplikacije je također znatan utjecaj imao alat Postman. To je alat koji služi za testiranje slanja HTTP zahtjeva i analizu odgovora. Korišten je za testiranje API-ja Backenda te optimizaciju sustava.

## Sigurnost sustava

Velik fokus ovog projekta je bio na pravljenju sigurnog sustava. Bitno je napraviti aplikaciju koja je sigurna pri obrađivanju, pohranjivanju i pristupanju podacima. U cilju poboljšanja sigurnosti aplikacije je uključeno nekoliko stavki koji su bili i traženi u sklopu projekta: 

- Prepared statements za sve upite (izbjegava se pisanje direktnih SQL naredbi zbog veće kontrole nad pristupom nad bazom)
- XSS zaštita (podaci koje unosi korisnik se dodatno obrađuju te prikazuju isključivo kao tekst da se spriječi manipulacija vrstom pohrane podataka)
- Autorizacija (osposobljena pomoću JWT tokena koji se spremaju kao cookie te se šalju pri svakom zahtjevu) - korisnici pristupaju samo svojim podacima, "admin" korisnici mogu vidjeti sve korisnike i izdvojene njihove podatke
- CSRF zaštita (Cross-site Request Forgery, zaštita protiv izvođenja neželjenih akcija kroz browser) - budući da sam JWT nije siguran ako se šalje automatski, kombiniran je sa CSRF zaštitom za sve POST, PUT i DELETE zahtjeve zbog dodatne sigurnosti (također se prenosi putem cookie-sa)
- Validacija podataka (validacija datuma rođenja, datuma sljedećeg termina, ENUM podataka...)

## Upute za pokretanje

Za pokretanje projekta, potrebno je prvo preuzeti cijel projekt lokalno. Također je potrebno imati neophodne zavisnosti (Node.js, PHP, MySQL, Laragon). 

Za pokretanje baze, potrebno je pokrenuti Laragon. Na Laragonovom sučelju moramo pokrenuti bazu podataka da bi joj mogli pristupati iz naše aplikacije. 

Za pokretanje Frontend-a aplikacije, potrebno je otvoriti folder "Frontend" u terminalu. Zatim trebamo unijeti naredbu "npm install" za instaliranje svih dependencies-a te zatim "npm run dev" za pokretanje Frontend-a na portu 5173.

za pokretanje Backend-a aplikacije, potrebno je otvoriti folder "Backend" u terminalu. Zatim trebamo unijeti naredbu "composer install" za instaliranje svih dependencies-a te zatim "php artisan serve" za pokretanje Backend-a na portu 8000. Također je potrebno podesiti .env datoteku svojim pristupnim podacima bazi podataka.

Zatim možemo otvoriti adresu "http://localhost:5173" u pregledniku za pristup aplikaciji

## API dokumentacija

Kao što je prije spomenuto, Backend je odrađen u obliku API-a kojem pristupamo preko ruta, gdje svaka započima sa 'http://localhost:8000/api/' + naziv rute.
Postoji nekoliko API pristupnih ruta kojima korisnici mogu pristupiti, podjeljeni na 4 grupe.  

### 1. Autentikacija
- 'POST /auth/login'
    Login korisnika, zahtjeva body (email i password)
- 'POST /auth/register'
    Registracija korisnika, zahtjeva body (email, password, confirm_password, ime, uloga)
- 'GET /auth/user'
    Dohvaćanje podataka o korisniku
- 'POST /logout'
    Log out za korisnike

### 2. Pets
- 'GET /pets'
    Dohvaća sve zabilježene ljubimce trenutnog korisnika
- 'GET /pets/{id}'
    Dohvaća podatke jednog specifičnog ljubimca ako pripada tom korisniku
- 'POST /pets'
    Kreira novog ljubimca za tog korisnika, zahtjeva body (ime, vrsta, pasmina, datumodjenja, spol)
- 'PUT /pets/{id}'
    Ažurira podatke ljubimca, zahtjeva isti body kao i POST
- 'DELETE /pets/{id}'
    Briše ljubimca ako pripada korisniku

### 3. Health Records
- 'GET /pets/{id}/health-records'
    Vraća sve zapise za jednog ljubimca
- 'POST /pets/{id}/health-records'
    Kreira novi zapis za određenog ljubimca, zahtjeva body (tip, opis, datum, sljedeci_datum)
- 'GET /health-records/upcoming'
    Vraća sve zapise kojima je sljedeci_datum unutar idućih 30 dana
- 'GET /healthrecord/{id}'
    Dobavlja jedan zapis po id-u
- 'PUT /healthrecord/{id}'
    Ažurira zapis, zahtjeva body (isti kao i POST)
- 'DELETE /healthrecord/{id}'
    Briše specifičan zapis

### 4. Admin (samo za korisnike uloge 'admin')
- 'GET /auth/admin/index'
    Vraća sve zabilježene korisnike
- 'GET /pets/admin/{id}'
    Vraća sve ljubimce određenog korisnika
- 'GET /admin/upcoming/{id}'
    Vraća sve zapise sa sljedeci_datum unutar 30 dana za jednog korisnika