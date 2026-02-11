<?php

declare(strict_types=1);

/*
 * This file is part of Vivo Group's Content Management System.
 * For the full copyright and license information, please view the
 * LICENSE.txt file that was distributed with this source code.
 */

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withSymfonyContainerXml(file_exists(__DIR__.'/var/cache/dev/App_KernelDevDebugContainer.xml') ? __DIR__.'/var/cache/dev/App_KernelDevDebugContainer.xml' : __DIR__.'/var/cache/test/App_KernelTestDebugContainer.xml')

    ->withAutoloadPaths([
        __DIR__.'/vendor/autoload.php',
    ])

    ->withPaths([
        __DIR__.'/src',
    ])

    ->withPreparedSets(
        deadCode: true,
        typeDeclarations: true,
        symfonyCodeQuality: true,
        doctrineCodeQuality: true,
    )

    ->withComposerBased(
        symfony: true,
        doctrine: true,
        twig: true,
    )

    ->withPhpSets(php85: true)
;
