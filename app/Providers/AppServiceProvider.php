<?php

namespace App\Providers;

use App\Contracts\Payment\PaymentGatewayInterface;
use App\Contracts\Repositories\AuctionRepositoryInterface;
use App\Contracts\Repositories\BidRepositoryInterface;
use App\Contracts\Repositories\CustomerManagementRepositoryInterface;
use App\Contracts\Repositories\NotificationRepositoryInterface;
use App\Contracts\Repositories\PaymentRepositoryInterface;
use App\Contracts\Repositories\ProfileRepositoryInterface;
use App\Contracts\Repositories\WalletRepositoryInterface;
use App\Contracts\Repositories\WalletTransactionRepositoryInterface;
use App\Contracts\Repositories\WatchlistRepositoryInterface;
use App\Contracts\Services\AnalyticsServiceInterface;
use App\Contracts\Services\AuctionServiceInterface;
use App\Contracts\Services\BidServiceInterface;
use App\Contracts\Services\CustomerManagementServiceInterface;
use App\Contracts\Services\LeaderboardServiceInterface;
use App\Contracts\Services\NotificationServiceInterface;
use App\Contracts\Services\PayAuctionServiceInterface;
use App\Contracts\Services\PaymentServiceInterface;
use App\Contracts\Services\ProfileServiceInterface;
use App\Contracts\Services\UserStatsServiceInterface;
use App\Contracts\Services\WalletServiceInterface;
use App\Contracts\Services\WatchlistServiceInterface;
use App\Repositories\AuctionRepository;
use App\Repositories\BidRepository;
use App\Repositories\CustomerManagementRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\PaymentRepository;
use App\Repositories\ProfileRepository;
use App\Repositories\WalletRepository;
use App\Repositories\WalletTransactionRepository;
use App\Repositories\WatchlistRepository;
use App\Services\AnalyticsService;
use App\Services\AuctionService;
use App\Services\BidService;
use App\Services\CustomerManagementService;
use App\Services\LeaderboardService;
use App\Services\NotificationService;
use App\Services\PayAuctionService;
use App\Services\Payments\PaymobService;
use App\Services\PaymentService;
use App\Services\ProfileService;
use App\Services\UserStatsService;
use App\Services\WalletService;
use App\Services\WatchlistService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

      // Repositories
        $this->app->bind(WalletRepositoryInterface::class,WalletRepository::class);
        $this->app->bind(WalletTransactionRepositoryInterface::class,WalletTransactionRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class,PaymentRepository::class);
        $this->app->bind(AuctionRepositoryInterface::class,AuctionRepository::class);
        $this->app->bind(BidRepositoryInterface::class,BidRepository::class);
        $this->app->bind(WatchlistRepositoryInterface::class,WatchlistRepository::class);
        $this->app->bind(CustomerManagementRepositoryInterface::class,CustomerManagementRepository::class);
        $this->app->bind(NotificationRepositoryInterface::class,NotificationRepository::class);
        $this->app->bind(ProfileRepositoryInterface::class,ProfileRepository::class);





       //Services
        $this->app->bind(WalletServiceInterface::class,WalletService::class);
        $this->app->bind(PaymentServiceInterface::class,PaymentService::class);
        $this->app->bind(PaymentGatewayInterface::class,PaymobService::class);
        $this->app->bind(WatchlistServiceInterface::class,WatchlistService::class);
        $this->app->bind(AuctionServiceInterface::class,AuctionService::class);
        $this->app->bind(BidServiceInterface::class,BidService::class);
        $this->app->bind(AnalyticsServiceInterface::class,AnalyticsService::class);
        $this->app->bind(CustomerManagementServiceInterface::class,CustomerManagementService::class);
        $this->app->bind(LeaderboardServiceInterface::class,LeaderboardService::class);
        $this->app->bind(NotificationServiceInterface::class,NotificationService::class);
        $this->app->bind(PayAuctionServiceInterface::class,PayAuctionService::class);
        $this->app->bind(ProfileServiceInterface::class,ProfileService::class);
        $this->app->bind(UserStatsServiceInterface::class,UserStatsService::class);


    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (!app()->runningInConsole() || in_array('l5-swagger:generate', $_SERVER['argv'] ?? [], true)) { config(['l5-swagger.defaults.scanOptions.analyser' => new \OpenApi\Analysers\ReflectionAnalyser([new \OpenApi\Analysers\AttributeAnnotationFactory(), new \OpenApi\Analysers\DocBlockAnnotationFactory()])]); }
        DB::listen(function ($query) {
          logger($query->sql);
      });
    }
}
