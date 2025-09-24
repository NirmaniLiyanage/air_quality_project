<?php

namespace App\Actions\Fortify;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class CustomLoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        // Optional: Clear previously stored 'intended' URL
        $request->session()->forget('url.intended');

        // Always redirect to device-map
        return redirect('/device-map');
    }
}
