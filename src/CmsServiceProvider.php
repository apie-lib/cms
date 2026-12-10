<?php
namespace Apie\Cms;

use Apie\ServiceProviderGenerator\UseGeneratedMethods;
use Illuminate\Support\ServiceProvider;

/**
 * This file is generated with apie/service-provider-generator from file: cms.yaml
 * @codeCoverageIgnore
 */
class CmsServiceProvider extends ServiceProvider
{
    use UseGeneratedMethods;

    public function register()
    {
        $this->registerSingleton(
            \Apie\Cms\Services\ResponseFactory::class,
            function ($app) {
                return new \Apie\Cms\Services\ResponseFactory(
                    $app->make(\Apie\HtmlBuilders\Interfaces\ComponentRendererInterface::class),
                    $app->make(\Apie\Common\Events\ResponseDispatcher::class)
                );
            }
        );
        $this->registerSingleton(
            \Apie\Cms\Translator\CmsTranslationProvider::class,
            function ($app) {
                return new \Apie\Cms\Translator\CmsTranslationProvider(
                
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Translator\CmsTranslationProvider::class,
            array(
              0 => 'apie.translation_collector',
            )
        );
        $this->app->tag([\Apie\Cms\Translator\CmsTranslationProvider::class], 'apie.translation_collector');
        $this->registerSingleton(
            \Apie\Cms\RouteDefinitions\CmsRouteDefinitionProvider::class,
            function ($app) {
                return new \Apie\Cms\RouteDefinitions\CmsRouteDefinitionProvider(
                    $app->make(\Apie\Common\ActionDefinitionProvider::class),
                    $app->make(\Psr\Log\LoggerInterface::class),
                    $this->parseArgument('%apie.enable_cms_dropdown%', \Apie\Cms\RouteDefinitions\CmsRouteDefinitionProvider::class, 2)
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\RouteDefinitions\CmsRouteDefinitionProvider::class,
            array(
              0 =>
              array(
                'name' => 'apie.common.route_definition',
              ),
            )
        );
        $this->app->tag([\Apie\Cms\RouteDefinitions\CmsRouteDefinitionProvider::class], 'apie.common.route_definition');
        $this->registerSingleton(
            \Apie\Cms\Controllers\DashboardController::class,
            function ($app) {
                return new \Apie\Cms\Controllers\DashboardController(
                    $app->make(\Apie\HtmlBuilders\Factories\ComponentFactory::class),
                    $app->make(\Apie\Core\ContextBuilders\ContextBuilderFactory::class),
                    $app->make(\Apie\Cms\Services\ResponseFactory::class),
                    $app->make('apie.cms.dashboard_content')
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Controllers\DashboardController::class,
            array(
              0 => 'controller.service_arguments',
            )
        );
        $this->app->tag([\Apie\Cms\Controllers\DashboardController::class], 'controller.service_arguments');
        $this->registerSingleton(
            \Apie\Cms\LayoutPicker::class,
            function ($app) {
                return new \Apie\Cms\LayoutPicker(
                
                );
            }
        );
        $this->registerSingleton(
            \Apie\Cms\IconResolver::class,
            function ($app) {
                return new \Apie\Cms\IconResolver(
                    $app->bound(\Symfony\UX\Icons\IconRegistryInterface::class) ? $app->make(\Symfony\UX\Icons\IconRegistryInterface::class) : null
                );
            }
        );
        $this->registerSingleton(
            \Apie\Cms\MenuStructure\MainMenuBuilder::class,
            function ($app) {
                return new \Apie\Cms\MenuStructure\MainMenuBuilder(
                    $app->make(\Apie\Cms\RouteDefinitions\CmsRouteDefinitionProvider::class),
                    $app->make(\Apie\Core\BoundedContext\BoundedContextHashmap::class),
                    $app->make(\Apie\HtmlBuilders\Configuration\ApplicationConfiguration::class),
                    $app->make(\Apie\Cms\IconResolver::class)
                );
            }
        );
        $this->app->bind('apie.cms.dashboard_content', \Apie\Cms\EmptyDashboard::class);
        
        $this->registerSingleton(
            \Apie\Cms\EmptyDashboard::class,
            function ($app) {
                return new \Apie\Cms\EmptyDashboard(
                
                );
            }
        );
        $this->registerSingleton(
            \Apie\Cms\Controllers\LastActionResultController::class,
            function ($app) {
                return new \Apie\Cms\Controllers\LastActionResultController(
                    $app->make(\Apie\HtmlBuilders\Factories\ComponentFactory::class),
                    $app->make(\Apie\Core\ContextBuilders\ContextBuilderFactory::class),
                    $app->make(\Apie\Cms\Services\ResponseFactory::class),
                    $app->make(\Apie\HtmlBuilders\Factories\FieldDisplayComponentFactory::class)
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Controllers\LastActionResultController::class,
            array(
              0 => 'controller.service_arguments',
            )
        );
        $this->app->tag([\Apie\Cms\Controllers\LastActionResultController::class], 'controller.service_arguments');
        $this->registerSingleton(
            \Apie\Cms\Controllers\GetResourceController::class,
            function ($app) {
                return new \Apie\Cms\Controllers\GetResourceController(
                    $app->make(\Apie\Common\ApieFacade::class),
                    $app->make(\Apie\HtmlBuilders\Factories\ComponentFactory::class),
                    $app->make(\Apie\Core\ContextBuilders\ContextBuilderFactory::class),
                    $app->make(\Apie\Cms\Services\ResponseFactory::class)
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Controllers\GetResourceController::class,
            array(
              0 => 'controller.service_arguments',
            )
        );
        $this->app->tag([\Apie\Cms\Controllers\GetResourceController::class], 'controller.service_arguments');
        $this->registerSingleton(
            \Apie\Cms\Controllers\GetResourceListController::class,
            function ($app) {
                return new \Apie\Cms\Controllers\GetResourceListController(
                    $app->make(\Apie\Common\ApieFacade::class),
                    $app->make(\Apie\HtmlBuilders\Factories\ComponentFactory::class),
                    $app->make(\Apie\Core\ContextBuilders\ContextBuilderFactory::class),
                    $app->make(\Apie\Cms\Services\ResponseFactory::class)
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Controllers\GetResourceListController::class,
            array(
              0 => 'controller.service_arguments',
            )
        );
        $this->app->tag([\Apie\Cms\Controllers\GetResourceListController::class], 'controller.service_arguments');
        $this->registerSingleton(
            \Apie\Cms\Controllers\RunGlobalMethodFormController::class,
            function ($app) {
                return new \Apie\Cms\Controllers\RunGlobalMethodFormController(
                    $app->make(\Apie\Common\ApieFacade::class),
                    $app->make(\Apie\HtmlBuilders\Factories\ComponentFactory::class),
                    $app->make(\Apie\Core\ContextBuilders\ContextBuilderFactory::class),
                    $app->make(\Apie\Cms\Services\ResponseFactory::class),
                    $app->make(\Apie\Cms\LayoutPicker::class)
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Controllers\RunGlobalMethodFormController::class,
            array(
              0 => 'controller.service_arguments',
            )
        );
        $this->app->tag([\Apie\Cms\Controllers\RunGlobalMethodFormController::class], 'controller.service_arguments');
        $this->registerSingleton(
            \Apie\Cms\Controllers\RunMethodCallOnSingleResourceFormController::class,
            function ($app) {
                return new \Apie\Cms\Controllers\RunMethodCallOnSingleResourceFormController(
                    $app->make(\Apie\Common\ApieFacade::class),
                    $app->make(\Apie\HtmlBuilders\Factories\ComponentFactory::class),
                    $app->make(\Apie\Core\ContextBuilders\ContextBuilderFactory::class),
                    $app->make(\Apie\Cms\Services\ResponseFactory::class),
                    $app->make(\Apie\Cms\LayoutPicker::class)
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Controllers\RunMethodCallOnSingleResourceFormController::class,
            array(
              0 => 'controller.service_arguments',
            )
        );
        $this->app->tag([\Apie\Cms\Controllers\RunMethodCallOnSingleResourceFormController::class], 'controller.service_arguments');
        $this->registerSingleton(
            \Apie\Cms\Controllers\CreateResourceFormController::class,
            function ($app) {
                return new \Apie\Cms\Controllers\CreateResourceFormController(
                    $app->make(\Apie\Common\ApieFacade::class),
                    $app->make(\Apie\HtmlBuilders\Factories\ComponentFactory::class),
                    $app->make(\Apie\Core\ContextBuilders\ContextBuilderFactory::class),
                    $app->make(\Apie\Cms\Services\ResponseFactory::class),
                    $app->make(\Apie\Cms\LayoutPicker::class)
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Controllers\CreateResourceFormController::class,
            array(
              0 => 'controller.service_arguments',
            )
        );
        $this->app->tag([\Apie\Cms\Controllers\CreateResourceFormController::class], 'controller.service_arguments');
        $this->registerSingleton(
            \Apie\Cms\Controllers\ModifyResourceFormController::class,
            function ($app) {
                return new \Apie\Cms\Controllers\ModifyResourceFormController(
                    $app->make(\Apie\Common\ApieFacade::class),
                    $app->make(\Apie\HtmlBuilders\Factories\ComponentFactory::class),
                    $app->make(\Apie\Core\ContextBuilders\ContextBuilderFactory::class),
                    $app->make(\Apie\Cms\Services\ResponseFactory::class),
                    $app->make(\Apie\Cms\LayoutPicker::class)
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Controllers\ModifyResourceFormController::class,
            array(
              0 => 'controller.service_arguments',
            )
        );
        $this->app->tag([\Apie\Cms\Controllers\ModifyResourceFormController::class], 'controller.service_arguments');
        $this->registerSingleton(
            \Apie\Cms\Controllers\RemoveResourceFormController::class,
            function ($app) {
                return new \Apie\Cms\Controllers\RemoveResourceFormController(
                    $app->make(\Apie\Common\ApieFacade::class),
                    $app->make(\Apie\HtmlBuilders\Factories\ComponentFactory::class),
                    $app->make(\Apie\Core\ContextBuilders\ContextBuilderFactory::class),
                    $app->make(\Apie\Cms\Services\ResponseFactory::class),
                    $app->make(\Apie\Cms\LayoutPicker::class)
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Controllers\RemoveResourceFormController::class,
            array(
              0 => 'controller.service_arguments',
            )
        );
        $this->app->tag([\Apie\Cms\Controllers\RemoveResourceFormController::class], 'controller.service_arguments');
        $this->registerSingleton(
            \Apie\Cms\Controllers\FormCommitController::class,
            function ($app) {
                return new \Apie\Cms\Controllers\FormCommitController(
                    $app->make(\Apie\Core\ContextBuilders\ContextBuilderFactory::class),
                    $app->make(\Apie\Common\ApieFacade::class),
                    $app->make(\Apie\HtmlBuilders\Configuration\ApplicationConfiguration::class),
                    $app->make(\Apie\Core\BoundedContext\BoundedContextHashmap::class),
                    $app->make(\Apie\Cms\Services\ResponseFactory::class),
                    $app->make(\Apie\Common\Session\FormStateStorage::class)
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Controllers\FormCommitController::class,
            array(
              0 => 'controller.service_arguments',
            )
        );
        $this->app->tag([\Apie\Cms\Controllers\FormCommitController::class], 'controller.service_arguments');
        $this->registerSingleton(
            \Apie\Cms\Translator\GetTranslationsFromMenu::class,
            function ($app) {
                return new \Apie\Cms\Translator\GetTranslationsFromMenu(
                    $app->make(\Apie\Cms\MenuStructure\MainMenuBuilder::class)
                );
            }
        );
        \Apie\ServiceProviderGenerator\TagMap::register(
            $this->app,
            \Apie\Cms\Translator\GetTranslationsFromMenu::class,
            array(
              0 => 'apie.translation_collector',
            )
        );
        $this->app->tag([\Apie\Cms\Translator\GetTranslationsFromMenu::class], 'apie.translation_collector');
        
    }
}
