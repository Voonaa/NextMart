<?php
namespace Nexmart\Rajaongkir\Model\Carrier;

use Magento\Quote\Model\Quote\Address\RateRequest;
use Magento\Shipping\Model\Carrier\AbstractCarrier;
use Magento\Shipping\Model\Carrier\CarrierInterface;

class Rajaongkir extends AbstractCarrier implements CarrierInterface
{
    protected $_code = 'rajaongkir';
    protected $_isFixed = false;

    protected $rateResultFactory;
    protected $rateMethodFactory;
    protected $moduleDirReader;

    public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory $rateErrorFactory,
        \Psr\Log\LoggerInterface $logger,
        \Magento\Shipping\Model\Rate\ResultFactory $rateResultFactory,
        \Magento\Quote\Model\Quote\Address\RateResult\MethodFactory $rateMethodFactory,
        \Magento\Framework\Module\Dir\Reader $moduleDirReader,
        array $data = []
    ) {
        $this->rateResultFactory = $rateResultFactory;
        $this->rateMethodFactory = $rateMethodFactory;
        $this->moduleDirReader   = $moduleDirReader;
        parent::__construct($scopeConfig, $rateErrorFactory, $logger, $data);
    }

    public function collectRates(RateRequest $request)
    {
        if (!$this->isActive()) {
            return false;
        }

        /** @var \Magento\Shipping\Model\Rate\Result $rateResult */
        $rateResult = $this->rateResultFactory->create();

        // 1. Get configuration
        $apiKey         = $this->getConfigData('api_key');
        $accountType    = $this->getConfigData('account_type') ?: 'starter';
        $originCity     = $this->getConfigData('origin_city');
        $allowedCouriers = $this->getConfigData('allowed_couriers') ?: 'jne,pos,tiki';

        if (empty($apiKey)) {
            $this->_logger->warning('RajaOngkir Shipping: API Key is empty.');
            return $rateResult;
        }

        // 2. Determine destination city ID
        $destCityName = $request->getDestCity();
        if (empty($destCityName)) {
            return $rateResult;
        }

        $destCityId = $this->findCityId($destCityName);
        if (!$destCityId) {
            $this->_logger->warning("RajaOngkir Shipping: Destination city '{$destCityName}' not found in cities list.");
            return $rateResult;
        }

        // 3. Determine weight in grams (RajaOngkir expects grams, Magento default is kg)
        $weight = $request->getPackageWeight() ?: 1.0;
        $weightGrams = ceil($weight * 1000);
        if ($weightGrams < 100) {
            $weightGrams = 1000; // default minimum weight
        }

        // 4. Fetch rates for each allowed courier
        $couriers = explode(',', str_replace(' ', '', $allowedCouriers));
        $ratesAdded = 0;
        foreach ($couriers as $courier) {
            $courier = strtolower($courier);
            if (empty($courier)) {
                continue;
            }

            $apiData = $this->callRajaongkirApi($apiKey, $accountType, $originCity, $destCityId, $weightGrams, $courier);
            if ($apiData && isset($apiData['rajaongkir']['status']['code']) && $apiData['rajaongkir']['status']['code'] == 200) {
                $results = $apiData['rajaongkir']['results'] ?? [];
                foreach ($results as $result) {
                    $courierCode = $result['code'] ?? $courier;
                    $costs       = $result['costs'] ?? [];
                    foreach ($costs as $costInfo) {
                        $serviceName = $costInfo['service'] ?? '';
                        $costValue   = $costInfo['cost'][0]['value'] ?? null;
                        $etd         = $costInfo['cost'][0]['etd'] ?? '';

                        if ($costValue === null) {
                            continue;
                        }

                        /** @var \Magento\Quote\Model\Quote\Address\RateResult\Method $method */
                        $method = $this->rateMethodFactory->create();
                        $method->setCarrier($this->_code);
                        $method->setCarrierTitle($this->getConfigData('title'));

                        // Unique method code (e.g. rajaongkir_jne_reg)
                        $methodCode = strtolower($courierCode . '_' . str_replace(' ', '_', $serviceName));
                        $method->setMethod($methodCode);

                        // Title with ETD
                        $etdText = $etd ? " ({$etd} Hari)" : "";
                        $methodTitle = strtoupper($courierCode) . " - " . $serviceName . $etdText;
                        $method->setMethodTitle($methodTitle);

                        $method->setPrice($costValue);
                        $method->setCost($costValue);

                        $rateResult->append($method);
                        $ratesAdded++;
                    }
                }
            } else {
                $statusMsg = $apiData['rajaongkir']['status']['description'] ?? 'Unknown API error';
                $this->_logger->error("RajaOngkir API call failed for courier {$courier}: {$statusMsg}");
            }
        }

        // Fallback: If no rates were added (due to API failure, timeout, or unmatched city),
        // provide a standard fallback rate so checkout is not blocked.
        if ($ratesAdded === 0) {
            $this->_logger->info('RajaOngkir Shipping: No rates fetched. Providing fallback rate.');
            
            /** @var \Magento\Quote\Model\Quote\Address\RateResult\Method $method */
            $method = $this->rateMethodFactory->create();
            $method->setCarrier($this->_code);
            $method->setCarrierTitle($this->getConfigData('title') ?: 'RajaOngkir Shipping');
            
            $method->setMethod('fallback');
            $method->setMethodTitle('Kurir Reguler (Standar)');
            
            $fallbackPrice = 15000; // default fallback price
            $method->setPrice($fallbackPrice);
            $method->setCost($fallbackPrice);
            
            $rateResult->append($method);
        }

        return $rateResult;
    }

    public function getAllowedMethods()
    {
        return [$this->_code => $this->getConfigData('name')];
    }

    private function findCityId($cityName)
    {
        if (empty($cityName)) {
            return null;
        }

        $etcDir = $this->moduleDirReader->getModuleDir('', 'Nexmart_Rajaongkir') . '/etc';
        $jsonPath = $etcDir . '/cities.json';

        if (!file_exists($jsonPath)) {
            return null;
        }

        $cities = json_decode(file_get_contents($jsonPath), true);
        if (!is_array($cities)) {
            return null;
        }

        $searchName = $this->normalizeCityName($cityName);

        // 1. Exact match
        foreach ($cities as $city) {
            $normCity = $this->normalizeCityName($city['city_name']);
            if ($searchName === $normCity) {
                return $city['city_id'];
            }
        }

        // 2. Substring match
        foreach ($cities as $city) {
            $normCity = $this->normalizeCityName($city['city_name']);
            if (stripos($searchName, $normCity) !== false || stripos($normCity, $searchName) !== false) {
                return $city['city_id'];
            }
        }

        // 3. Levenshtein edit distance match (spelling-tolerant correction fallback)
        $bestMatchId = null;
        $lowestDistance = 999;
        foreach ($cities as $city) {
            $normCity = $this->normalizeCityName($city['city_name']);
            $distance = levenshtein($searchName, $normCity);
            if ($distance < $lowestDistance) {
                $lowestDistance = $distance;
                $bestMatchId = $city['city_id'];
            }
        }

        // Only accept if distance is small (e.g. <= 3 character edits)
        if ($bestMatchId !== null && $lowestDistance <= 3) {
            $this->_logger->info("RajaOngkir: Fuzzy matched input '{$cityName}' to city ID {$bestMatchId} with distance {$lowestDistance}");
            return $bestMatchId;
        }

        return null;
    }

    private function normalizeCityName($name)
    {
        $name = strtolower($name);
        $name = str_replace(['kota', 'kabupaten', 'kab.', 'adm.', 'administrasi', ' ', '-', ','], '', $name);
        return trim($name);
    }

    private function callRajaongkirApi($apiKey, $accountType, $originCity, $destCityId, $weightGrams, $courier)
    {
        $endpoint = ($accountType === 'pro') 
            ? 'https://api.rajaongkir.com/api/cost' 
            : 'https://api.rajaongkir.com/starter/cost';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'origin' => $originCity,
            'destination' => $destCityId,
            'weight' => $weightGrams,
            'courier' => $courier
        ]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "key: {$apiKey}",
            "content-type: application/x-www-form-urlencoded"
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            $this->_logger->error("RajaOngkir Curl Error: " . $err);
            return null;
        }

        return json_decode($response, true);
    }
}
