<?php

declare(strict_types=1);

namespace App\Tests\Battle\Infrastructure\Messenger\Message;

use App\Battle\Infrastructure\Messenger\Message\MonsterSoldMessage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class MonsterSoldMessageValidationTest extends TestCase
{
    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        $this->validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();
    }

    #[TestWith(['Stone'])]
    #[TestWith([''])] // an empty last name is valid
    public function testValidMonsterSoldMessageHasNoViolations(string $lastName): void
    {
        $message = new MonsterSoldMessage('Gargoyle', $lastName, 'category_code', 1);
        $violations = $this->validator->validate($message);

        $this::assertCount(0, $violations);
    }

    #[DataProvider('invalidMessages')]
    public function testInvalidMonsterSoldMessageViolations(MonsterSoldMessage $message, string $propertyPath): void
    {
        $violations = $this->validator->validate($message);

        $this::assertCount(1, $violations);
        $this::assertSame($propertyPath, $violations[0]?->getPropertyPath());
    }

    /**
     * @return iterable<string, array{MonsterSoldMessage, string}>
     */
    public static function invalidMessages(): iterable
    {
        yield 'empty first name' => [new MonsterSoldMessage('', 'Stone', 'category_code', 1), 'firstName'];
        yield 'empty category code' => [new MonsterSoldMessage('Gargoyle', 'Stone', '', 1), 'categoryCode'];
        yield 'zero level' => [new MonsterSoldMessage('Gargoyle', 'Stone', 'category_code', 0), 'level'];
        yield 'negative level' => [new MonsterSoldMessage('Gargoyle', 'Stone', 'category_code', -1), 'level'];
    }
}
