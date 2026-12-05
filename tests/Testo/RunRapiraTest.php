<?php

declare(strict_types=1);

namespace Rapira\Sdk\Tests\Testo;

use Rapira\Sdk\Common\Mode;
use Rapira\Sdk\Testing\Testo\Attribute\RunRapira;
use Rapira\Sdk\Testing\Testo\Internal\RapiraServer;
use Rapira\Sdk\Testing\Testo\Internal\RunRapiraInterceptor;
use Rapira\Sdk\Testing\Testo\RunRapiraPlugin;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Test;

/**
 * The Testo adapter end to end: the suite's {@see RunRapiraPlugin} downloads the binary, and
 * {@see RunRapira} boots the fixture worker around this case. Hits the network.
 */
#[Test]
#[RunRapira(mode: Mode::Worker, worker: 'worker.php', address: '127.0.0.1:18731')]
#[Covers(RunRapiraPlugin::class)]
#[Covers(RunRapiraInterceptor::class)]
#[Covers(RapiraServer::class)]
#[Covers(RunRapira::class)]
final class RunRapiraTest
{
    public function serverAnswersDuringTheCase(): void
    {
        $body = \file_get_contents('http://127.0.0.1:18731/ping', context: \stream_context_create([
            'http' => ['timeout' => 5],
        ]));

        Assert::string((string) $body)->contains('worker: GET /ping');
    }
}
