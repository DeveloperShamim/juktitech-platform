# File record

A running record of files created and modified in each phase.

## Phase 2: UI/UX design (2026-11-12)

Base: fresh Laravel 13.42 skeleton (`composer create-project laravel/laravel`), PHP 8.3.

### Created

| File | Purpose |
| --- | --- |
| `config/site.php` | Temporary site identity (name, demo URL, contact, social). Moves to the `settings` table in Phase 3 |
| `app/Support/DemoContent.php` | Editable demo content mirroring the planned tables. Replaced by Eloquent in Phase 4 |
| `app/Http/Controllers/Site/HomeController.php` | Homepage |
| `app/Http/Controllers/Site/ProductController.php` | Product listing (search + category filter) and details |
| `app/Http/Controllers/Site/PricingController.php` | Pricing page |
| `resources/views/components/layouts/site.blade.php` | Public layout: SEO meta, Open Graph, header, footer |
| `resources/views/components/layouts/admin.blade.php` | Admin layout: sidebar, top navigation, responsive drawer |
| `resources/views/components/ui/{icon,button,badge,logo}.blade.php` | Shared UI primitives |
| `resources/views/components/site/{header,footer,section-heading,page-hero,product-card,package-card,faq-list,cta-band,mock-screen,sample-flag}.blade.php` | Public site components |
| `resources/views/components/admin/{stat-card,panel}.blade.php` | Admin components |
| `resources/views/site/home.blade.php` | Homepage, all sections |
| `resources/views/site/products/{index,show}.blade.php` | Products and product details |
| `resources/views/site/pricing.blade.php` | Pricing with comparison table |
| `resources/views/site/coming-soon.blade.php` | Temporary page for routes built in Phase 4 |
| `resources/views/admin/dashboard.blade.php` | Admin dashboard layout preview (sample data, local environment only) |
| `tests/Feature/Site/PublicPagesTest.php` | Page, search, 404 and admin-preview tests |
| `docs/CHANGELOG-FILES.md` | This file |

### Modified

| File | Change |
| --- | --- |
| `resources/css/app.css` | Design tokens (colours, radius, shadows), base styles, component classes |
| `resources/js/app.js` | Alpine.js + collapse plugin |
| `vite.config.js` | Removed the default Bunny font; Inter is self-hosted via `@fontsource-variable/inter` |
| `routes/web.php` | Public routes and local-only admin preview route |
| `package.json` | Added `alpinejs`, `@alpinejs/collapse`, `@fontsource-variable/inter` |
| `.env.example` | App name and `SITE_*` variables |

### Removed

`resources/views/welcome.blade.php`, `tests/Feature/ExampleTest.php` (Laravel defaults).

### Known limitations after Phase 2

- No database, authentication or forms yet. Content comes from `DemoContent`.
- Services, Portfolio, Free Website, About, Contact, FAQ and legal routes show a temporary page.
- Product visuals are illustrative HTML/CSS previews until real screenshots are uploaded.
- Admin sidebar items and the admin search are not wired to modules yet (Phase 5).
- The logo is a placeholder wordmark.

## Phase 2b: Bangla + English (2026-11-12)

Bangla is the default language at `/`; English lives under `/en`. The admin interface stays English.

### Created

| File | Purpose |
| --- | --- |
| `lang/bn.json` | Bangla translations for all fixed text and demo content (English text is the key) |
| `app/Support/helpers.php` | `lroute()`, `lroute_is()`, `locale_url()` language-aware link helpers |
| `app/Http/Middleware/SetLocale.php` | Sets the language from the route group |

### Modified

| File | Change |
| --- | --- |
| `routes/web.php` | Public routes registered once per language (`home` and `en.home`, ...) |
| `config/site.php` | `default_locale` and `locales` |
| `bootstrap/app.php` | `locale` middleware alias |
| `app/Providers/AppServiceProvider.php` | Loads `helpers.php` |
| `app/Support/DemoContent.php` | Returns content in the current language |
| `resources/css/app.css` | Hind Siliguri for Bangla glyphs, Bangla typography rules |
| `resources/views/**` (site) | All text wrapped in `__()`, links use `lroute()`, header language switcher, `hreflang` and `og:locale` tags |
| `tests/Feature/Site/PublicPagesTest.php` | Both languages, hreflang, missing-translation check |
| `package.json` | Added `@fontsource/hind-siliguri` |
| `.env.example` | `APP_LOCALE=bn`, file sessions and cache |

