<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Admin panel setup

The admin panel uses Laravel's MySQL connection (PDO MySQL). Create a MySQL
database, then set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and
`DB_PASSWORD` in `.env`. Run the migrations:

```bash
php artisan migrate
```

Set `ADMIN_PASSWORD` in `.env`, then create the initial admin
(`super admin`, `admin@gmail.com`). If configuration was cached, first run
`php artisan config:clear`:

```bash
php artisan db:seed --class=AdminSeeder
```

Use a unique password of at least eight characters. The seeder does not
overwrite an existing admin with the same email. Remove `ADMIN_PASSWORD` from
`.env` after seeding, and run `php artisan config:clear` if configuration was
cached. Start the application with `php artisan serve` and open `/admin/login`.
Admins can update their profile and password from the panel.

The **Categories** page manages categories and subcategories in the same
table. Their statuses are independent. Deleting a category soft-deletes only
that record; its subcategories remain available and show the deleted parent.
Searching for a category also includes its subcategories; searching for a
subcategory alone shows only matching records.
The category listing index includes status and supports non-deleted records and
parent selection; substring name searches can still require scanning records.

The **Sliders** page manages multiple slides with text and an
image (up to 5 MB; SVG is not supported). Run `php artisan storage:link` to
make uploaded images publicly accessible. Removing a slide soft-deletes its
record and retains its image; replacing an image removes the previous file.
Each slide requires an active main category. If its category later becomes
inactive, deleted, or a subcategory, choose another category when editing it.
Upgrading removes previously saved slider button URLs.

The **Products** page manages products in an active main category and an
active subcategory. Each product requires a unique SKU, at least one
specification, option, pricing tier, and image. Pricing tier values are
entered as text, including custom quotes and savings labels. Images may be up
to 5 MB each; SVG is not supported. Deleting a product soft-deletes the
record and retains its images, and its SKU remains reserved. Removed images
are deleted after a successful edit. If a category or subcategory becomes
unavailable, select an active replacement when editing the product. Add and
edit products on their dedicated pages, accessible from the product list.

The **Our Customers** page under Settings manages the client cards displayed
at `/customers`. Client images may be JPG, PNG or WebP up to 5 MB and are
stored on the public disk; run `php artisan storage:link` to serve them. To add
the supplied illustrative sample cards for a local preview, run
`php artisan db:seed --class=ClientSeeder`. The seeder only adds samples when
the clients table is empty; replace them with verified customer information
before publishing.

The **Careers** page under Settings manages the role labels, job titles and
descriptions displayed at `/careers`. Applicants can apply only for currently
listed openings; removing a role also prevents new applications for it.

## Customer frontend

The customer Livewire site is available at `/`; its routes are in
`routes/customer.php`. Run `php artisan migrate` and
`php artisan storage:link` during deployment. The catalog and slides show only
products and slides with active, non-deleted categories; products also require
an active, non-deleted subcategory.

The Services menu shows active main categories and their active subcategories;
choosing a subcategory filters the catalog. The home slider advances every five
seconds and includes manual controls. Autoplay and typing animation are off
initially when the visitor prefers reduced motion.

Contact messages, quote requests and career applications are saved in
`customer_enquiries`. There are currently no admin screens or email
notifications for these submissions. Attachments are stored on the private
local disk under `storage/app/private/customer-enquiries`, not public storage.
Quote attachments accept PDF, PNG and JPG; resumes accept PDF, DOC and DOCX.
Both are limited to 5 MB. Quote items are kept in the visitor's session and
saved as snapshots with the request. Unavailable items must be removed before
submitting.

The supplied service examples, prices, quantities, customer profiles and
business figures are illustrative; replace them with verified content before
publishing. Career openings are managed from the admin Settings menu. As in the
supplied prototype, the customer pages load Tailwind CSS from its CDN and
require an internet connection for styling.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
