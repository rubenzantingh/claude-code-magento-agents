<?php declare(strict_types=1);

/**
 * Copyright © 2025 CompanyName. All rights reserved.
 */

namespace CompanyName\FreeShippingBar\Plugin;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Quote\Model\Quote\Address\RateResult\Method;
use Magento\Store\Model\ScopeInterface;
use Psr\Log\LoggerInterface;

class ApplyFreeShipping
{
    private const XML_PATH_ENABLED = 'sales/free_shipping_bar/enabled';
    private const XML_PATH_THRESHOLD = 'sales/free_shipping_bar/threshold';

    /**
     * @param CheckoutSession $checkoutSession
     * @param ScopeConfigInterface $scopeConfig
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly CheckoutSession $checkoutSession,
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Apply free shipping when threshold is reached
     *
     * @param Method $subject
     * @param float|null $result
     * @return float|null
     */
    public function afterGetPrice(Method $subject, ?float $result): ?float
    {
        if (!$this->isEnabled()) {
            return $result;
        }

        try {
            if ($this->isThresholdReached()) {
                // Set shipping price to 0 when threshold is reached
                return 0.0;
            }
        } catch (LocalizedException | NoSuchEntityException $e) {
            $this->logger->error(
                'Free Shipping Bar: Error checking threshold',
                ['exception' => $e->getMessage()]
            );
        }

        return $result;
    }

    /**
     * Check if module is enabled
     *
     * @return bool
     */
    private function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get free shipping threshold
     *
     * @return float
     */
    private function getThreshold(): float
    {
        return (float) $this->scopeConfig->getValue(
            self::XML_PATH_THRESHOLD,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get current cart subtotal
     *
     * @return float
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    private function getCurrentTotal(): float
    {
        $quote = $this->checkoutSession->getQuote();
        return (float) $quote->getSubtotal();
    }

    /**
     * Check if threshold is reached
     *
     * @return bool
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    private function isThresholdReached(): bool
    {
        $threshold = $this->getThreshold();
        $currentTotal = $this->getCurrentTotal();

        return $currentTotal >= $threshold && $threshold > 0;
    }
}
