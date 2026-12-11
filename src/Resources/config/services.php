<?php declare(strict_types=1);

use Act\PriceHide\Command\VerifyGuardCommand;
use Act\PriceHide\Service\HidePriceResolver;
use Act\PriceHide\Subscriber\CheckoutAccessSubscriber;
use Act\PriceHide\Subscriber\DataProductInformationFilterSubscriber;
use Act\PriceHide\Subscriber\InlineTrackingFilterSubscriber;
use Act\PriceHide\Subscriber\PriceLeakGuardSubscriber;
use Act\PriceHide\Subscriber\ProductListingCriteriaSubscriber;
use Act\PriceHide\Subscriber\StorefrontRenderSubscriber;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set(HidePriceResolver::class)
        ->args([service(SystemConfigService::class)]);

    $services->set(StorefrontRenderSubscriber::class)
        ->args([
            service(SystemConfigService::class),
            service(HidePriceResolver::class),
        ])
        ->tag('kernel.event_subscriber');

    $services->set(CheckoutAccessSubscriber::class)
        ->args([
            service(HidePriceResolver::class),
            service('router'),
        ])
        ->tag('kernel.event_subscriber');

    $services->set(ProductListingCriteriaSubscriber::class)
        ->args([service(HidePriceResolver::class)])
        ->tag('kernel.event_subscriber');

    $services->set(DataProductInformationFilterSubscriber::class)
        ->tag('kernel.event_subscriber');

    $services->set(InlineTrackingFilterSubscriber::class)
        ->tag('kernel.event_subscriber');

    $services->set(PriceLeakGuardSubscriber::class)
        ->args([
            service(HidePriceResolver::class),
            service(SystemConfigService::class),
        ])
        ->tag('kernel.event_subscriber');

    $services->set(VerifyGuardCommand::class)
        ->args([service('sales_channel_domain.repository')])
        ->tag('console.command');
};
