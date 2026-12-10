<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RajaOngkirController extends Controller
{
    public function getProvinces()
    {
        $response = Http::withoutVerifying()->withHeaders([
            'key' => env('RAJAONGKIR_API_KEY')
        ])->get(env('RAJAONGKIR_BASE_URL') . '/destination/province');

        $data = $response->json()['data'] ?? [];

        $results = array_map(function ($item) {
            return [
                'province_id' => $item['id'],
                'province'    => $item['name'],
            ];
        }, $data);

        return response()->json([
            'rajaongkir' => [
                'status' => [
                    'code'        => 200,
                    'description' => 'OK'
                ],
                'results' => $results
            ]
        ]);
    }

    public function getCities(Request $request)
    {
        $provinceId = $request->input('province_id');
        $response = Http::withoutVerifying()->withHeaders([
            'key' => env('RAJAONGKIR_API_KEY')
        ])->get(env('RAJAONGKIR_BASE_URL') . '/destination/city/' . $provinceId);

        $data = $response->json()['data'] ?? [];

        $results = array_map(function ($item) {
            return [
                'city_id'   => $item['id'],
                'city_name' => $item['name'],
                'type'      => '',
            ];
        }, $data);

        return response()->json([
            'rajaongkir' => [
                'status' => [
                    'code'        => 200,
                    'description' => 'OK'
                ],
                'results' => $results
            ]
        ]);
    }

    public function getCost(Request $request)
    {
        $response = Http::withoutVerifying()->asForm()->withHeaders([
            'key' => env('RAJAONGKIR_API_KEY')
        ])->post(env('RAJAONGKIR_BASE_URL') . '/calculate/domestic-cost', [
            'origin'      => $request->input('origin'),
            'destination' => $request->input('destination'),
            'weight'      => $request->input('weight'),
            'courier'     => $request->input('courier'),
        ]);

        $data = $response->json()['data'] ?? [];
        $costs = [];

        foreach ($data as $item) {
            $costs[] = [
                'service'     => $item['service'] ?? 'REG',
                'description' => $item['description'] ?? '',
                'cost'        => [
                    [
                        'value' => $item['cost'] ?? 0,
                        'etd'   => $item['etd'] ?? '-',
                    ]
                ]
            ];
        }

        return response()->json([
            'rajaongkir' => [
                'status' => [
                    'code'        => 200,
                    'description' => 'OK'
                ],
                'results' => [
                    [
                        'costs' => $costs
                    ]
                ]
            ]
        ]);
    }
}
