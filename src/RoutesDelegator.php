<?php

declare(strict_types=1);

namespace Lmc\User\Mezzio;

use Laminas\ServiceManager\Factory\DelegatorFactoryInterface;
use Lmc\Authentication\AuthenticationMiddleware;
use Lmc\User\Mezzio\Handler\ChangeEmailHandler;
use Lmc\User\Mezzio\Handler\ChangePasswordHandler;
use Lmc\User\Mezzio\Handler\LoginHandler;
use Lmc\User\Mezzio\Handler\LogoutHandler;
use Lmc\User\Mezzio\Handler\RegisterHandler;
use Lmc\User\Mezzio\Handler\UserHandler;
use Lmc\User\Mezzio\Options\Options;
use Mezzio\Application;
use Psr\Container\ContainerInterface;

use function assert;
use function sprintf;

class RoutesDelegator implements DelegatorFactoryInterface
{
    /**
     * @inheritDoc
     */
    public function __invoke(ContainerInterface $container, $name, callable $callback, ?array $options = null)
    {
        /** @var Options $lmcUserOptions */
        $lmcUserOptions = $container->get(Options::class);
        $application    = $callback();
        assert($application instanceof Application);
        $basePath = $lmcUserOptions->getBasePath();

        $application->get(
            sprintf('%s%s', $basePath, '/user'),
            [
                AuthenticationMiddleware::class,
                UserHandler::class,
            ],
            'lmcuser'
        );
        $application->route(
            sprintf('%s%s', $basePath, '/login'),
            [LoginHandler::class],
            ['GET', 'POST'],
            'lmcuser.login'
        );

        $application->get(
            sprintf('%s%s', $basePath, '/logout'),
            [LogoutHandler::class],
            'lmcuser.logout'
        );

        $application->route(
            sprintf('%s%s', $basePath, '/register'),
            [RegisterHandler::class],
            ['GET', 'POST'],
            'lmcuser.register'
        );

        if ($lmcUserOptions->getEnableChangePassword()) {
            $application->route(
                sprintf('%s%s', $basePath, '/change-password'),
                [ChangePasswordHandler::class],
                ['GET', 'POST'],
                'lmcuser.change-password'
            );
        }

        if ($lmcUserOptions->getEnableChangeEmail()) {
            $application->route(
                sprintf('%s%s', $basePath, '/change-email'),
                [ChangeEmailHandler::class],
                ['GET', 'POST'],
                'lmcuser.change-email'
            );
        }

        return $application;
    }
}
