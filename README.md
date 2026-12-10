# Laravel Posta API kliens

Ez a Laravel alkalmazás kliensoldali felület a `Laravel-Rest-Posta-4` Counties–Cities API-hoz. Az adatokat HTTP kérésekkel kéri le; saját üzleti adatbázist nem használ.

## Beállítás és indítás

1. Állítsd be a `.env` fájlban az API címét:

   ```dotenv
   API_URL=http://127.0.0.1:8000/api
   ```

2. Telepítsd a függőségeket, majd indítsd el a kliens szervert:

   ```bash
   composer install
   npm install
   php artisan key:generate
   npm run build
   php artisan serve
   ```

3. Indítsd el a `Laravel-Rest-Posta-4` API-t a beállított címen. A kliens a `/users/login` végponttal jelentkeztet be, a megyéket és városokat pedig a megfelelő CRUD végpontokon kezeli.

A kliens fájlrendszer-alapú session/cache beállításokat használ, ezért az indulásához nem szükséges saját adatbázist migrálni. A megtekintéshez nem kell bejelentkezni; létrehozáshoz, módosításhoz és törléshez az API felhasználói fiókja szükséges.
