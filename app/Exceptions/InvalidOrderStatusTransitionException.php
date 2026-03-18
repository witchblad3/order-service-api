<?php

namespace App\Exceptions;

use App\Enums\OrderStatus;

class InvalidOrderStatusTransitionException extends BusinessLogicException
{
    public function __construct(OrderStatus $from, OrderStatus $to)
    {
        parent::__construct(
            message: sprintf(
                'Status transition from "%s" to "%s" is not allowed.',
                $from->value,
                $to->value,
            ),
            statusCode: 422,
            errors: [
                'status' => [
                    sprintf(
                        'Transition from "%s" to "%s" is not allowed.',
                        $from->value,
                        $to->value,
                    ),
                ],
            ],
        );
    }
}
