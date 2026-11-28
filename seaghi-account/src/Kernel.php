<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    /**
     * Called by KernelTrait to validate APP_ENV.
     *
     * @SuppressWarnings("PHPMD.UnusedPrivateMethod")
     *
     * @return list<string> An array of allowed values for APP_ENV
     */
    private function getAllowedEnvs(): array // @phpstan-ignore method.unused (overrides the trait method)
    {
        return ['prod', 'dev', 'test'];
    }
}
