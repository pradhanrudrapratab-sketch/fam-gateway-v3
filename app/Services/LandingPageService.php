<?php

namespace App\Services;

use App\Services\Database\HybridDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class LandingPageService
{
    private const CACHE_KEY = 'landing_page_cms_v1';

    public function __construct(private readonly HybridDatabase $database)
    {
    }

    public function defaults(): array
    {
        return [
            'header.logo_url' => '',
            'header.brand_name' => 'FAMAPI',
            'header.badge' => 'mrkrishna payment gateway for developers',
            'header.cta_text' => 'Get API Key',
            'header.cta_url' => '/register',
            'header.nav_1_label' => 'Features',
            'header.nav_1_url' => '#features',
            'header.nav_2_label' => 'Docs',
            'header.nav_2_url' => '/documentation',
            'header.nav_3_label' => 'Plans',
            'header.nav_3_url' => '/plans',
            'header.nav_4_label' => '',
            'header.nav_4_url' => '',
            'contact.title' => 'Need help? We are here.',
            'contact.description' => 'Reach out whenever you need help with integration, payments, or your API setup.',
            'contact.email' => '',
            'contact.telegram' => 'https://t.me/theminddealer',
            'contact.instagram' => 'https://instagram.com/mrkrishna.in',
            'contact.whatsapp' => '',
            'contact.other_label' => '',
            'contact.other_url' => '',
            'footer.text' => 'Automate Collections · Free Payment Verification',
            'footer.copyright' => '© '.date('Y').' FAMAPI. All rights reserved.',
            'footer.link_1_label' => 'Terms',
            'footer.link_1_url' => '/terms',
            'footer.link_2_label' => 'Privacy',
            'footer.link_2_url' => '/privacy',
            'footer.link_3_label' => '',
            'footer.link_3_url' => '',
            'footer.social_1_label' => 'Telegram',
            'footer.social_1_url' => 'https://t.me/theminddealer',
            'footer.social_2_label' => 'Instagram',
            'footer.social_2_url' => 'https://instagram.com/mrkrishna.in',
            'footer.social_3_label' => '',
            'footer.social_3_url' => '',
        ];
    }

    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(5), function () {
            $defaults = $this->defaults();
            try {
                // SQLite is an optional disposable cache. On Render a fresh
                // instance may not have a local cache schema or rows, so the
                // authoritative Supabase value is always the fallback.
                $rows = $this->database->read('website_settings', ['key', 'value'])->get();
                if ($rows->isEmpty()) {
                    $rows = $this->database->cloud()->table('website_settings')->select(['key', 'value'])->get();
                }
                foreach ($rows as $row) {
                    if (array_key_exists($row->key, $defaults)) {
                        $defaults[$row->key] = (string) ($row->value ?? '');
                    }
                }
            } catch (\Throwable) {
                try {
                    $rows = $this->database->cloud()->table('website_settings')->select(['key', 'value'])->get();
                    foreach ($rows as $row) {
                        if (array_key_exists($row->key, $defaults)) {
                            $defaults[$row->key] = (string) ($row->value ?? '');
                        }
                    }
                } catch (\Throwable) {
                    // Keep safe built-in defaults if the database is temporarily unavailable.
                }
            }
            return $defaults;
        });
    }

    public function get(string $key, ?string $fallback = null): ?string
    {
        $values = $this->all();
        return $values[$key] ?? $fallback;
    }

    public function save(array $values): void
    {
        $allowed = array_keys($this->defaults());
        $payload = array_intersect_key($values, array_flip($allowed));

        // Persistent write always goes to Supabase first. A Render instance may
        // have no usable local SQLite cache, so cache synchronization must never
        // make an already-committed CMS update appear to have failed.
        $this->database->cloud()->transaction(function ($db) use ($payload) {
            $now = now();
            foreach ($payload as $key => $value) {
                $value = is_string($value) ? trim($value) : (string) $value;
                $db->table('website_settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => $value, 'updated_at' => $now, 'created_at' => $now]
                );
            }
        });

        try {
            $this->database->syncTable('website_settings');
        } catch (\Throwable) {
            // SQLite is disposable on Render. Supabase remains authoritative.
        }

        Cache::forget(self::CACHE_KEY);
    }

    public function navigation(): array
    {
        $v = $this->all();
        $items = [];
        for ($i = 1; $i <= 4; $i++) {
            $label = trim($v["header.nav_{$i}_label"] ?? '');
            $url = trim($v["header.nav_{$i}_url"] ?? '');
            if ($label !== '' && $url !== '') {
                $items[] = ['label' => $label, 'url' => $url];
            }
        }
        return $items;
    }

    public function footerLinks(): array
    {
        return $this->linkGroup('footer.link_', 3);
    }

    public function socialLinks(): array
    {
        return $this->linkGroup('footer.social_', 3);
    }

    private function linkGroup(string $prefix, int $max): array
    {
        $v = $this->all();
        $items = [];
        for ($i = 1; $i <= $max; $i++) {
            $label = trim($v[$prefix."{$i}_label"] ?? '');
            $url = trim($v[$prefix."{$i}_url"] ?? '');
            if ($label !== '' && $url !== '') {
                $items[] = ['label' => $label, 'url' => $url];
            }
        }
        return $items;
    }
}
