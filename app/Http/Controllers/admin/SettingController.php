<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public $route = 'admin.setting';

    public function index()
    {
        $data = Setting::find(1);

        // Prevent: Attempt to read property "w_time_status" on null
        if (!$data) {
            $data = Setting::create([
                'withdraw_charge' => 0,
                'whatsapp' => '',
                'site_name' => '',
                'minimum_withdraw' => 0,
                'maximum_withdraw' => 0,
                'w_time_status' => 'inactive',
                'checkin' => 0,
                'registration_bonus' => 0,
                'total_member_register_reword' => 0,
                'total_member_register_reword_amount' => 0,
                'service' => '',
                'photo' => null,
            ]);
        }

        $adminPath      = env('ADMIN_PATH', 'admin-ys');
        $adminLoginPath = env('ADMIN_LOGIN_PATH', 'admin-co355');

        return view('admin.pages.setting.index', compact('data', 'adminPath', 'adminLoginPath'));
    }

    public function insert_or_update(Request $request)
    {
        $validate = Validator::make($request->all(), [
           'withdraw_charge'                    => 'required',
           'maximum_withdraw'                   => 'required',
           'minimum_withdraw'                   => 'required',
           'site_name'                          => 'required',
           'checkin'                            => 'required',
           'w_time_status'                      => 'required',
           'registration_bonus'                 => 'required',
           'total_member_register_reword'       => 'required',
           'total_member_register_reword_amount'=> 'required',
           'admin_path'                         => 'required|alpha_dash|min:5',
           'admin_login_path'                   => 'required|alpha_dash|min:5',
        ]);

        if ($validate->fails()){
            return redirect()->route($this->route.'.index')->withErrors($validate->errors());
        }

        // Update .env file with new admin paths
        $adminPath      = $request->admin_path;
        $adminLoginPath = $request->admin_login_path;
        $this->updateEnv('ADMIN_PATH', $adminPath);
        $this->updateEnv('ADMIN_LOGIN_PATH', $adminLoginPath);

        $model = Setting::find(1);
        if (!$model) {
            $model = Setting::create([
                'withdraw_charge' => $request->withdraw_charge ?? 0,
                'whatsapp' => $request->whatsapp ?? '',
                'site_name' => $request->site_name ?? '',
                'minimum_withdraw' => $request->minimum_withdraw ?? 0,
                'maximum_withdraw' => $request->maximum_withdraw ?? 0,
                'w_time_status' => $request->w_time_status ?? 'inactive',
                'checkin' => $request->checkin ?? 0,
                'registration_bonus' => $request->registration_bonus ?? 0,
                'total_member_register_reword' => $request->total_member_register_reword ?? 0,
                'total_member_register_reword_amount' => $request->total_member_register_reword_amount ?? 0,
                'service' => $request->service ?? '',
                'photo' => null,
            ]);
        }
        $model->withdraw_charge                     = $request->withdraw_charge;
        $model->whatsapp                            = $request->whatsapp;
        $model->site_name                           = $request->site_name;
        $model->minimum_withdraw                    = $request->minimum_withdraw;
        $model->maximum_withdraw                    = $request->maximum_withdraw;
        $model->w_time_status                       = $request->w_time_status;
        $model->checkin                             = $request->checkin;
        $model->registration_bonus                  = $request->registration_bonus;
        $model->total_member_register_reword_amount = $request->total_member_register_reword_amount;
        $model->total_member_register_reword        = $request->total_member_register_reword;
        $model->service                             = $request->service;

        $path = uploadImage(false ,$request, 'photo', 'upload/package/', 200, 200 ,$model->photo);
        $model->photo = $path ?? $model->photo;

        $model->update();

        // Clear route & config cache so the new path takes effect immediately
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');

        // Redirect to the NEW admin settings page URL (because the old prefix is now gone)
        $newSettingUrl = url($adminPath . '/setting') . '?success=Settings+Updated+Successfully';

        return redirect()->away($newSettingUrl);
    }

    /**
     * Update a single key in the .env file.
     */
    private function updateEnv(string $key, string $value): void
    {
        $envPath = base_path('.env');
        $contents = file_get_contents($envPath);

        $escaped = preg_quote('='.env($key, ''), '/');

        if (preg_match("/^{$key}{$escaped}$/m", $contents)) {
            // Key exists – replace value
            $contents = preg_replace(
                "/^{$key}=.*/m",
                "{$key}={$value}",
                $contents
            );
        } else {
            // Key not found – append
            $contents .= PHP_EOL . "{$key}={$value}";
        }

        file_put_contents($envPath, $contents);
    }
}
