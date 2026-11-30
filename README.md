# Lolucloud Technologies - Enterprise Web Application

A complete, production-ready enterprise web application engineered with **Laravel 12**, **MySQL 8.0+**, and **Bootstrap 5**. Designed specifically for high-reliability technology companies delivering **Software Development**, **Cybersecurity & Penetration Testing**, and **Hyper-Scalable Cloud Computing** (supporting the multi-brand ecosystem of **Lolucloud**, **CS Networking Specialist**, and **Salis IT Consulting**).

---

## 🌟 Key Features

1. **Enterprise Multi-Brand Architecture:**
   - **Lolucloud:** Hyper-Scalable Managed Cloud Hosting, Kubernetes multi-cluster, 99.99% uptime SLA.
   - **CS Networking Specialist:** Offensive Penetration Testing (VAPT), 24/7 Managed SOC, Fortinet & Cisco SD-WAN.
   - **Salis IT Consulting:** Enterprise ERP, event-driven microservices, IT Governance (COBIT & TOGAF).
2. **Hero Slider (Slider Revolution Style):**
   - Full-width interactive hero slider with multi-slide layered typography.
   - Dynamic real-time progress timer bar (animates from 0% to 100% per slide).
   - Navigation buttons (Prev/Next), pagination indicators/dots, and pause on hover.
   - Dual Call-to-Action (CTA) buttons managed directly from Admin Panel.
3. **Multi-Language (4 Languages — Default English):**
   - **English (`en`)** as the primary default language.
   - **Tetum (`tet`)**, **Portuguese (`pt`)**, and **Indonesian (`id`)**.
   - Language switcher dropdown in navbar storing locale in session and application state.
   - **Google Cloud Translation API** integration with permanent MySQL cache (`translation_caches` table) to prevent repeated API calls.
   - Fallback dictionary system for zero downtime even if an API key is unconfigured.
4. **Service-Repository Architecture Pattern:**
   - Decoupled `Contracts` and `Eloquent` repositories (`App\Repositories`).
   - Dedicated business logic services (`App\Services`).
   - Form Request validation classes with sanitization (`App\Http\Requests`).
5. **Interactive Live Chat & WhatsApp Multi-Desk Integration:**
   - **Floating Multi-Department WhatsApp Widget:** Popup to route visitors directly to *Cloud Specialists*, *Cybersecurity SOC*, or *Software Consulting* with pre-filled messages in the active language.
   - **Built-in Live Chat Widget:** Stores visitor sessions (`chat_conversations`) and messages (`chat_messages`) in MySQL with real-time polling and instant admin response console.
6. **Full-Featured Admin Panel (CRUD):**
   - **Dashboard:** Metrics, active chats, unread consultation requests, and audit logs.
   - **Hero Slides:** CRUD + sort ordering + multi-language tabs + Google auto-translate.
   - **Services:** CRUD + capabilities list + pricing (financial `DECIMAL(12,2)`) + tech stack.
   - **Portfolio & Case Studies:** CRUD + client details + challenge/solution/results + KPI metrics.
   - **Clients & Partnerships:** Logo grid and vendor tier management.
   - **Testimonials:** Client quotes with star ratings and photo avatars.
   - **Inquiries / Messages:** Consultation requests viewer with status updates (`new`, `read`, `replied`).
   - **Live Chat Console:** Admin-visitor interactive chat thread.
   - **Translations Console:** Live test Google Cloud Translation API and edit cached strings.
   - **System Settings:** Company info, WhatsApp phone numbers, and SEO defaults.
   - **Security Audit Logs:** Immutable logs tracking all administrative actions with IP addresses.

---

## 🏗️ Architecture & Directory Structure

