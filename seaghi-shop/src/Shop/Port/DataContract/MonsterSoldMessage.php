<?php

declare(strict_types=1);

namespace App\Shop\Port\DataContract;

use Symfony\Component\Messenger\Attribute\AsMessage;

/**
 * Message when a monster is sold.
 *
 * The serialized type name is the contract with the consumers (Battle).
 */
#[AsMessage(serializedTypeName: 'shop.monster_sold')]
readonly class MonsterSoldMessage
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $categoryCode,
        public int $level,
    ) {
    }
}
