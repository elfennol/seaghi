<?php

declare(strict_types=1);

namespace App\Tests\Shop\Infrastructure\Messenger;

use App\Shop\Port\DataContract\MonsterSoldMessage;
use App\Tests\ShopTestKernel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Stamp\BusNameStamp;
use Symfony\Component\Messenger\Transport\Serialization\SerializerInterface;

/**
 * Contract with the consumers (Battle): what the transport serializer sends for a sold monster.
 *
 * Renaming a property or the type breaks this test on purpose. Keep it in sync with the Battle contract test.
 * It lives in Infrastructure, not next to the DataContract: it tests the transport serializer.
 */
class MonsterSoldMessageContractTest extends TestCase
{
    private KernelInterface $kernel;

    protected function setUp(): void
    {
        $this->kernel = new ShopTestKernel();
        $this->kernel->boot();
    }

    protected function tearDown(): void
    {
        $this->kernel->shutdown();
    }

    public function testEncode(): void
    {
        $encoded = $this->serializer()->encode(new Envelope(
            new MonsterSoldMessage('Pip', 'Squeak', 'lol_cat', 3),
            [new BusNameStamp('messenger.bus.default')],
        ));

        $this::assertSame('shop.monster_sold', $encoded['headers']['type'] ?? null);
        $this::assertSame([], preg_grep('/^X-Message-Stamp-/', array_keys($encoded['headers'])));
        $this::assertJsonStringEqualsJsonString(
            '{"first_name":"Pip","last_name":"Squeak","category_code":"lol_cat","level":3}',
            $encoded['body'],
        );
    }

    private function serializer(): SerializerInterface
    {
        return $this->kernel->getContainer()->get('test.service_container')
            ->get('messenger.transport.interop_serializer');
    }
}
