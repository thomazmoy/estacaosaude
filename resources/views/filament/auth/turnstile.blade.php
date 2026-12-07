<div
    wire:ignore
    x-data="{
        siteKey: @js($siteKey),
        widgetId: null,
        init() {
            this.loadScript().then(() => {
                this.renderWidget();
            });

            Livewire.on('reset-turnstile', () => {
                if (this.widgetId !== null && window.turnstile) {
                    window.turnstile.reset(this.widgetId);
                }
            });
        },
        loadScript() {
            return new Promise((resolve) => {
                if (window.turnstile) {
                    resolve();
                    return;
                }
                const existing = document.getElementById('cf-turnstile-script');
                if (existing) {
                    existing.addEventListener('load', () => resolve());
                    return;
                }
                const script = document.createElement('script');
                script.id = 'cf-turnstile-script';
                script.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';
                script.async = true;
                script.defer = true;
                script.onload = () => resolve();
                document.head.appendChild(script);
            });
        },
        renderWidget() {
            if (! window.turnstile || ! this.$refs.turnstileContainer) {
                return;
            }
            if (this.widgetId !== null) {
                return;
            }
            this.widgetId = window.turnstile.render(this.$refs.turnstileContainer, {
                sitekey: this.siteKey,
                theme: 'auto',
                callback: (token) => {
                    $wire.set('turnstileToken', token);
                },
                'expired-callback': () => {
                    $wire.set('turnstileToken', null);
                },
                'error-callback': () => {
                    $wire.set('turnstileToken', null);
                }
            });
        }
    }"
    class="flex flex-col items-center justify-center my-3"
>
    <div x-ref="turnstileContainer"></div>
    @error('turnstileToken')
        <p class="text-xs text-danger-600 dark:text-danger-400 mt-2 text-center">{{ $message }}</p>
    @enderror
</div>

