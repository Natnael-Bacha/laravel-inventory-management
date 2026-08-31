<?php

namespace App\Providers;

use App\Models\FinancialTransaction;
use App\Models\Item;
use App\Models\ItemStock;
use App\Models\QrCode;
use App\Models\User;
use App\Policies\FinancialTransactionPolicy;
use App\Policies\ItemPolicy;
use App\Policies\ItemStockPolicy;
use App\Policies\QrCodePolicy;
use App\Policies\UserPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureAuthorizations();
    }

    /**
     * Configure model authorizations.
     */
    protected function configureAuthorizations(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Item::class, ItemPolicy::class);
        Gate::policy(ItemStock::class, ItemStockPolicy::class);
        Gate::policy(QrCode::class, QrCodePolicy::class);
        Gate::policy(FinancialTransaction::class, FinancialTransactionPolicy::class);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
