<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\Product;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    /** Cambodian sides featured on the About page. */
    private const LOCAL_TEAMS = ['cambodia', 'phnom-penh-crown-fc', 'visakha-fc', 'boeung-ket-fc', 'pkr-svay-rieng'];

    public function about(): View
    {
        return view('pages.about', [
            'productCount' => Product::active()->count(),
            'teamCount' => Team::count(),
            'localTeams' => Team::whereIn('slug', self::LOCAL_TEAMS)->orderBy('sort_order')->get(),
            'paymentMethods' => Order::paymentMethods(),
        ]);
    }

    public function help(): View
    {
        return view('pages.help');
    }

    public function sizeGuide(): View
    {
        return view('pages.size-guide');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        ContactMessage::create($data);

        return back()->with('success', 'Thanks, '.$data['name'].'! Our team will reply within one business day.');
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('newsletter', ['email' => ['required', 'email', 'max:160']]);

        $created = NewsletterSubscriber::firstOrCreate(['email' => strtolower($data['email'])])->wasRecentlyCreated;

        return back()->with('newsletter', $created ? 'You are in! Watch your inbox for drops and offers.' : 'You are already subscribed. Thanks!');
    }
}
