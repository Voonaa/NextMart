<?php
namespace Nexmart\Rajaongkir\Model\Source;

class AccountType implements \Magento\Framework\Data\OptionSourceInterface
{
    public function toOptionArray()
    {
        return [
            ['value' => 'starter', 'label' => __('Starter (Free - JNE, POS, TIKI)')],
            ['value' => 'basic', 'label' => __('Basic (JNE, POS, TIKI, J&T, SiCepat, Wahana, etc.)')],
            ['value' => 'pro', 'label' => __('Pro (Supports Subdistrict level shipping)')]
        ];
    }
}
