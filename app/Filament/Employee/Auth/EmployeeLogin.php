<?php

namespace App\Filament\Employee\Auth;

use Filament\Auth\Pages\Login;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\View;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class EmployeeLogin extends Login
{
    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()
            ->label(new HtmlString(sprintf(
                '<span style="color: light-dark(var(--danger-600), var(--danger-400))">%s</span>',
                e(__('filament.employee_panel.login_email_label')),
            )))
            ->placeholder('11000000011@tsmu.edu');
    }

    protected function getRememberFormComponent(): Component
    {
        return View::make('filament.pages.employee-password-help');
    }

    public function getHeading(): string|Htmlable|null
    {
        if (filled($this->userUndertakingMultiFactorAuthentication)) {
            return parent::getHeading();
        }

        return __('filament.employee_panel.login_heading');
    }
}
