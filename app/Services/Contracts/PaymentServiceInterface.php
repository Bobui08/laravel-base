<?php

namespace App\Services\Contracts;

interface PaymentServiceInterface
{
    /**
     * Process a payment
     */
    public function processPayment(array $data): array;

    /**
     * Verify a payment
     */
    public function verifyPayment(string $transactionId): array;

    /**
     * Refund a payment
     */
    public function refundPayment(string $transactionId, float $amount): array;

    /**
     * Get payment status
     */
    public function getPaymentStatus(string $transactionId): array;

    /**
     * Create payment URL for redirect
     */
    public function createPaymentUrl(array $orderData): string;

    /**
     * Handle IPN/Webhook callback
     */
    public function handleCallback(array $data): array;
}
