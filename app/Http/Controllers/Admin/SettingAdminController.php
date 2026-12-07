<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SettingAdminController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::all()->keyBy('setting_key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $inputs = $request->except(['_token', '_method']);

        foreach ($inputs as $key => $value) {
            SystemSetting::set($key, $value);
        }

        AuditLog::log('UPDATE_SETTINGS', 'SYSTEM', 'Konfigurasi profil usaha dan sistem diperbarui.');

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
