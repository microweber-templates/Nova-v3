<?php

namespace Templates\Nova\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class NovaTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Nova';

    protected string $moduleNameLower = 'nova';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
