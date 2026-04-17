<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class ResiController extends Controller
{
    public function index()
    {
        return view('cek-resi');
    }

    public function cek(Request $request)
    {
        $request->validate([
            'kurir'  => 'required|string',
            'resi'   => 'required|string',
        ]);

        $client = new Client();

        try {
            $response = $client->request('GET', 'https://api.binderbyte.com/v1/track', [
                'query' => [
                    'api_key' => env('BINDERBYTE_API_KEY'),
                    'courier' => $request->kurir,
                    'awb'     => $request->resi,
                ],
            ]);

            $data = json_decode($response->getBody(), true);

            return view('cek-resi', compact('data'))->with([
                'kurir' => $request->kurir,
                'resi'  => $request->resi,
            ]);

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal mengambil data: ' . $e->getMessage()]);
        }
    }
}