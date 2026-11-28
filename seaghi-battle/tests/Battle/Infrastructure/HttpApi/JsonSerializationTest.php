<?php

declare(strict_types=1);

namespace App\Tests\Battle\Infrastructure\HttpApi;

use App\Battle\Port\DataContract\HitMonsterDto;
use App\Tests\BattleTestKernel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Uid\Uuid;

/**
 * Check the JSON handled by the serializer configured in the Battle application.
 */
class JsonSerializationTest extends TestCase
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

    public function testUuidIsScalar(): void
    {
        $id = Uuid::fromString('01a10233-fe0e-7c2d-930d-ff85a72e522c');

        $json = $this->serializer()->serialize(new HitMonsterDto($id, 8, -2, ['burn']), 'json');

        $this::assertJsonStringEqualsJsonString(
            '{"id":"01a10233-fe0e-7c2d-930d-ff85a72e522c","current_health":8,"health_diff":-2,"effects":["burn"]}',
            $json,
        );
    }

    private function serializer(): SerializerInterface
    {
        return $this->kernel->getContainer()->get('test.service_container')->get('serializer');
    }
}
