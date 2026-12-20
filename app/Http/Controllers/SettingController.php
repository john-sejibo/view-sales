<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('settings');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:120'],
            'business_phone' => ['nullable', 'string', 'max:40'],
            'business_address' => ['nullable', 'string', 'max:200'],
            'currency' => ['required', 'string', 'max:8'],
            'admin_email' => ['required', 'email', 'max:150'],
        ]);
        $data['low_stock_email'] = $request->boolean('low_stock_email') ? '1' : '0';

        foreach ($data as $key => $value) {
            Setting::put($key, (string) $value);
        }
        AuditLog::record('updated', null, null, ['settings' => array_keys($data)]);

        return back()->with('success', 'Settings saved.');
    }
}
