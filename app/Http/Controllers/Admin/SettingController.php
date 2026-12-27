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
        return view('admin.settings.contact', [
            'whatsapp' => Setting::get('whatsapp'),
            'email' => Setting::get('email'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        Setting::set('whatsapp', $validated['whatsapp'] ?: null);
        Setting::set('email', $validated['email'] ?: null);

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan kontak disimpan.');
    }
}
