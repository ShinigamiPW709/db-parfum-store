<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Database;
use App\Services\BiteshipService;

class ShippingApiController extends Controller
{
    /**
     * Search destination areas via Biteship Maps API
     * GET /api/shipping/areas?q=...
     */
    public function areas(): void
    {
        $query = trim($_GET['q'] ?? '');
        if (strlen($query) < 3) {
            $this->json(['success' => true, 'areas' => []]);
            return;
        }

        $biteship = BiteshipService::getInstance();
        $areas = $biteship->searchAreas($query);

        $results = [];
        foreach ($areas as $a) {
            $results[] = [
                'id' => $a['id'],
                'name' => $a['name'],
                'postal_code' => $a['postal_code'] ?? '',
                'city' => $a['administrative_division_level_2_name'] ?? '',
                'province' => $a['administrative_division_level_1_name'] ?? '',
                'district' => $a['administrative_division_level_3_name'] ?? ''
            ];
        }

        $this->json([
            'success' => true,
            'areas' => $results
        ]);
    }

    /**
     * Calculate shipping rates
     * POST /api/shipping/rates
     */
    public function rates(): void
    {
        $areaId = trim($_POST['area_id'] ?? '');
        $postalCode = isset($_POST['postal_code']) ? (int)$_POST['postal_code'] : null;

        if (empty($areaId)) {
            $this->json(['success' => false, 'message' => 'Area tujuan belum dipilih.'], 400);
            return;
        }

        // Calculate total weight and total value from cart session
        $keranjang = Session::get('keranjang', []);
        $totalWeight = 0;
        $totalValue = 0;

        if (!empty($keranjang)) {
            $db = Database::getInstance();
            foreach ($keranjang as $varianId => $jumlah) {
                $v = $db->fetch("SELECT harga, berat_gram FROM varian WHERE varian_id = ?", [$varianId]);
                if ($v) {
                    $w = (int)($v->berat_gram ?? 150);
                    $totalWeight += $w * (int)$jumlah;
                    $totalValue += (float)$v->harga * (int)$jumlah;
                }
            }
        }

        // Minimum package weight 100g
        if ($totalWeight <= 0) $totalWeight = 250;
        if ($totalValue <= 0) $totalValue = 100000;

        $biteship = BiteshipService::getInstance();
        $rates = $biteship->getRates($areaId, $totalWeight, $totalValue, ['jne', 'sicepat', 'jnt'], $postalCode);

        $this->json([
            'success' => true,
            'rates' => $rates,
            'total_weight_gram' => $totalWeight,
            'total_weight_kg' => round($totalWeight / 1000, 2)
        ]);
    }
}
