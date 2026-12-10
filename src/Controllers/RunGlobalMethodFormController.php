<?php
namespace Apie\Cms\Controllers;

use Apie\Cms\LayoutPicker;
use Apie\Cms\Services\ResponseFactory;
use Apie\Common\ApieFacade;
use Apie\Core\Attributes\PrefillMethod;
use Apie\Core\BoundedContext\BoundedContextId;
use Apie\Core\Context\ApieContext;
use Apie\Core\ContextBuilders\ContextBuilderFactory;
use Apie\Core\ContextConstants;
use Apie\Core\Translator\ValueObjects\BrowserTitle;
use Apie\Core\ValueObjects\Utils;
use Apie\HtmlBuilders\Factories\ComponentFactory;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use ReflectionClass;
use ReflectionMethod;

class RunGlobalMethodFormController
{
    public function __construct(
        private readonly ApieFacade $apieFacade,
        private readonly ComponentFactory $componentFactory,
        private readonly ContextBuilderFactory $contextBuilderFactory,
        private readonly ResponseFactory $responseFactory,
        private readonly LayoutPicker $layoutPicker,
    ) {
    }

    public function __invoke(ServerRequestInterface $request): ResponseInterface
    {
        $context = $this->contextBuilderFactory->createFromRequest($request, [ContextConstants::CMS => true]);
        $context->checkAuthorization();
        $action = $this->apieFacade->createAction($context);
        $method = new ReflectionMethod(
            $context->getContext(ContextConstants::SERVICE_CLASS),
            $context->getContext(ContextConstants::METHOD_NAME)
        );
        $context = $this->applyPrefill($context, $method);
        $method = $action::getInputType(
            new ReflectionClass($request->getAttribute(ContextConstants::SERVICE_CLASS)),
            $method
        );
        assert($method instanceof ReflectionMethod);
        $layout = $this->layoutPicker->pickLayout($request);
        $component = $this->componentFactory->createFormForMethod(
            BrowserTitle::createAction(
                $boundedContextId = new BoundedContextId($request->getAttribute(ContextConstants::BOUNDED_CONTEXT_ID)),
                $request->getAttribute(ContextConstants::METHOD_NAME)
            ),
            $method,
            $boundedContextId,
            $context,
            $layout
        );
        return $this->responseFactory->createComponentPageRender($component, $context)
            ->withHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->withHeader('Pragma', 'no-cache');
        ;
    }

    private function applyPrefill(ApieContext $context, ReflectionMethod $method): ApieContext
    {
        $attributes = $method->getAttributes(PrefillMethod::class);
        if (!$attributes || !empty($context->getContext(ContextConstants::RAW_CONTENTS, false))) {
            return $context;
        }
        $prefillMethod = $attributes[0]->newInstance()->methodName;
        $values = $method->getDeclaringClass()->getMethod($prefillMethod)->invoke(null);
        $filledIn = [];
        foreach ($values as $key => $value) {
            $filledIn[$key] = Utils::toArray($this->apieFacade->normalize($value, $context));
        }
        return $context->withContext(ContextConstants::RAW_CONTENTS, $filledIn);
    }
}
