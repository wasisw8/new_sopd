<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PostDetail;
use App\Models\PostHeader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LegacyPosApiController extends Controller
{
    public function insertDataIntoDatabase(Request $request): JsonResponse
    {
        $raw = $request->input('data');
        $rows = is_string($raw) ? json_decode($raw, true) : $raw;
        if (! is_array($rows)) {
            return response()->json(['success' => false, 'message' => 'Format payload data tidak valid.'], 422);
        }

        $count = 0;
        foreach ($rows as $row) {
            if (empty($row['TransNo'])) {
                continue;
            }
            PostHeader::updateOrCreate(
                ['TransNo' => $row['TransNo']],
                [
                    'npwpd' => $row['npwpd'] ?? null,
                    'nama_restoran' => $row['nama_restoran'] ?? null,
                    'date' => $row['date'] ?? now(),
                    'Total' => (int) ($row['Total'] ?? 0),
                ]
            );
            $count++;
        }

        return response()->json([
            'success' => true,
            'message' => 'Insert Data Success !!',
            'inserted' => $count,
        ]);
    }

    public function insertDataIntoDatabaseDetail(Request $request): JsonResponse
    {
        $raw = $request->input('data');
        $rows = is_string($raw) ? json_decode($raw, true) : $raw;
        if (! is_array($rows)) {
            return response()->json(['success' => false, 'message' => 'Format payload data tidak valid.'], 422);
        }

        $count = 0;
        foreach ($rows as $row) {
            if (empty($row['TransNo'])) {
                continue;
            }
            PostDetail::create([
                'TransNo' => $row['TransNo'],
                'MenuName' => $row['MenuName'] ?? '',
                'Quantity' => (int) ($row['Quantity'] ?? 1),
                'Price' => (int) ($row['Price'] ?? 0),
                'Jumlah' => (int) ($row['Total'] ?? $row['Jumlah'] ?? 0),
            ]);
            $count++;
        }

        return response()->json([
            'success' => true,
            'message' => 'Insert Data Success !!',
            'inserted' => $count,
        ]);
    }
}
