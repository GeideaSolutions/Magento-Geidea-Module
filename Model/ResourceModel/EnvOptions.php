<?php

namespace Geidea\Payment\Model\ResourceModel;

use Magento\Framework\Option\ArrayInterface;

class EnvOptions implements ArrayInterface
{
    /**
     * Get options for dropdown
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            [
                'value' => 'EGY-PROD',
                'label' => __('EGY-PROD')
            ],
            [
                'value' => 'UAE-PROD',
                'label' => __('UAE-PROD')
            ],
            [
                'value' => 'KSA-PROD',
                'label' => __('KSA-PROD')
            ],
        ];
    }
}
