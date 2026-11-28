<?php

declare(strict_types=1);

namespace App\Tests\Battle\Infrastructure\Messenger\Message;

use App\Battle\Infrastructure\Messenger\Message\MonsterSoldMessage;
use App\Tests\BattleTestKernel;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Messenger\Stamp\BusNameStamp;
use Symfony\Component\Messenger\Transport\Serialization\SerializerInterface;

/**
 * Contract with the producer (Shop): the message sent by Shop is decoded by the transport serializer.
 *
 * Keep the type and the body in sync with the Shop contract test.
 */
class MonsterSoldMessageContractTest extends TestCase
{
    private KernelInterface $kernel;

    protected function setUp(): void
    {
        $this->kernel = new BattleTestKernel();
        $this->kernel->boot();
    }

    protected function tearDown(): void
    {
        $this->kernel->shutdown();
    }

    /**
     * @param array<string, string> $stampHeaders
     */
    #[DataProvider('stampHeaders')]
    public function testDecode(array $stampHeaders): void
    {
        $envelope = $this->serializer()->decode([
            'body' => '{"first_name":"Pip","last_name":"Squeak","category_code":"lol_cat","level":3}',
            'headers' => ['type' => 'shop.monster_sold', 'Content-Type' => 'application/json'] + $stampHeaders,
        ]);

        $this::assertEquals(new MonsterSoldMessage('Pip', 'Squeak', 'lol_cat', 3), $envelope->getMessage());
        $this::assertNull($envelope->last(BusNameStamp::class));
    }

    /**
     * @return iterable<string, array{array<string, string>}>
     */
    public static function stampHeaders(): iterable
    {
        yield 'no stamp' => [[]];
        yield 'stamp of the producer is ignored' => [
            ['X-Message-Stamp-' . BusNameStamp::class => '[{"busName":"shop.bus"}]'],
        ];
    }

    private function serializer(): SerializerInterface
    {
        return $this->kernel->getContainer()->get('test.service_container')
            ->get('messenger.transport.interop_serializer');
    }
}