### Notes

- Prices keep English digits (৳5,000).
- From Phase 3, database content stores Bangla and English per field; `lang/bn.json` then only holds fixed interface text.
- The Bangla wording is a first draft for the owner to review.

## Phase 2c: Clean soft-card restyle (2026-11-12)

Restyled to the reference direction supplied by the owner: light grey page, white rounded cards without borders, pill buttons and inputs, lighter headings, floating pill header, centred light hero with a large product preview, light footer, light admin sidebar. Brand colours are unchanged (navy and royal blue).

Modified: `resources/css/app.css` (tokens, `.card`, `.eyebrow`, `.icon-tile`), `components/ui/button`, `components/site/*` (header, footer, product-card, package-card, faq-list, cta-band, page-hero, mock-screen), `site/home`, `site/products/*`, `site/pricing`, `components/layouts/admin`, `components/admin/*`, `admin/dashboard`. No routes, controllers or content changed.

## Phase 2d: real screenshots of the E-commerce Software

Screenshots were captured from the public demo store at https://vantor.juktitech.com (storefront only, no order placed).

Created:
- `public/images/products/ecommerce/*.webp` (5 desktop screens with small versions, 2 mobile screens)
- `resources/views/components/site/screenshot.blade.php`

Modified:
- `app/Support/DemoContent.php` (image paths and screenshot lists for the e-commerce product and portfolio item)
- `resources/views/components/site/product-card.blade.php`, `resources/views/site/home.blade.php`, `resources/views/site/products/show.blade.php`
- `config/site.php`, `.env.example` (Live Demo URL now https://vantor.juktitech.com)
- `lang/bn.json` (10 new strings)

## Phase 4 (early): Free Website Campaign page

Created:
- `app/Http/Controllers/Site/CampaignController.php`
- `app/Http/Requests/CampaignApplicationRequest.php`
- `resources/views/site/campaign.blade.php`
- `tests/Feature/Site/CampaignApplicationTest.php`

Modified:
- `routes/web.php` (GET and POST `/free-website`, POST limited to 5 per 10 minutes)
- `app/Support/DemoContent.php` (`campaign()` sample terms)
- `lang/bn.json` (81 new strings)

Note: until the database is added in Phase 3, applications are appended to the private file
`storage/app/private/campaign-applications.jsonl` (not web accessible, not in git). Phase 3 moves
them into the `campaign_applications` table and Phase 5 adds the admin screen.

## Phase 3, Step 1: database and admin login

Packages added: `spatie/laravel-permission` 8, `spatie/laravel-translatable`, `livewire/livewire` 4.

Created:
- `database/migrations/2026_11_24_000001_create_permission_tables.php` (published from spatie/laravel-permission)
- `database/migrations/2026_11_24_000002_create_catalogue_tables.php` (product_categories, products, product_images, product_features, pricing_packages, package_items)
- `database/migrations/2026_11_24_000003_create_content_tables.php` (services, portfolio_categories, portfolio_items, faqs, pages, settings)
- `database/migrations/2026_11_24_000004_create_customer_and_lead_tables.php` (customers, campaign_applications, contact_messages)
- `database/migrations/2026_11_24_000005_create_sales_and_delivery_tables.php` (orders, order_items, payments, installations, custom_requests)
- `database/migrations/2026_11_24_000006_create_activity_logs_table.php`
- `app/Enums/*` (12 status enums)
- `app/Models/*` (21 models besides User)
- `app/Support/AdminPermissions.php`, `database/seeders/RolesAndPermissionsSeeder.php`
- `app/Http/Controllers/Admin/Auth/LoginController.php`, `app/Http/Requests/Admin/LoginRequest.php`
- `app/Http/Middleware/EnsureAdminIsActive.php`, `app/Http/Middleware/NoIndex.php`
- `app/Console/Commands/InstallCommand.php` (`jukti:install`), `app/Console/Commands/CreateAdminCommand.php` (`jukti:create-admin`)
- `routes/admin.php`, `resources/views/admin/auth/login.blade.php`, `config/permission.php`
- `tests/Feature/Admin/AdminAuthTest.php`, `tests/Feature/Admin/InstallCommandTest.php`

Modified:
- `database/migrations/0001_01_01_000000_create_users_table.php` (phone, is_active, last login, soft deletes)
- `app/Models/User.php` (roles, active flag), `app/Providers/AppServiceProvider.php` (Super Admin passes every check)
- `bootstrap/app.php` (admin routes, guest and login redirects, middleware aliases)
- `routes/web.php` (removed the local-only admin preview route)
- `resources/views/components/layouts/admin.blade.php` (signed-in user name, role and a working Log out)
- `database/seeders/DatabaseSeeder.php`, `.env.example` (MySQL settings), `README.md`
- `tests/Feature/Site/PublicPagesTest.php` (removed the old preview test)

Not yet done (Steps 2 to 6): the public site still reads demo content from `app/Support/DemoContent.php`,
campaign applications are still saved to the private file, and the dashboard still shows the sample layout.

## Phase 3, Step 2: website content moved into the database

Created:
- `database/migrations/2026_11_25_000001_add_display_fields_to_content_tables.php` (products.mock, thumbnail_small, is_sample; pricing_packages.inherits; portfolio_items.mock)
- `database/seeders/WebsiteContentSeeder.php` (copies the starting content into the database in Bangla and English, only into an empty database)
- `app/Support/SiteContent.php` (reads content from the database in the visitor's language, cached per language)
- `app/Models/Concerns/ClearsSiteContentCache.php` (any content change clears the cache)
- `app/Console/Commands/ImportApplicationsCommand.php` (`jukti:import-applications`)
- `tests/Feature/Site/DatabaseContentTest.php`, `tests/Feature/Admin/ImportApplicationsTest.php`

Modified:
- `app/Http/Controllers/Site/{Home,Product,Pricing,Campaign}Controller.php`, `app/Http/Requests/CampaignApplicationRequest.php`,
  `resources/views/components/site/footer.blade.php` (read from the database instead of DemoContent)
- `app/Http/Controllers/Site/CampaignController.php` (applications saved to `campaign_applications`, with IP address)
- `app/Models/*` content models (bilingual tags, tech details and technologies; cache clearing), `app/Models/CampaignApplication.php` (reference numbers)
- `app/Console/Commands/InstallCommand.php` (also loads content and imports saved applications)
- `database/seeders/DatabaseSeeder.php`, `app/Support/DemoContent.php` (now only the seed source)
- `tests/TestCase.php`, `tests/Feature/Site/PublicPagesTest.php`, `tests/Feature/Site/CampaignApplicationTest.php` (tests use a seeded database)

Behaviour change: placeholder ("Sample") product pages no longer show the e-commerce software's feature list.

## Phase 3, Step 3: Admin dashboard wired to database and live metrics

Created:
- `app/Http/Controllers/Admin/DashboardController.php` (live counts for orders, customers, verified revenue, pending installations, customization requests, campaign applications, unread messages, 6-month revenue chart, recent orders, and recent activity log)
- `tests/Feature/Admin/DashboardTest.php` (8 feature tests covering dashboard access, permissions, real database queries, revenue authorization, operational badges, and activity logs)

Modified:
- `routes/admin.php` (`/admin` wired to `DashboardController` with `can:dashboard.view` middleware)
- `resources/views/admin/dashboard.blade.php` (replaced static preview layout with dynamic database data; revenue card & bar chart protected by `can('dashboard.sales')`; activity feed and recent orders table wired to Eloquent models)
- `resources/views/components/layouts/admin.blade.php` (Dashboard link wired to `route('admin.dashboard')` with active state)
- `app/Enums/{OrderStatus, OrderPaymentStatus, PaymentStatus}.php` (added `tone(): string` method for badge rendering)
- `app/Models/ActivityLog.php` (added `icon(): string` helper for action icons)

## Phase 5: Admin Panel Modules & Navigation Wiring (2026-11-24)

All admin sidebar modules are now fully wired, clickable, and backed by functional CRUD controllers, FormRequests, activity logging, and authorization gates.

### Created:
- `app/Http/Requests/Admin/ProductRequest.php`
- `app/Http/Requests/Admin/PricingPackageRequest.php`
- `app/Http/Controllers/Admin/ProductController.php` (Products CRUD with search and category filters)
- `app/Http/Controllers/Admin/PricingController.php` (Package pricing, highlights, and billing note management)
- `app/Http/Controllers/Admin/ServiceController.php` (Services CRUD with bilingual content)
- `app/Http/Controllers/Admin/PortfolioController.php` (Portfolio items CRUD with category assignment)
- `app/Http/Controllers/Admin/FaqController.php` (FAQs CRUD with group assignment)
- `app/Http/Controllers/Admin/CampaignApplicationController.php` (Free Website campaign review, selection, and admin notes)
- `app/Http/Controllers/Admin/ContactMessageController.php` (Inquiries inspection, auto-read on open, status updates, and notes)
- `app/Http/Controllers/Admin/SettingController.php` (Site identity, contact details, social links, and demo URL management)
- `resources/views/admin/products/{index,create,edit}.blade.php`
- `resources/views/admin/pricing/{index,edit}.blade.php`
- `resources/views/admin/services/{index,create,edit}.blade.php`
- `resources/views/admin/portfolio/{index,create,edit}.blade.php`
- `resources/views/admin/faqs/{index,create,edit}.blade.php`
- `resources/views/admin/campaign/{index,show}.blade.php`
- `resources/views/admin/messages/{index,show}.blade.php`
- `resources/views/admin/settings/index.blade.php`
- `tests/Feature/Admin/AdminModulesTest.php` (9 comprehensive feature tests covering all modules and authorization rules)

### Modified:
- `routes/admin.php` (all module routes registered with `can:*` permission middleware for view, manage, and delete actions)
- `resources/views/components/layouts/admin.blade.php` (sidebar navigation dynamically checks permissions with `auth()->user()->can()`, highlights active routes, provides clickable links, and displays flash alerts for session success, error, and validation errors)
- `app/Models/CampaignApplication.php` (added model boot hook to auto-generate unique reference numbers on creation)

## Phase 4: Public Website Dynamic Pages (2026-11-24)

Replaced all static `coming-soon` placeholders with live, database-backed dynamic pages in Bangla (`/`) and English (`/en`).

### Created:
- `app/Http/Requests/ContactRequest.php` (validates visitor contact submissions with honeypot & return anchors)
- `app/Http/Controllers/Site/ServiceController.php` (Services listing, deliverables, and process)
- `app/Http/Controllers/Site/PortfolioController.php` (Portfolio projects showcase with category filters)
- `app/Http/Controllers/Site/AboutController.php` (Company mission, software ownership principles, and tech stack)
- `app/Http/Controllers/Site/ContactController.php` (Contact details from settings + message submission handling)
- `app/Http/Controllers/Site/FaqController.php` (Grouped FAQ accordions)
- `resources/views/site/services.blade.php` (Full service catalog, step-by-step process, and CTA)
- `resources/views/site/portfolio.blade.php` (Category filter tabs, mock screens, tech badges, and demo links)
- `resources/views/site/about.blade.php` (Core values, source code ownership guarantee, and value pillars)
- `resources/views/site/contact.blade.php` (Contact cards, WhatsApp link, social handles, and contact form)
- `resources/views/site/faq.blade.php` (Category-grouped accordion questions & answers)
- `resources/views/site/privacy.blade.php` (Data collection, usage, and client protection policy)
- `resources/views/site/terms.blade.php` (Software licensing, handover, payment, and support terms)
- `tests/Feature/Site/ContactMessageTest.php` (5 tests for form submission, honeypot spam bot trapping, settings rendering, and locale preservation)

### Modified:
- `routes/web.php` (wired all dynamic public page routes and POST submission route with `throttle:5,10`)
- `lang/bn.json` (added complete, natural Bangla translations for all Phase 4 pages, form controls, and validation alerts)

## Phase 6: Sales & Delivery Modules (2026-11-24)

Implemented the remaining Sales & Delivery modules across the Admin Panel: Orders, Customers, Payments, Installations, and Customizations.

### Created:
- `app/Http/Controllers/Admin/OrderController.php` (Order management, customer linkage, package & product items, total calculations, auto-installation creation)
- `app/Http/Controllers/Admin/CustomerController.php` (Customer database, search by phone/email/business, profile view with cross-module history)
- `app/Http/Controllers/Admin/PaymentController.php` (Manual payment records, verification flow, and automated order payment status reconciliation)
- `app/Http/Controllers/Admin/InstallationController.php` (Deployment progress, encrypted access credentials, engineer assignments, and delivery notes)
- `app/Http/Controllers/Admin/CustomRequestController.php` (Customization requirements, quotation workflow, approval status, and dev tracking)
- `resources/views/admin/orders/{index,create,show}.blade.php`
- `resources/views/admin/customers/{index,create,show,edit}.blade.php`
- `resources/views/admin/payments/{index,create}.blade.php`
- `resources/views/admin/installations/{index,show}.blade.php`
- `resources/views/admin/customizations/{index,create,show}.blade.php`
- `tests/Feature/Admin/SalesAndDeliveryTest.php` (7 comprehensive feature tests covering orders, customers, payment verification, installations, customizations, and role permissions)

### Modified:
- `app/Models/Order.php` (added `newOrderNumber()` generator and `booted()` creating hook)
- `app/Enums/{InstallationStatus, ApprovalStatus, DevStatus}.php` (added `tone(): string` method for badge rendering)
- `resources/views/components/ui/badge.blade.php` (added `muted` badge tone support)
- `routes/admin.php` (wired all resource & management routes for Orders, Customers, Payments, Installations, and Customizations with Spatie permission middleware)
- `resources/views/components/layouts/admin.blade.php` (wired all 5 Sales sidebar items to active routes and permissions)

## Production Readiness, Content Population & Polish (2026-11-24)

End-to-end polish and audit to make Jukti Tech completely ready for production deployment:

### Created:
- `app/Http/Controllers/Site/SitemapController.php` (Dynamic search engine sitemap with bilingual `xhtml:link` alternate hreflangs for all pages and products)
- `public/favicon.svg` (Brand vector favicon matching the Jukti Tech logo mark)
- `tests/Feature/Site/SitemapTest.php` (3 feature tests validating sitemap generation, HTTP 200, valid XML, and alternate links)

### Modified:
- `config/site.php` (Populated production defaults for phone, WhatsApp, email, Banani Dhaka office address, and social links)
- `app/Http/Controllers/Site/ContactController.php` (Enhanced to fall back to configured site identity defaults when database settings are empty)
- `resources/views/components/site/footer.blade.php` (Reads dynamic contact and social settings from `Setting` with site config fallbacks)
- `resources/views/site/privacy.blade.php` (Expanded into comprehensive legal policy covering data collection, legitimate business use, AES-256 encrypted credential protection, and third-party API isolation)
- `resources/views/site/terms.blade.php` (Expanded into comprehensive terms covering 100% source code ownership, self-hosting rights, non-redistribution, client responsibilities, payment milestones, and warranty/support terms)
- `resources/views/site/about.blade.php` (Enriched with Technology Stack overview, 4-step Delivery Process, and Core Guarantees)
- `public/robots.txt` (Configured search engine directives to disallow `/admin*` while pointing crawlers to `/sitemap.xml`)
- `resources/views/components/layouts/site.blade.php` (Added SVG and ICO favicon links)
- `resources/views/components/layouts/admin.blade.php` (Added SVG and ICO favicon links)
- `routes/web.php` (Registered root `/sitemap.xml` route)
- `lang/bn.json` (Added natural Bengali translations for all newly introduced legal, tech stack, and process strings)
- `public/build/` (Recompiled production CSS & JS bundles with Vite)





## 2026-11-26 — Admin panel for the new homepage design

- New admin screens under Website: Homepage (all homepage text in English and Bangla), Featured Projects (stacked cards), Tools Strip (tool icons).
- Image uploads: product thumbnails, portfolio images, dark/light logo and favicon (Settings). Files are saved in public/uploads.
- New migration: featured_projects and tech_stack_items tables, seeded with the current 4 projects and 18 tools.
- New files: app/Support/ImageUpload.php, app/Support/HomeText.php, app/Models/FeaturedProject.php, app/Models/TechStackItem.php, Admin FeaturedProjectController, TechStackController, HomepageController, views admin/featured-projects, admin/tech-stack, admin/homepage, components/admin/lang-field and image-field, tests/Feature/Admin/WebsiteContentAdminTest.php.
- Changed: SiteContent (showcase/stack from database), home and portfolio views, config/site.php (showcase/stack moved to database), config/filesystems.php (uploads disk), routes/admin.php, Product/Portfolio/Setting controllers, logo and layouts (uploaded logo/favicon), lang/bn.json, public/build.
