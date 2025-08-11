<?php

declare(strict_types=1);

namespace App\Twig\View;

use Symfony\Component\Serializer\Attribute\SerializedName;

class SomethingView
{
    public function __construct(
        #[SerializedName(serializedName: 't')]
        public string $test,
        #[SerializedName(serializedName: 'p')]
        public string $test2,
    ) {}
}

