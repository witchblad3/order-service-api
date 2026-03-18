<?php

namespace App\Exceptions;

class InsufficientStockException extends BusinessLogicException
{
    public function __construct(
        int $productId,
        string $productName,
        int $availableQuantity,
        int $requestedQuantity,
    ) {
        parent::__construct(
            message: sprintf(
                'Insufficient stock for product #%d (%s). Available: %d, requested: %d.',
                $productId,
                $productName,
                $availableQuantity,
                $requestedQuantity,
            ),
            statusCode: 422,
            errors: [
                'items' => [
                    sprintf(
                        'Product #%d has only %d items in stock, but %d requested.',
                        $productId,
                        $availableQuantity,
                        $requestedQuantity,
                    ),
                ],
            ],
        );
    }
}
