<?php

namespace Tests\Feature\Payments;

use Tests\TestCase;

class ImapConfigurationTest extends TestCase
{
    public function test_production_imap_configuration_does_not_disable_certificate_validation(): void
    {
        $service = file_get_contents(base_path('app/Services/ImapVerificationService.php'));
        $controller = file_get_contents(base_path('app/Http/Controllers/ApiKeyController.php'));

        $this->assertDoesNotMatchRegularExpression('/\{[^}]*\/novalidate-cert[^}]*\}/i', $service);
        $this->assertDoesNotMatchRegularExpression('/\{[^}]*\/novalidate-cert[^}]*\}/i', $controller);
        $this->assertStringContainsString('/imap/ssl}INBOX', $service);
        $this->assertStringContainsString('/imap/ssl}INBOX', $controller);
    }
}
