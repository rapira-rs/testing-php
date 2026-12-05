<?php

declare(strict_types=1);

namespace Rapira\Sdk\Tests\Testo;

use Internal\Container\ObjectContainer;
use Psr\EventDispatcher\EventDispatcherInterface;
use Rapira\Sdk\Testing\Testo\Internal\RapiraServer;
use Rapira\Sdk\Testing\Testo\RunRapiraPlugin;
use Testo\Application\Internal\MessengerHub;
use Testo\Common\Messenger;
use Testo\Event\TestSuite\TestSuiteStarting;
use Testo\Testing\Helper\PluginTester;

/**
 * Configures {@see RunRapiraPlugin} the way a suite does, so a test body can fire its suite-start
 * listener: run by Testo itself, the listener stays outside the per-test coverage window.
 */
final class PluginHarness
{
    /**
     * @return callable(): void The plugin's suite-start listener.
     */
    public static function suiteStartListener(RunRapiraPlugin $plugin): callable
    {
        $container = new ObjectContainer();
        $container->set(new MessengerHub(new class implements EventDispatcherInterface {
            public function dispatch(object $event): object
            {
                return $event;
            }
        }), Messenger::class);

        $tester = PluginTester::for($plugin, $container)
            ->addsListeners(1)
            ->addsListener(TestSuiteStarting::class)
            ->registers(RapiraServer::class);

        return $tester->listeners()[0]['callback'];
    }
}
