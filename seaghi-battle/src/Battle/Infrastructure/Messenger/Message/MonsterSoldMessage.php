<?php

declare(strict_types=1);

namespace App\Battle\Infrastructure\Messenger\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The message data holder of a sold monster.
 *
 * The serialized type name is the contract with the producer (Shop).
 */
#[AsMessage(serializedTypeName: 'shop.monster_sold')]
readonly class MonsterSoldMessage
{
    public function __construct(
        #[Assert\NotBlank]
        public string $firstName,
        public string $lastName,
        #[Assert\NotBlank]
        public string $categoryCode,
        #[Assert\Positive]
        public int $level,
    ) {
    }
}
