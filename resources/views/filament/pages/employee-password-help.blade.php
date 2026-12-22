<div>
    <x-filament::modal id="employee-password-help" width="lg" teleport="body">
        <x-slot name="trigger">
            <x-filament::button
                type="button"
                color="warning"
                icon="heroicon-m-exclamation-triangle"
                style="background-color: #fb923c; color: #431407"
            >
                {{ __('filament.employee_panel.forgot_password') }}
            </x-filament::button>
        </x-slot>

        <x-slot name="heading">
            {{ __('filament.employee_panel.forgot_password') }}
        </x-slot>

        <div x-data="{ copied: null }" style="text-align: center">
            <div style="font-size: 1.375rem; font-weight: 700; line-height: 1.5; color: light-dark(var(--danger-600), var(--danger-400))">
                <p>{{ __('filament.employee_panel.password_help') }}</p>
                <p x-ref="email" style="margin-block: 1rem; overflow-wrap: anywhere">d.gvasalia@tsmu.edu</p>
            </div>

            <x-filament::button
                type="button"
                icon="heroicon-o-clipboard-document"
                x-on:click="async () => {
                    try {
                        await navigator.clipboard.writeText($refs.email.textContent)
                        copied = true
                    } catch {
                        copied = false
                    }
                    setTimeout(() => copied = null, 3000)
                }"
            >
                {{ __('filament.employee_panel.copy_email') }}
            </x-filament::button>

            <div role="status">
                <p x-cloak x-show="copied === true">{{ __('filament.employee_panel.email_copied') }}</p>
                <p x-cloak x-show="copied === false">{{ __('filament.employee_panel.copy_failed') }}</p>
            </div>
        </div>
    </x-filament::modal>
</div>
