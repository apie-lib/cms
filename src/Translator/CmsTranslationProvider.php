<?php

namespace Apie\Cms\Translator;

use Apie\Common\Concerns\ExpandsTranslationWithBoundedContext;
use Apie\Common\Translator\TranslationStringProviderInterface;
use Apie\Core\Context\ApieContext;
use Apie\Core\Translator\Lists\TranslationStringSet;
use Apie\Core\Translator\ValueObjects\BrowserTitle;
use Apie\Core\Translator\ValueObjects\CmsCommonText;

class CmsTranslationProvider implements TranslationStringProviderInterface
{
    use ExpandsTranslationWithBoundedContext;

    public function provideStringTranslations(ApieContext $apieContext): TranslationStringSet
    {
        $browserTitles = iterator_to_array(
            $this->iterateOverTranslationWithAllResources(
                $apieContext,
                [
                    BrowserTitle::createDashboard(),
                    BrowserTitle::createResourceOverview(),
                    BrowserTitle::createResourceDetail(),
                    BrowserTitle::createResourceCreate(),
                    BrowserTitle::createResourceModify(),
                    BrowserTitle::createResourceRemove(),
                    BrowserTitle::createAction(null, null),
                    BrowserTitle::createActionResult(),
                    BrowserTitle::createError(),
                ],
                true
            ),
            false
        );
        $regex = (new \ReflectionClass(CmsCommonText::class))->getConstant('MIDDLE_REGEX');
        if (!preg_match('/\((?<list>[^)]*)\)/', $regex, $matches)) {
            return new TranslationStringSet($browserTitles);
        }
        return new TranslationStringSet([
            ...$browserTitles,
            ...array_map(
                function (string $match) {
                    return CmsCommonText::fromNative('apie.cms.common.' . $match);
                },
                explode('|', $matches['list'])
            )
        ]);
    }
}
