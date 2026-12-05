<?php

declare(strict_types=1);

namespace Rapira\Sdk\Tests\Acceptance\Testo;

use Internal\Path;
use Rapira\Sdk\Testing\Testo\RunRapiraPlugin;
use Rapira\Sdk\Tests\Testo\PluginHarness;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Test;

/**
 * The plugin's suite-start download of a missing binary. Hits the network.
 */
#[Test]
#[Covers(RunRapiraPlugin::class)]
final class RunRapiraPluginTest
{
    public function missingBinaryIsDownloadedAtSuiteStart(): void
    {
        $dir = Path::create(\sys_get_temp_dir())->join('rapira-plugin-' . \bin2hex(\random_bytes(6)));
        $binary = $dir->join(\PHP_OS_FAMILY === 'Windows' ? 'rapira.exe' : 'rapira');

        try {
            PluginHarness::suiteStartListener(new RunRapiraPlugin($binary, __DIR__, version: '^0.10'))();

            Assert::true($binary->isFile(), 'the binary lands at the configured path');
        } finally {
            self::removeTree($dir);
        }
    }

    private static function removeTree(Path $dir): void
    {
        if (!$dir->isDir()) {
            return;
        }

        $entries = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator((string) $dir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($entries as $entry) {
            $entry->isDir() ? \rmdir($entry->getPathname()) : \unlink($entry->getPathname());
        }

        \rmdir((string) $dir);
    }
}
