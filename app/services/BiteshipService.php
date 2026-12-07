<?php
namespace App\Services;

use App\Config\Env;
use App\Core\Database;

class BiteshipService
{
    private static ?BiteshipService $instance = null;
    private string $apiKey;
    private bool $isProduction;
    private string $baseUrl = 'https://api.biteship.com';

    private string $originName;
    private string $originPhone;
    private string $originAddress;
    private string $originPostalCode;
    private string $originAreaId;

    public function __construct()
    {
        $this->apiKey = Env::get('BITESHIP_API_KEY', '');
        $this->isProduction = (bool)Env::get('BITESHIP_IS_PRODUCTION', false);

        // Load origin from DB if available, otherwise from env
        $this->loadOriginSettings();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function loadOriginSettings(): void
    {
        $this->originName = Env::get('BITESHIP_ORIGIN_NAME', 'DB STR');
        $this->originPhone = Env::get('BITESHIP_ORIGIN_PHONE', '085758470465');
        $this->originAddress = Env::get('BITESHIP_ORIGIN_ADDRESS', 'kp Pulo jahe RT 009 RW 005 no 251');
        $this->originPostalCode = Env::get('BITESHIP_ORIGIN_POSTAL_CODE', '13930');
        $this->originAreaId = Env::get('BITESHIP_ORIGIN_AREA_ID', 'IDNP6IDNC149IDND846IDZ13930');

        try {
            $db = Database::getInstance();
            $rows = $db->fetchAll("SELECT `key`, `value` FROM pengaturan_website WHERE `key` LIKE 'biteship_%'");
            foreach ($rows as $row) {
                if ($row->key === 'biteship_origin_name' && !empty($row->value)) $this->originName = $row->value;
                if ($row->key === 'biteship_origin_phone' && !empty($row->value)) $this->originPhone = $row->value;
                if ($row->key === 'biteship_origin_address' && !empty($row->value)) $this->originAddress = $row->value;
                if ($row->key === 'biteship_origin_postal_code' && !empty($row->value)) $this->originPostalCode = $row->value;
                if ($row->key === 'biteship_origin_area_id' && !empty($row->value)) $this->originAreaId = $row->value;
            }
        } catch (\Throwable $e) {
            // Fallback to env
        }
    }

    /**
     * Search areas using Biteship Maps API
     */
    public function searchAreas(string $query): array
    {
        $query = trim($query);
        if (strlen($query) < 3) {
            return [];
        }

        $endpoint = '/v1/maps/areas?countries=ID&input=' . urlencode($query) . '&type=single';
        $res = $this->makeRequest('GET', $endpoint);

        if (!empty($res['areas'])) {
            return $res['areas'];
        }

        return [];
    }

    /**
     * Calculate courier rates
     */
    public function getRates(string $destinationAreaId, int $totalWeightGram, int $totalValue, array $couriers = ['jne', 'sicepat', 'jnt'], ?int $postalCode = null): array
    {
        $weight = max(100, $totalWeightGram);
        $value = max(10000, $totalValue);

        $payload = [
            'origin_area_id' => $this->originAreaId,
            'destination_area_id' => $destinationAreaId,
            'couriers' => implode(',', $couriers),
            'items' => [
                [
                    'name' => 'Parfum & Decant',
                    'description' => 'Produk wewangian botol kaca aman',
                    'value' => $value,
                    'length' => 12,
                    'width' => 10,
                    'height' => 8,
                    'weight' => $weight,
                    'quantity' => 1
                ]
            ]
        ];

        $res = $this->makeRequest('POST', '/v1/rates/couriers', $payload);

        if (!empty($res['success']) && !empty($res['pricing'])) {
            $rates = [];
            foreach ($res['pricing'] as $p) {
                $rates[] = [
                    'courier_code' => $p['courier_code'] ?? ($p['courier_name'] ?? 'courier'),
                    'courier_name' => strtoupper($p['courier_name'] ?? 'Kurir'),
                    'service_name' => $p['courier_service_name'] ?? ($p['service_type'] ?? 'Regular'),
                    'service_code' => $p['courier_service_code'] ?? 'reg',
                    'price' => (int)($p['price'] ?? 0),
                    'etd' => $p['duration'] ?? '1-3 hari',
                    'type' => $p['type'] ?? 'standard',
                    'description' => $p['description'] ?? ''
                ];
            }
            return $rates;
        }

        // Graceful Fallback if Biteship returns balance error or no rates
        return $this->getFallbackRates($weight, $destinationAreaId);
    }

    /**
     * Fallback rates generator (ensures checkout never halts if balance runs out)
     */
    private function getFallbackRates(int $weightGram, string $destinationAreaId): array
    {
        $weightKg = max(1, (int)ceil($weightGram / 1000));
        
        $baseJne = 12000 * $weightKg;
        $baseSicepat = 11000 * $weightKg;
        $baseJnt = 13000 * $weightKg;
        $baseYes = 24000 * $weightKg;

        return [
            [
                'courier_code' => 'jne',
                'courier_name' => 'JNE',
                'service_name' => 'Reguler (REG)',
                'service_code' => 'reg',
                'price' => $baseJne,
                'etd' => '2-3 hari',
                'type' => 'standard',
                'description' => 'Layanan reguler JNE'
            ],
            [
                'courier_code' => 'sicepat',
                'courier_name' => 'SICEPAT',
                'service_name' => 'SiUntung (REG)',
                'service_code' => 'reg',
                'price' => $baseSicepat,
                'etd' => '1-2 hari',
                'type' => 'standard',
                'description' => 'Pengiriman cepat SiCepat'
            ],
            [
                'courier_code' => 'jnt',
                'courier_name' => 'J&T',
                'service_name' => 'EZ (Reguler)',
                'service_code' => 'ez',
                'price' => $baseJnt,
                'etd' => '1-3 hari',
                'type' => 'standard',
                'description' => 'Layanan standar J&T Express'
            ],
            [
                'courier_code' => 'jne',
                'courier_name' => 'JNE',
                'service_name' => 'Yakin Esok Sampai (YES)',
                'service_code' => 'yes',
                'price' => $baseYes,
                'etd' => '1 hari',
                'type' => 'express',
                'description' => 'Layanan ekspres 1 hari sampai'
            ]
        ];
    }

    /**
     * Create Order & Request Pickup
     */
    public function createOrder(
        string $destinationName,
        string $destinationPhone,
        string $destinationAddress,
        int $destinationPostalCode,
        string $courierCompany,
        string $courierType,
        array $items,
        ?string $note = null
    ): array {
        $biteshipItems = [];
        $totalWeight = 0;
        foreach ($items as $item) {
            $w = max(50, (int)($item['weight'] ?? 150));
            $totalWeight += $w * (int)($item['quantity'] ?? 1);
            $biteshipItems[] = [
                'name' => $item['name'] ?? 'Parfum',
                'description' => $item['description'] ?? 'Parfum Fragrance',
                'value' => (int)($item['value'] ?? 100000),
                'quantity' => (int)($item['quantity'] ?? 1),
                'weight' => $w,
                'length' => 10,
                'width' => 10,
                'height' => 10
            ];
        }

        $payload = [
            'shipper_contact_name' => $this->originName,
            'shipper_contact_phone' => $this->originPhone,
            'origin_contact_name' => $this->originName,
            'origin_contact_phone' => $this->originPhone,
            'origin_address' => $this->originAddress,
            'origin_postal_code' => (int)$this->originPostalCode,
            'destination_contact_name' => $destinationName,
            'destination_contact_phone' => $destinationPhone,
            'destination_address' => $destinationAddress,
            'destination_postal_code' => (int)$destinationPostalCode,
            'destination_note' => $note ?? 'Harap berhati-hati, isi parfum botol kaca',
            'courier_company' => strtolower($courierCompany),
            'courier_type' => strtolower($courierType),
            'delivery_type' => 'now',
            'items' => $biteshipItems
        ];

        return $this->makeRequest('POST', '/v1/orders', $payload);
    }

    /**
     * Get order details
     */
    public function getOrder(string $orderId): array
    {
        return $this->makeRequest('GET', '/v1/orders/' . urlencode($orderId));
    }

    /**
     * Get live tracking details
     */
    public function getTracking(string $waybillId, string $courierCode): array
    {
        return $this->makeRequest('GET', '/v1/trackings/' . urlencode($waybillId) . '/couriers/' . urlencode(strtolower($courierCode)));
    }

    /**
     * Internal cURL request
     */
    private function makeRequest(string $method, string $endpoint, ?array $body = null): array
    {
        $url = $this->baseUrl . $endpoint;
        $ch = curl_init();

        $headers = [
            'Authorization: ' . $this->apiKey,
            'Content-Type: application/json',
            'Accept: application/json'
        ];

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local environments

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($body !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
            }
        } elseif ($method !== 'GET') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            if ($body !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
            }
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            return [
                'success' => false,
                'error' => 'cURL Error: ' . $curlError
            ];
        }

        $decoded = json_decode($response, true);
        if ($decoded === null) {
            return [
                'success' => false,
                'error' => 'Invalid JSON response from Biteship',
                'raw' => $response,
                'http_code' => $httpCode
            ];
        }

        return $decoded;
    }

    public function getOriginInfo(): array
    {
        return [
            'name' => $this->originName,
            'phone' => $this->originPhone,
            'address' => $this->originAddress,
            'postal_code' => $this->originPostalCode,
            'area_id' => $this->originAreaId
        ];
    }
}
