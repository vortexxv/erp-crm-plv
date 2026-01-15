# Implementation Plan - ERP PLV & Signalétique

## Goal Description
Développement d'une application web de gestion intégrée (ERP/CRM) pour une entreprise de PLV et Signalétique. L'application gère le flux complet : du devis complexe (sur mesure) à la fabrication, au stock et à l'installation.

## User Review Required
> [!IMPORTANT]
> **Validation du choix technologique** : Laravel (PHP) + Inertia.js (Vue.js ou React). 
> **Calcul de prix** : Confirmation que le calcul automatique par dimensions est EXCLU de la V1 (saisie manuelle uniquement).

## Proposed Changes

### Tech Stack
- **Backend**: Laravel (PHP)
- **Frontend**: Vue.js via Inertia.js (Recommended for seamless integration)
- **Database**: MySQL
- **Auth**: Laravel Breeze or Sanctum

### Architecture de la Base de Données (Schéma Préliminaire)

#### 1. CORE (System)
- `users`: id, name, email, role_id, password
- `roles`: id, name, permissions_json
- `settings`: key, value (company_name, rc, nif, code_art, rib, logo_path, document_template)

#### 2. CATALOGUE (PIM)
- `products`: id, name, type, unit (u, m2), price
- `bill_of_materials`: (Optional for V1)

#### 3. CRM & SALES
- `clients`: id, company_name, vat_number, rc, nif, nis, code_art, contact_details
- `quotations`: id, client_id, status, total, valid_until
- `quotation_lines`: id, quotation_id, product_id, description, quantity, unit_price, total_price
- `sales_orders`: id, quotation_id (nullable), client_id, status (pending, production, done), total, due_date
- `sales_order_lines`: id, sales_order_id, product_id, description, quantity, unit_price, total_price

#### 4. PRODUCTION (MRP)
#### 4. PRODUCTION (MRP)
- `manufacturing_orders`: id, sales_order_id, status (draft, in_progress, done), due_date
- `work_centers`: id, name
- `consumption_logs`: id, mo_id, user_id, product_id, quantity_used, date

#### 5. INVENTORY
- `warehouses`: id, name, location
- `stock_moves`: id, product_id, warehouse_id, qty, type, ref_doc

#### 6. FIELD SERVICE
- `interventions`: id, sales_order_id, team_id, planned_date, status
- `intervention_logs`: id, intervention_id, type, content, proof_file_path

## Development Roadmap
1. **Phase 1: Initialization & Core**
   - Laravel + Inertia setup
   - Database config
   - Auth & Users module
2. **Phase 2: Catalogue (PIM)**
   - Product CRUD
3. **Phase 3: Sales Engine (MVP)**
   - Client Management
   - Quotation Builder (Manual price)
   - [x] Quotation Builder (Manual price)
   - [x] PDF Generation (Invoices ready, Quotations/Orders pending)
4. **Phase 4: Production & Stock**
   - [x] Work Orders
   - [x] Consumption Logs
   - [x] Simple Stock
   - [x] Stock Move PDF (Verification)
5. **Phase 5: Finance & Field Service**
   - Invoicing, Petty Cash
   - Mobile View for Technicians

## Verification Plan

### Automated Tests
- PHPUnit tests for Backend logic (Pricing, Stock moves).
- Browser tests for critical flows (Quote -> Order -> Production).

### Manual Verification
- Verify PDF generation for quotes.
- Verify User Role permissions.
