<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function index()
    {
        return view('otp');
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'length' => ['required', 'in:4,6'],
        ]);

        $length = (int) $validated['length'];

        $otp = '';
        for ($i = 0; $i < $length; $i++) {
            $otp .= random_int(0, 9);
        }

        return response()->json(['otp' => $otp]);
    }
}
