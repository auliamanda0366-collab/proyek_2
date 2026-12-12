<?php

namespace App\Providers;

use App\Models\Pesanan;
use App\Support\StoreProfileConfig;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer(['admin.components.header', 'admin.components.bottom-nav'], function ($view) {
            $notifCount = 0;
            $orderNotifs = collect();

            try {
                $pendingQuery = Pesanan::with(['pelanggan', 'pembayaran', 'detailPesanan.produk'])
                    ->where(function ($q) {
                        $q->whereNull('status_pesanan')
                            ->orWhereNotIn('status_pesanan', [
                                'Menunggu Pembayaran', 'menunggu pembayaran',
                                'Sedang Dibuat', 'sedang dibuat',
                                'Sedang Dirangkai', 'sedang dirangkai',
                                'Dikirim', 'dikirim',
                                'Selesai', 'selesai',
                                'Dibatalkan', 'dibatalkan',
                            ]);
                    })
                    ->where(function ($q) {
                        $q->whereDoesntHave('pembayaran')
                            ->orWhereHas('pembayaran', function ($pq) {
                                $pq->whereNotIn('status_pembayaran', [
                                    'Menunggu bukti', 'menunggu bukti',
                                    'Terverifikasi', 'terverifikasi',
                                    'Lunas', 'lunas',
                                    'Ditolak', 'ditolak',
                                ]);
                            });
                    })
                    ->latest('id_pesanan');

                $notifCount = (clone $pendingQuery)->count();
                $orderNotifs = $pendingQuery->take(5)->get();
            } catch (\Throwable $e) {
                // Abaikan jika tabel atau koneksi database belum siap
            }

            $view->with([
                'adminOrderNotifCount' => $notifCount,
                'adminOrderNotifs' => $orderNotifs,
            ]);
        });

        View::composer('components.bottom-nav', function ($view) {
            $userActiveOrderCount = 0;

            if (session()->has('id_pelanggan')) {
                try {
                    $userActiveOrderCount = Pesanan::where('id_pelanggan', session('id_pelanggan'))
                        ->where(function ($q) {
                            $q->whereNull('status_pesanan')
                                ->orWhereNotIn('status_pesanan', ['Selesai', 'selesai', 'Dibatalkan', 'dibatalkan']);
                        })
                        ->count();
                } catch (\Throwable $e) {
                    // Abaikan jika tabel atau koneksi database belum siap
                }
            }

            $view->with('userActiveOrderCount', $userActiveOrderCount);
        });

        View::composer(['admin.components.header', 'admin.layouts.app', 'components.header'], function ($view) {
            $view->with('storeProfile', StoreProfileConfig::load());
        });
    }
}
