# Spletni herbarij

Spletna aplikacija, ki poveže skupnostni priročnik o rastlinah z osebnim vrtom. Ta različica prinaša priročnik z dvajsetimi rastlinami, iskanje in filtre ter stran rastline.

## Zagon

```bash
docker compose up --build
```

Aplikacija teče na <http://localhost:8080>. Ob prvem zagonu se izvedejo migracije in vnese se 20 rastlin.

Vrata se spremenijo z okoljsko spremenljivko: `WEB_PORT=9000 docker compose up --build`.

## Zgradba

```
app/            modeli, krmilniki, enumi, pomožni razredi
bootstrap/      zagon aplikacije
config/         nastavitve
database/       migracije, sejalniki in podatki o rastlinah (JSON)
docker/         nginx in vstopna skripta
public/         vstopna točka, slogi, fotografije
resources/      Blade predloge in CSS
routes/         poti
tests/          testi
```

Vsebina priročnika je v `database/data/plants.json`, fotografije pa v `public/images/plants/`. Za vsako fotografijo sta v `database/data/photos.json` zapisana avtor in licenca.

## Podatki

```bash
php artisan db:seed --class=PlantSeeder   # ponovni vnos rastlin
```

## Testi

```bash
php artisan test
```

## Objava

Objavlja se s potiskom na vejo `main`. Cevovod v `.github/workflows/deploy.yml` teče na strežniku, kjer je nameščen samostojni tekač: prenese kodo, zgradi slike in požene sklad.

Vrata okolja se nastavijo v nastavitvah repozitorija (`Settings → Variables → WEB_PORT`), ne v kodi.
