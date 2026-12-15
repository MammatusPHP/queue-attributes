<?php

declare(strict_types=1);

namespace Mammatus\Tests\Queue\Attributes;

use Mammatus\Queue\Attributes\SingleActiveConsumer;

#[SingleActiveConsumer]
final readonly class SingleActiveConsumerStub
{
}
