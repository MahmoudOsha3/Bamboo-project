# Carafity — Laravel Blade (copy into a Laravel 11 project)

1. Copy these folders/files over your project, keeping paths:
   app/, bootstrap/app.php (merge the SetLocale line), routes/web.php (merge), lang/, resources/views/, public/assets/
2. Make sure config/app.php has 'locale' => 'en' and sessions are enabled (default).
3. `php artisan serve` -> http://localhost:8000
   - Language switch: /lang/ar  |  /lang/en
   - Theme: toggle button in header (saved in localStorage)
4. Replace public/assets/img/* with your original high-res images (same file names).
5. Replace HomeService::getHomeData() with real data (Eloquent) when ready.
