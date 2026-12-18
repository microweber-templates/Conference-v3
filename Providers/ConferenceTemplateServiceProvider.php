<?php

namespace Templates\Conference\Providers;

use Illuminate\Support\Facades\View;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class ConferenceTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Conference';

    protected string $moduleNameLower = 'conference';

    public function boot(): void
    {
        // Other templates compose templates.base::layouts.master and set
        // disable_header / disable_footer with no template check. Those
        // providers boot on every site. Register after they do, and only
        // turn the chrome back on when this template is the active one.
        // empty(false) is true, so master still prints the header and footer.
        $this->app->booted(function () {
            View::composer('templates.base::layouts.master', function ($view) {
                $name = '';
                try {
                    if (function_exists('template_name')) {
                        $name = strtolower((string) template_name());
                    }
                } catch (\Throwable $e) {
                    $name = '';
                }
                if ($name === 'conference') {
                    $view->with('disable_header', false);
                    $view->with('disable_footer', false);
                }
            });
        });
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