```
lolucloud/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php             # Frontpage controller
│   │   │   ├── ServiceController.php          # Services catalog & details
│   │   │   ├── PortfolioController.php        # Case studies & details
│   │   │   ├── ContactController.php          # Consultation form submission
│   │   │   ├── LiveChatController.php         # Public Live Chat API
│   │   │   └── Admin/                         # Admin panel controllers
│   │   │       ├── AuthController.php         # Admin authentication
│   │   │       ├── DashboardController.php    # Metrics & statistics
│   │   │       ├── SlideController.php        # Hero Slider CRUD
│   │   │       ├── ServiceController.php      # Services CRUD
│   │   │       ├── PortfolioController.php    # Case studies CRUD
│   │   │       ├── ClientController.php       # Clients CRUD
│   │   │       ├── PartnershipController.php  # Partnerships CRUD
│   │   │       ├── TestimonialController.php  # Testimonials CRUD
│   │   │       ├── ContactMessageController.php# Inquiries manager
│   │   │       ├── ChatController.php         # Live chat operator console
│   │   │       ├── TranslationController.php  # Google Translation manager
│   │   │       ├── SettingController.php      # System & WhatsApp settings
│   │   │       └── AuditLogController.php     # Admin activity audit logs
│   │   ├── Middleware/
│   │   │   ├── SetLocaleMiddleware.php        # Multi-language session handler
│   │   │   └── AdminMiddleware.php            # Admin role verification
│   │   └── Requests/                          # Form validation requests
│   ├── Models/                                # Eloquent models with HasMultilingualFields
│   ├── Repositories/
│   │   ├── Contracts/                         # Repository interfaces
│   │   └── Eloquent/                          # Eloquent implementations
│   ├── Services/                              # Business logic service layer
│   └── Traits/
│       └── HasMultilingualFields.php          # Dynamic fallback translation trait
├── database/
│   ├── migrations/                            # MySQL/SQLite structured migrations
│   ├── seeders/DatabaseSeeder.php             # Complete enterprise initial data
│   └── mysql_lolucloud.sql                    # Standalone MySQL 8.0+ schema & data dump
└── resources/views/
    ├── layouts/
    │   ├── front.blade.php                    # Frontpage master layout
    │   └── admin.blade.php                    # AdminLTE / Bootstrap 5 dashboard layout
    ├── front/                                 # Public frontpage views
    └── admin/                                 # Admin panel CRUD views
```

---

## 🚀 Installation & Running Guide

### Method 1: Local Development (Instant Start)
1. **Clone or Navigate to the Directory:**
   ```bash
   cd c:\xampp\htdocs\lolucloud
   ```
2. **Start the Laravel Development Server:**
   ```bash
   php artisan serve
   ```
3. **Open in Browser:**
   - Frontpage: [http://localhost:8000](http://localhost:8000)
   - Admin Panel: [http://localhost:8000/admin/login](http://localhost:8000/admin/login)

---

### Method 2: Running with XAMPP (Apache & MySQL)
1. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Open **phpMyAdmin** ([http://localhost/phpmyadmin](http://localhost/phpmyadmin)).
3. Create a new database named `lolucloud`:
   ```sql
   CREATE DATABASE lolucloud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
4. Import `database/mysql_lolucloud.sql` into the `lolucloud` database, OR run migrations via command line:
   ```bash
   # In .env set:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lolucloud
   DB_USERNAME=root
   DB_PASSWORD=

   php artisan migrate --seed
   ```
5. Access the application directly via VirtualHost or Apache:
   - Frontpage: [http://localhost/lolucloud/public](http://localhost/lolucloud/public)
   - Admin Login: [http://localhost/lolucloud/public/admin/login](http://localhost/lolucloud/public/admin/login)

---

## 🔑 Default Administrator Credentials

| Role | Email | Password | Permissions |
| :--- | :--- | :--- | :--- |
| **Super Administrator** | `admin@lolucloud.com` | `password123` | Full access to all CRUD modules, settings, and audit logs |
| **Security Analyst** | `sec-analyst@lolucloud.com` | `password123` | Access to services, case studies, and live chat |

---

## 🌐 Google Cloud Translation API Setup
To activate automated live translation via Google Cloud:
1. Obtain an API key from [Google Cloud Console](https://console.cloud.google.com/) with **Cloud Translation API** enabled.
2. In the Admin Panel, navigate to **Settings & WhatsApp** &rarr; **Google Translation API**, enter your API key, and save.
3. Alternatively, update `.env`:
   ```env
   GOOGLE_TRANSLATE_API_KEY=AIzaSyYourApiKeyHere
   ```
4. All translations are cached in the `translation_caches` table in MySQL, ensuring the external API is never called twice for identical text.
