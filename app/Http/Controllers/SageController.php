<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SageController extends Controller
{
public function redirectToSage()
{
    $query = http_build_query([
        'response_type' => 'code',
        'client_id'     => 'a30eb717-39e7-c310-d360-641b83950ce0/c552220c-7015-444f-a910-2663c35ed9bf',
        'redirect_uri'  => env('SAGE_REDIRECT_URI'),
        'scope'         => 'full_access',
    ]);

    return redirect('https://www.sageone.com/oauth2/auth/central?' . $query);
}

 
public function handleCallback(Request $request)
{
    if (!$request->has('code')) {
        return response()->json(['error' => 'No code returned from Sage']);
    }

    $response = Http::asForm()->post('https://oauth.accounting.sage.com/token', [
        'grant_type'    => 'authorization_code',
        'code'          => $request->code,
        'redirect_uri'  => env('SAGE_REDIRECT_URI'),
        'client_id'     => env('SAGE_CLIENT_ID'),
        'client_secret' => env('SAGE_CLIENT_SECRET'),
    ]);

    if ($response->failed()) {
        return response()->json(['error' => $response->body()]);
    }

    $tokenData = $response->json();

    // Store access_token & refresh_token in DB or config
    // Example:
    \Log::info('Sage Tokens', $tokenData);

    return response()->json([
        'message' => 'Sage connected successfully!',
        'tokens'  => $tokenData
    ]);
}



}
