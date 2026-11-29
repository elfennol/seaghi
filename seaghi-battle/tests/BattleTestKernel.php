<?php

declare(strict_types=1);

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel;

/**
 * Kernel of the Battle application for tests that need the container.
 *
 * The QA bootstrap loads every application in the same process, so App\Kernel may belong to
 * another application: this kernel is built from the Battle project directory.
 * Its name must be unique across the applications for the same reason.
 */
class BattleTestKernel extends Kernel
{
    use MicroKernelTrait;

    public function __construct()
    {
        parent::__construct('test', false);
    }

    public function getProjectDir(): string
    {
        return dirname(__DIR__);
    }

    public function getCacheDir(): string
    {
        return $this->getProjectDir() . '/var/cache/phpunit';
    }
}
