<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;

class SettingController extends Controller
{
public function edit()
{
    return view('admin.settings.edit', [
        'values' => Setting::pluck('value', 'key'),
    ]);
}

public function update(SettingRequest $request)
{
    foreach ($request->validated() as $key => $value) {
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    return back()->with('success', 'Paramètres enregistrés.');
}
}
