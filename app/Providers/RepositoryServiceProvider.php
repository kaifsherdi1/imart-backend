<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\{
UserRepositoryInterface,
UserRepository,
CategoryRepositoryInterface,
CategoryRepository,
ProductRepositoryInterface,
ProductRepository,
BrandRepositoryInterface,
BrandRepository,
OrderRepositoryInterface,
OrderRepository,
InventoryRepositoryInterface,
InventoryRepository,
ReviewRepositoryInterface,
ReviewRepository,
CouponRepositoryInterface,
CouponRepository,
AttributeRepositoryInterface,
AttributeRepository,
StateRepositoryInterface,
StateRepository,
DistrictRepositoryInterface,
DistrictRepository,
CityRepositoryInterface,
CityRepository,
ZoneRepositoryInterface,
ZoneRepository,
WalletRepositoryInterface,
WalletRepository,
BankAccountRepositoryInterface,
BankAccountRepository,
PayoutRequestRepositoryInterface,
PayoutRequestRepository,
ComboRepositoryInterface,
ComboRepository,
UnitRepositoryInterface,
UnitRepository,
CartRepositoryInterface,
CartRepository,
WishlistRepositoryInterface,
WishlistRepository
};

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class , UserRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class , CategoryRepository::class);
        $this->app->bind(BrandRepositoryInterface::class , BrandRepository::class);
        $this->app->bind(ProductRepositoryInterface::class , ProductRepository::class);
        $this->app->bind(OrderRepositoryInterface::class , OrderRepository::class);
        $this->app->bind(InventoryRepositoryInterface::class , InventoryRepository::class);
        $this->app->bind(ReviewRepositoryInterface::class , ReviewRepository::class);
        $this->app->bind(CouponRepositoryInterface::class , CouponRepository::class);
        $this->app->bind(AttributeRepositoryInterface::class , AttributeRepository::class);

        // Phase 5 Location Bindings
        $this->app->bind(StateRepositoryInterface::class , StateRepository::class);
        $this->app->bind(DistrictRepositoryInterface::class , DistrictRepository::class);
        $this->app->bind(CityRepositoryInterface::class , CityRepository::class);
        $this->app->bind(ZoneRepositoryInterface::class , ZoneRepository::class);

        // Phase 5 Financial Bindings
        $this->app->bind(WalletRepositoryInterface::class , WalletRepository::class);
        $this->app->bind(BankAccountRepositoryInterface::class , BankAccountRepository::class);
        $this->app->bind(PayoutRequestRepositoryInterface::class , PayoutRequestRepository::class);

        // Phase 5 Product Modules Bindings
        $this->app->bind(ComboRepositoryInterface::class , ComboRepository::class);
        $this->app->bind(UnitRepositoryInterface::class , UnitRepository::class);

        // Core Commerce Bindings
        $this->app->bind(CartRepositoryInterface::class , CartRepository::class);
        $this->app->bind(WishlistRepositoryInterface::class , WishlistRepository::class);
    }


    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
    //
    }
}
