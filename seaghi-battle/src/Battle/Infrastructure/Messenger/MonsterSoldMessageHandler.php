<?php

declare(strict_types=1);

namespace App\Battle\Infrastructure\Messenger;

use App\Battle\Application\UseCase\SpawnMonster;
use App\Battle\Infrastructure\Messenger\Message\MonsterSoldMessage;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Handle the message MonsterSoldMessage.
 */
#[AsMessageHandler]
readonly class MonsterSoldMessageHandler
{
    public function __construct(
        private MessageValidatorInterface $validator,
        private SpawnMonster $spawnMonster,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(MonsterSoldMessage $message): void
    {
        try {
            $this->validator->assertValid($message);
        } catch (Exception $exception) {
            $this->logger->error('Validation failed', ['errors' => $exception->getMessage()]);

            return;
        }

        $monster = $this->spawnMonster->execute(
            $message->firstName,
            $message->lastName,
            $message->categoryCode,
            $message->level,
        );

        $this->logger->debug('Monster created', [
            'id' => $monster->id,
            'max_health' => $monster->maxHealth,
            'defense' => $monster->defense,
        ]);
    }
}
