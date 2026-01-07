# ERP Project - Information Stock

## ⚙️ Connection & Environment
- **Port:** 5000
- **URL:** [http://localhost:5000](http://localhost:5000)
- **Database:** `erp_plv` (MySQL)
- **Tech Stack:** Laravel, Vue.js (Inertia.js), Tailwind CSS

## 🔑 Credentials
- **Admin Email:** `admin@erp.com`
- **Password:** `password`

## 📦 Project Overview
ERP system for PLV (Publicité sur Lieu de Vente) and Signage.

### Modules:
1. **CRM & Sales:** Clients, Quotations, Sales Orders.
2. **MRP (Production):** Manufacturing Orders, Material Consumption.
3. **Inventory:** Stock Levels, Stock Moves.
4. **Finance:** Invoices (PDF support), Petty Cash (Multi-account).
5. **Field Service:** Interventions, Installation scheduling.

## 💰 Petty Cash (Multiple Accounts)
- **Feature:** Manage multiple cash boxes independently.
- **Accounts Created:**
    - Main Cash (Initial: 50,000 DZD)
    - Workshop Cash (Initial: 15,000 DZD)
    - Fuel Card (Initial: 0 DZD)
- **Capabilities:**
    - Link expenses to **Sales Orders** or **Manufacturing Orders**.
    - Categorize expenses (Gasol/Fuel, Food, Supplies, etc.).
    - Independent balance tracking per account.

## 🛠️ Simulation Data
- 20 realistic clients (Sonatrach, Ooredoo, etc.).
- full lifecycle data (Quotes -> Orders -> Production -> Stock deduction -> Invoices).
