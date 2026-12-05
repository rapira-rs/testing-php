<?php

declare(strict_types=1);

use Rapira\Sdk\Testing\Testo\RunRapiraPlugin;
use Testo\Application\Config\FinderConfig;
use Testo\Application\Config\Plugin\SuitePlugins;
use Testo\Application\Config\SuiteConfig;

/**
 * Test suites for the `rapira/testing` package, merged into the root {@see testo.php}.
 *
 * Acceptance tests hit the network (real binary downloads) and boot a live server, so they run
 * deliberately rather than as part of a fast unit run.
 */
return [
    new SuiteConfig(
        name: 'Testing: Unit',
        location: new FinderConfig(
            include: [__DIR__ . '/Unit'],
        ),
    ),
    new SuiteConfig(
        name: 'Testing: Acceptance',
        location: new FinderConfig(
            include: [__DIR__ . '/Acceptance'],
        ),
    ),
    new SuiteConfig(
        name: 'Testing: Testo',
        location: new FinderConfig(
            include: [__DIR__ . '/Testo'],
        ),
        # Its own binary directory, apart from the acceptance suite's, so the plugin's download runs too.
        plugins: SuitePlugins::with(new RunRapiraPlugin(
            binary: \dirname(__DIR__) . '/runtime/testo/' . (\PHP_OS_FAMILY === 'Windows' ? 'rapira.exe' : 'rapira'),
            workingDirectory: __DIR__ . '/Fixtures/app',
            version: '^0.10',
        )),
    ),
];
