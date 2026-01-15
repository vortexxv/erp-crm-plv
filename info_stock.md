# ERP Project - Information Stock

## 🌐 GitHub Repository
**Repository:** https://github.com/vortexxv/erp-crm-plv  
**Status:** ✅ Live & Public  
**Last Updated:** January 7, 2026

---

## ⚙️ Connection & Environment
- **Port:** 8000
- **URL:** [http://localhost:8000](http://localhost:8000)
- **Database:** `erp_plv` (MySQL)
- **Tech Stack:** Laravel 12, Vue.js 3, Inertia.js, Tailwind CSS, MySQL

## 🔑 Credentials
- **Admin Email:** `admin@erp.com`
- **Password:** `password`

---

## 📦 Project Overview
Complete ERP/CRM system for PLV (Publicité sur Lieu de Vente) and Signage companies. Manages the entire workflow from quotation to installation.

### 🎯 Core Modules:
1. **CRM & Sales:** Clients, Quotations, Sales Orders
2. **MRP (Production):** Manufacturing Orders, Material Consumption
3. **Inventory:** Stock Levels, Stock Moves
4. **Finance:** Invoices (PDF support), Petty Cash (Multi-account)
5. **Field Service:** Interventions, Installation scheduling
6. **System:** Authentication, Roles, Multi-language (FR/AR/EN)

---

## 🚀 Quick Start

### Option 1: Clone from GitHub
```bash
git clone https://github.com/vortexxv/erp-crm-plv.git
cd erp-crm-plv
composer install
npm install
cp .env.example .env
php artisan key:generate
# Configure database in .env
php artisan migrate --seed
npm run build
php artisan serve --port=5000
```

### Option 2: Local Development
```bash
cd "d:\app erp crm"
php artisan serve --port=5000
npm run dev
```

---

## 📊 Database Status
- ✅ **Users:** 1 (Admin)
- ✅ **Products:** 8 sample products
- ✅ **Clients:** 30 realistic companies
- ✅ **All Migrations:** Run successfully
- ✅ **Seeders:** Simulation data loaded

---

## 💰 Petty Cash (Multiple Accounts)
- **Feature:** Manage multiple cash boxes independently
- **Accounts Created:**
    - Main Cash (Initial: 50,000 DZD)
    - Workshop Cash (Initial: 15,000 DZD)
    - Fuel Card (Initial: 0 DZD)
- **Capabilities:**
    - Link expenses to **Sales Orders** or **Manufacturing Orders**
    - Categorize expenses (Gasol/Fuel, Food, Supplies, etc.)
    - Independent balance tracking per account

---

## 🛠️ Simulation Data
- **20 realistic clients:** Sonatrach, Ooredoo, Cevital, etc.
- **Full lifecycle data:** Quotes → Orders → Production → Stock → Invoices
- **Complete workflow testing:** All modules populated

---

## 📁 Project Structure

```
erp-crm-plv/
├── app/
│   ├── Http/Controllers/     # Backend controllers
│   ├── Models/               # Eloquent models
│   └── Services/             # Business logic
├── resources/
│   ├── js/
│   │   ├── Pages/            # Vue.js pages
│   │   ├── Components/       # Reusable components
│   │   └── Layouts/          # Page layouts
│   └── views/
│       └── pdf/              # PDF templates
├── database/
│   ├── migrations/           # Database schema
│   └── seeders/              # Sample data
├── routes/                   # Application routes
├── public/                   # Web assets
└── config/                   # Configuration
```

---

## 🔐 Authentication & Security
- **Laravel Sanctum** for API tokens
- **Breeze** scaffolding for auth
- **Roles & Permissions** (RBAC)
- **Protected routes** middleware

---

## 🌐 Multi-language Support
- **Languages:** French (FR), Arabic (AR), English (EN)
- **RTL Support:** Full Arabic layout support
- **Dynamic Translations:** Centralized translation system
- **Language Switcher:** Available in header

---

## 📄 PDF Generation
- **Library:** barryvdh/laravel-dompdf
- **Templates:** Invoices, Quotations, États de Sortie (Stock Moves)
- **Features:** Company logo, client details, line items, auto-numbering
- **Download URLs:**
    - Factures: `/invoices/{id}/download`
    - États de Sortie: `/stock/{id}/download`

---

## 🎨 Frontend Features
- **Vue.js 3** with Composition API
- **Inertia.js** for seamless SPA experience
- **Tailwind CSS** for modern styling
- **Responsive Design** for mobile/tablet
- **Dark Mode** support (via Tailwind)

---

## 📈 Dashboard KPIs
- Total Clients
- Pending Quotations
- Active Production Orders
- Monthly Revenue
- Recent Sales Orders

---

## 🔄 Complete Business Workflow

1. **Create Client** → Fill company details
2. **Create Quotation** → Add products, manual pricing
3. **Convert to Sales Order** → Status: Pending
4. **Create Manufacturing Order** → Status: Production
5. **Log Material Consumption** → Deduct stock
6. **Update Stock** → Entry/Exit moves
7. **Mark SO as Done** → Ready for invoicing
8. **Create Invoice** → Auto-number, PDF
9. **Schedule Intervention** → Installation
10. **Track Petty Cash** → Link expenses

---

## 🛠️ Development Commands

```bash
# Start server
php artisan serve --port=5000

# Development assets
npm run dev

# Build for production
npm run build

# Database
php artisan migrate
php artisan migrate:fresh --seed

# Clear cache
php artisan config:clear
php artisan cache:clear

# Run tests
php artisan test

# Check routes
php artisan route:list

# Tinker (database exploration)
php artisan tinker
```

---

## 📋 Environment Configuration

**Required in `.env`:**
```env
APP_NAME=ERP PLV
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:5000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erp_plv
DB_USERNAME=root
DB_PASSWORD=your_password
```

---

## 🎯 Key Features Summary

| Module | Features | Status |
|--------|----------|--------|
| **CRM** | Clients, Quotations, Orders | ✅ Complete |
| **Production** | Manufacturing, Consumption | ✅ Complete |
| **Inventory** | Stock Moves, Levels | ✅ Complete |
| **Finance** | Invoices, Petty Cash | ✅ Complete |
| **Field Service** | Interventions, Scheduling | ✅ Complete |
| **System** | Auth, Roles, Settings | ✅ Complete |
| **i18n** | FR/AR/EN + RTL | ✅ Complete |
| **PDF** | Invoice generation | ✅ Complete |

---

## 🔍 Troubleshooting

### Server Not Responding
```bash
# Check if server is running
netstat -ano | findstr :8000

# Restart server
php artisan serve --port=8000
```

### Database Issues
```bash
# Check migrations
php artisan migrate:status

# Reset database
php artisan migrate:fresh --seed
```

### Frontend Issues
```bash
# Rebuild assets
npm install
npm run build
```

---

## 📞 Support & Documentation

- **GitHub Issues:** https://github.com/vortexxv/erp-crm-plv/issues
- **Implementation Plan:** See `implementation_plan.md`
- **Task List:** See `task.md`
- **This File:** `info_stock.md`

---

## 🚀 Deployment Checklist

- [ ] Update `.env` for production
- [ ] Set `APP_DEBUG=false`
- [ ] Configure database credentials
- [ ] Run `php artisan config:cache`
- [ ] Build assets: `npm run build`
- [ ] Set proper file permissions
- [ ] Configure web server (Apache/Nginx)
- [ ] Setup SSL certificate
- [ ] Configure queue workers
- [ ] Setup backups

---

**Project Status:** ✅ **Production Ready**  
**Last Updated:** January 7, 2026  
**Repository:** https://github.com/vortexxv/erp-crm-plv
