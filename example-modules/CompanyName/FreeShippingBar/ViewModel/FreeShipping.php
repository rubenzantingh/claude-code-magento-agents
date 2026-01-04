<?php declare(strict_types=1);

/**
 * Copyright © 2025 CompanyName. All rights reserved.
 */

namespace CompanyName\FreeShippingBar\ViewModel;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;

class FreeShipping implements ArgumentInterface
{
    private const XML_PATH_ENABLED = 'sales/free_shipping_bar/enabled';
    private const XML_PATH_THRESHOLD = 'sales/free_shipping_bar/threshold';
    private const XML_PATH_MESSAGE_BELOW = 'sales/free_shipping_bar/message_below';
    private const XML_PATH_MESSAGE_REACHED = 'sales/free_shipping_bar/message_reached';
    private const XML_PATH_BAR_COLOR = 'sales/free_shipping_bar/bar_color';

    /**
     * @param CheckoutSession $checkoutSession
     * @param ScopeConfigInterface $scopeConfig
     * @param PriceCurrencyInterface $priceCurrency
     */
    public function __construct(
        private readonly CheckoutSession $checkoutSession,
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly PriceCurrencyInterface $priceCurrency
    ) {
    }

    /**
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * @return float
     */
    public function getThreshold(): float
    {
        return (float) $this->scopeConfig->getValue(
            self::XML_PATH_THRESHOLD,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * @return float
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function getCurrentTotal(): float
    {
        $quote = $this->checkoutSession->getQuote();
        return (float) $quote->getSubtotal();
    }

    /**
     * @return float
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function getRemainingAmount(): float
    {
        $remaining = $this->getThreshold() - $this->getCurrentTotal();
        return max(0, $remaining);
    }

    /**
     * @return bool
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function isThresholdReached(): bool
    {
        return $this->getCurrentTotal() >= $this->getThreshold();
    }

    /**
     * @return int
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function getProgressPercentage(): int
    {
        $threshold = $this->getThreshold();
        if ($threshold <= 0) {
            return 100;
        }

        $percentage = ($this->getCurrentTotal() / $threshold) * 100;
        return min(100, (int) round($percentage));
    }

    /**
     * @return string
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function getMessage(): string
    {
        if ($this->isThresholdReached()) {
            return $this->scopeConfig->getValue(
                self::XML_PATH_MESSAGE_REACHED,
                ScopeInterface::SCOPE_STORE
            ) ?? '';
        }

        $message = $this->scopeConfig->getValue(
            self::XML_PATH_MESSAGE_BELOW,
            ScopeInterface::SCOPE_STORE
        ) ?? '';

        $formattedAmount = $this->formatPrice($this->getRemainingAmount());

        return str_replace('{amount}', $formattedAmount, $message);
    }

    /**
     * @param float $amount
     * @return string
     */
    public function formatPrice(float $amount): string
    {
        return $this->priceCurrency->format(
            $amount,
            false,
            PriceCurrencyInterface::DEFAULT_PRECISION
        );
    }

    /**
     * @return string
     */
    public function getBarColor(): string
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_BAR_COLOR,
            ScopeInterface::SCOPE_STORE
        ) ?? '#10b981';
    }

    /**
     * @return array
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function getJsonData(): array
    {
        return [
            'enabled' => $this->isEnabled(),
            'threshold' => $this->getThreshold(),
            'currentTotal' => $this->getCurrentTotal(),
            'remainingAmount' => $this->getRemainingAmount(),
            'percentage' => $this->getProgressPercentage(),
            'message' => $this->getMessage(),
            'isReached' => $this->isThresholdReached(),
            'barColor' => $this->getBarColor(),
            'formattedThreshold' => $this->formatPrice($this->getThreshold()),
            'formattedTotal' => $this->formatPrice($this->getCurrentTotal()),
        ];
    }
}
