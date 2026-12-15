<?php

declare(strict_types=1);

namespace Mammatus\Tests\Queue\Attributes;

use Mammatus\Queue\Attributes\SingleActiveConsumer;
use PHPUnit\Framework\Attributes\Test;
use ReflectionAttribute;
use ReflectionClass;
use WyriHaximus\TestUtilities\TestCase;

use function array_map;

final class SingleActiveConsumerTest extends TestCase
{
    #[Test]
    public function marksAWorker(): void
    {
        self::assertEquals([new SingleActiveConsumer()], array_map(
            static fn (ReflectionAttribute $attribute): object => $attribute->newInstance(),
            new ReflectionClass(SingleActiveConsumerStub::class)->getAttributes(),
        ));
    }
}
