<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'exchangeRate' => StoreSetting::where('key', 'usd_khr_rate')->value('value'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'usd_khr_rate' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        StoreSetting::updateOrCreate(
            ['key' => 'usd_khr_rate'],
            ['value' => (string) $data['usd_khr_rate']],
        );

        return redirect()->route('admin.settings.edit')->with('success', 'បានរក្សាទុកអត្រាប្តូរប្រាក់ USD/KHR។');
    }
}
