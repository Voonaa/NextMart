<?php
namespace Nexmart\Rajaongkir\Model\Source;

use Magento\Framework\Module\Dir\Reader as ModuleDirReader;

class SourceCities implements \Magento\Framework\Data\OptionSourceInterface
{
    protected $moduleDirReader;

    public function __construct(ModuleDirReader $moduleDirReader)
    {
        $this->moduleDirReader = $moduleDirReader;
    }

    public function toOptionArray()
    {
        $options = [];
        $etcDir = $this->moduleDirReader->getModuleDir('', 'Nexmart_Rajaongkir') . '/etc';
        $jsonPath = $etcDir . '/cities.json';

        if (file_exists($jsonPath)) {
            $data = json_decode(file_get_contents($jsonPath), true);
            if (is_array($data)) {
                foreach ($data as $city) {
                    $cityId   = $city['city_id'] ?? '';
                    $cityName = $city['city_name'] ?? '';
                    $type     = $city['type'] ?? ''; // Kota atau Kabupaten
                    $province = $city['province'] ?? '';
                    
                    if ($cityId && $cityName) {
                        $label = $type . ' ' . $cityName . ' (' . $province . ')';
                        $options[] = [
                            'value' => $cityId,
                            'label' => $label
                        ];
                    }
                }
            }
        }

        if (empty($options)) {
            // Default jika cities.json belum diunduh
            $options[] = ['value' => '457', 'label' => 'Kota Tangerang Selatan (Banten) - Default'];
        } else {
            // Urutkan berdasarkan abjad label
            usort($options, function($a, $b) {
                return strcmp($a['label'], $b['label']);
            });
        }

        return $options;
    }
}
