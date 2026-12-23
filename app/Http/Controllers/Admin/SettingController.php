<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use App\Support\PortalMedia;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingController extends Controller
{
    private const KEYS = ['rector_name', 'rector_photo', 'sambutan', 'visi', 'misi'];

    public function index(): View
    {
        $settings = Setting::whereIn('key', self::KEYS)->pluck('value', 'key');

        $form = [
            'rector_name' => $settings->get('rector_name') ?? 'Rektor Universitas Maritim Samudra Khatulistiwa',
            'rector_photo' => $settings->get('rector_photo'),
            'sambutan' => (string) $settings->get('sambutan', ''),
            'visi' => (string) $settings->get('visi', ''),
            'misi' => (string) $settings->get('misi', ''),
        ];

        return view('admin.settings.form', compact('form'));
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $oldPhoto = Setting::where('key', 'rector_photo')->value('value');

        if ($request->hasFile('rector_photo')) {
            $data['rector_photo'] = PortalMedia::storeImage(
                $request->file('rector_photo'),
                PortalMedia::RECTOR_PREFIX
            );

            PortalMedia::delete($oldPhoto);
        } else {
            unset($data['rector_photo']);
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->route('admin.pengaturan.index')
            ->with('status', 'Pengaturan berhasil disimpan.');
    }
}
