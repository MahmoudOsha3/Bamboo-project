# Carafity — Laravel Blade (copy into a Laravel 11 project)

1. Copy these folders/files over your project, keeping paths:
   app/, bootstrap/app.php (merge the SetLocale line), routes/web.php (merge), lang/, resources/views/, public/assets/
2. Make sure config/app.php has 'locale' => 'en' and sessions are enabled (default).
3. `php artisan serve` -> http://localhost:8000
   - Language switch: /lang/ar  |  /lang/en
   - Theme: toggle button in header (saved in localStorage)
4. Replace public/assets/img/* with your original high-res images (same file names).
5. Replace HomeService::getHomeData() with real data (Eloquent) when ready.

## Admin UI preview

- `/admin/login` is a visual draft; authentication and admin permissions are not connected.
- `/admin/dashboard`, `/admin/categories`, `/admin/products`, `/admin/orders`, `/admin/shipping`, `/admin/payments`, `/admin/roles`, `/admin/settings`, and `/admin/admins` are preview pages.
- Category and product forms support create, update, and delete interactions in the current browser session only. Changes are not stored and reset on reload.
- Shipping starts with illustrative Egyptian governorate rates in EGP; create, update, and delete actions are preview-only and reset on reload.
- Roles and permission assignments are illustrative UI only; role edits do not create user accounts or enforce access control.
- Site settings include bilingual branding and homepage cover previews; uploaded images and text changes are preview-only and are not persisted.
- Admin management shows illustrative team accounts with bilingual names, roles, status, and last activity. Create, update, and delete actions are preview-only; they do not create accounts, set passwords, or send invitations.
- Product names are entered separately in Arabic and English.
- Category, product, order, shipping, payment, and role tables use client-side pagination over preview data. Orders, shipping rates, payment transactions, role assignments, and site settings are illustrative only; checkout, payment processing, authentication, and access control are not enabled.
