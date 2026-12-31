<?php

namespace app\service\Sync\Load\Attributes\logger;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class Loggable
{
    public function __construct(
        public string $level = 'middle',
        public ?string $message = null
    ) {}
}