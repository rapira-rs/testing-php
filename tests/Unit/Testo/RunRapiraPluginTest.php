<?php

declare(strict_types=1);

namespace Rapira\Sdk\Tests\Unit\Testo;

use Rapira\Sdk\Testing\Testo\Internal\RapiraServer;
use Rapira\Sdk\Testing\Testo\RunRapiraPlugin;
use Rapira\Sdk\Tests\Testo\PluginHarness;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Test;

#[Test]
#[Covers(RunRapiraPlugin::class)]
#[Covers(RapiraServer::class)]
final class RunRapiraPluginTest
{
    public function presentBinaryIsNotDownloaded(): void
    {
        $binary = \tempnam(\sys_get_temp_dir(), 'rapira-');

        try {
            $listener = PluginHarness::suiteStartListener(
                new RunRapiraPlugin($binary, __DIR__, version: 'no-such-version'),
            );

            # dload rejects that constraint, so returning at all proves the download was skipped.
            $listener();

            Assert::same(\filesize($binary), 0);
        } finally {
            \unlink($binary);
        }
    }
}
