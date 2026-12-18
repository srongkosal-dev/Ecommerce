<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['groups' => config('shop.groups')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (config('shop.groups') as $fields) {
            foreach ($fields as $key => [, $type]) {
                $rules[$key] = match ($type) {
                    'number' => ['required', 'numeric', 'min:0', 'max:100000'],
                    'email' => ['nullable', 'email', 'max:160'],
                    'url' => ['nullable', 'url', 'max:255'],
                    'bool' => ['boolean'],
                    default => ['nullable', 'string', 'max:500'],
                };
            }
        }
        $data = $request->validate($rules);

        if (! $request->boolean('payment_khqr') && ! $request->boolean('payment_cod') && ! $request->boolean('payment_aba')) {
            return back()->withErrors(['payment_cod' => 'Keep at least one payment method switched on.'])->withInput();
        }
        foreach (config('shop.groups') as $fields) {
            foreach ($fields as $key => [, $type]) {
                if ($type === 'bool') {
                    $data[$key] = $request->boolean($key) ? 1 : 0;
                }
            }
        }

        Setting::write($data);

        return back()->with('success', 'Settings saved.');
    }
}
