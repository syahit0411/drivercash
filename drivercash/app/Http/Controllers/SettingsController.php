<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use App\Models\MaximWalletSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $walletSetting = $user->maximWalletSetting ?? new MaximWalletSetting(['initial_balance' => 0]);
        $categories = $user->expenseCategories()->orderBy('name')->get();
        $currentLocale = App::getLocale();

        $languages = [
            'id' => ['label' => 'Indonesia', 'native' => 'Bahasa Indonesia', 'code' => 'ID'],
            'en' => ['label' => 'English', 'native' => 'English (US/Global)', 'code' => 'EN'],
            'es' => ['label' => 'Español', 'native' => 'Español', 'code' => 'ES'],
            'pt' => ['label' => 'Português', 'native' => 'Português', 'code' => 'PT'],
            'fr' => ['label' => 'Français', 'native' => 'Français', 'code' => 'FR'],
            'de' => ['label' => 'Deutsch', 'native' => 'Deutsch', 'code' => 'DE'],
        ];

        return view('settings.index', compact('walletSetting', 'categories', 'currentLocale', 'languages'));
    }

    public function updateLocale(Request $request)
    {
        $validated = $request->validate([
            'locale' => 'required|in:' . implode(',', SetLocale::SUPPORTED_LOCALES),
        ]);

        $locale = $validated['locale'];
        if ($request->user()) {
            $request->user()->update(['locale' => $locale]);
        }
        $request->session()->put('drivercash_locale', $locale);
        App::setLocale($locale);

        return redirect()->route('settings.index')
            ->withCookie(cookie('drivercash_locale', $locale, 60 * 24 * 365))
            ->with('success', __('modules.settings_extra.locale_updated'));
    }

    public function tutorial()
    {
        return view('settings.tutorial');
    }

    public function helpCenter()
    {
        return view('settings.help-center');
    }

    public function faq()
    {
        return view('settings.faq');
    }

    public function terms()
    {
        return view('settings.terms');
    }

    public function privacy()
    {
        return view('settings.privacy');
    }

    public function about()
    {
        return view('settings.about');
    }

    public function rating(Request $request)
    {
        $savedRating = $request->session()->get('drivercash_last_rating');
        return view('settings.rating', compact('savedRating'));
    }

    public function storeRating(Request $request)
    {
        $validated = $request->validate([
            'stars' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $ratingPayload = [
            'user_id' => $request->user()->id,
            'stars' => (int) $validated['stars'],
            'feedback' => $validated['feedback'] ?? null,
            'submitted_at' => now()->toDateTimeString(),
        ];

        Log::info('DriverCash user rating submitted', $ratingPayload);
        $request->session()->put('drivercash_last_rating', $ratingPayload);

        return redirect()->route('settings.rating')
            ->with('success', __('support.rating_success', ['stars' => $validated['stars']]));
    }

    public function resetHistory(Request $request)
    {
        $user = $request->user();

        DB::transaction(function () use ($user) {
            // Hapus riwayat alokasi dulu (FK constraint)
            \App\Models\AllocationHistory::where('user_id', $user->id)->delete();

            $user->incomeEntries()->delete();
            $user->expenses()->delete();
            $user->maximWalletTransactions()->delete();

            $user->maximWalletSetting()->updateOrCreate(
                ['user_id' => $user->id],
                ['initial_balance' => 0]
            );

            // Reset saldo platform ke 0 (tapi jangan hapus platform-nya)
            $user->driverPlatforms()->update(['initial_balance' => 0]);

            $user->moneyAllocations()->update(['current_amount' => 0]);
        });

        return redirect()->route('settings.index')
            ->with('success', __('modules.settings_extra.history_cleared'));
    }
}
