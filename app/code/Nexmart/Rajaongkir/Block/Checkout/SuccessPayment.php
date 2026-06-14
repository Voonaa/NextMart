<?php
namespace Nexmart\Rajaongkir\Block\Checkout;

use Magento\Framework\View\Element\Template;
use Magento\Checkout\Model\Session as CheckoutSession;

class SuccessPayment extends Template
{
    protected $checkoutSession;

    public function __construct(
        Template\Context $context,
        CheckoutSession $checkoutSession,
        array $data = []
    ) {
        $this->checkoutSession = $checkoutSession;
        parent::__construct($context, $data);
    }

    public function getOrder()
    {
        return $this->checkoutSession->getLastRealOrder();
    }

    public function isBankTransfer()
    {
        $order = $this->getOrder();
        if ($order && $order->getId()) {
            $payment = $order->getPayment();
            if ($payment) {
                return $payment->getMethod() === 'banktransfer';
            }
        }
        return false;
    }
}
