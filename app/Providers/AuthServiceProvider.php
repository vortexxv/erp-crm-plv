<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\DocumentTemplate;
use App\Models\Intervention;
use App\Models\Invoice;
use App\Models\ManufacturingOrder;
use App\Models\MaterialConsumption;
use App\Models\PettyCashAccount;
use App\Models\PettyCashTransaction;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\Role;
use App\Models\SalesOrder;
use App\Models\StockMove;
use App\Models\User;
use App\Policies\GenericPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // Core
        User::class => GenericPolicy::class,
        Role::class => GenericPolicy::class,
        
        // Sales & CRM
        Client::class => GenericPolicy::class,
        Quotation::class => GenericPolicy::class,
        SalesOrder::class => GenericPolicy::class,
        Invoice::class => GenericPolicy::class,
        
        // Products & Inventory
        Product::class => \App\Policies\ProductPolicy::class,
        StockMove::class => GenericPolicy::class,
        
        // Production
        ManufacturingOrder::class => GenericPolicy::class,
        Intervention::class => GenericPolicy::class,
        MaterialConsumption::class => GenericPolicy::class,
        
        // Finance
        PettyCashAccount::class => \App\Policies\PettyCashAccountPolicy::class,
        PettyCashTransaction::class => GenericPolicy::class,
        
        // Documents
        DocumentTemplate::class => GenericPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
