<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserViewSetting;
use App\Services\UserViewConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminViewConfigController extends Controller
{
    public function index(UserViewConfigService $viewConfig): View
    {
        $settings = $viewConfig->allSettings();

        return view('admin.views.index', compact('settings'));
    }

    public function update(
        Request $request,
        UserViewSetting $viewSetting,
        UserViewConfigService $viewConfig
    ): RedirectResponse {
        $viewSetting->update([
            'visible_in_nav' => $request->boolean('visible_in_nav'),
            'accessible_to_guests' => $request->boolean('accessible_to_guests'),
            'accessible_to_users' => $request->boolean('accessible_to_users'),
            'updated_by' => $request->user()->id,
        ]);

        $viewConfig->clearCache();

        return redirect()
            ->route('admin.views.index')
            ->with('success', __('Configuración de la vista «:name» actualizada correctamente.', ['name' => __($viewSetting->name)]));
    }
}
