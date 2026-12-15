<?php

declare(strict_types=1);

namespace Mammatus\Queue\Attributes;

use Attribute;

/** @api */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class SingleActiveConsumer
{
}
