<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Message;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('it');

        $this->forcePublicRootUrlBehindPreviewProxy();

        View::composer('partials.header', function ($view) {
            $user = auth()->user();
            $headerUnreadMessages = 0;
            $headerNotifications = collect();

            if ($user) {
                $headerUnreadMessages = Message::query()
                    ->whereNull('read_at')
                    ->where('sender_id', '!=', $user->id)
                    ->whereHas('conversation', function ($query) use ($user) {
                        $query->where('buyer_id', $user->id)->orWhere('seller_id', $user->id);
                    })
                    ->count();

                $headerNotifications = $user->notifications()->latest()->take(5)->get();
            }

            $view->with([
                'navCategories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
                'headerUnreadMessages' => $headerUnreadMessages,
                'headerNotifications' => $headerNotifications,
            ]);
        });

        View::composer('layouts.admin', function ($view) {
            $view->with('adminOpenReports', Report::where('status', 'open')->count());
        });
    }

    /**
     * When the app runs behind a reverse proxy that forwards the internal
     * host (e.g. 10.x.x.x:3000) and only exposes the public host in the
     * Referer header, build absolute URLs with the public host.
     */
    private function forcePublicRootUrlBehindPreviewProxy(): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        $request = request();
        $host = $request->getHost();

        $isPrivateIp = filter_var($host, FILTER_VALIDATE_IP)
            && ! filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);

        if (! $isPrivateIp) {
            return;
        }

        $referer = $request->headers->get('referer');
        $parts = $referer ? parse_url($referer) : null;

        if (empty($parts['host']) || $parts['host'] === $host) {
            return;
        }

        $scheme = $parts['scheme'] ?? $request->getScheme();
        $port = isset($parts['port']) ? ':'.$parts['port'] : '';

        URL::forceRootUrl($scheme.'://'.$parts['host'].$port);
    }
}
