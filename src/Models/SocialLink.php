<?php

/**
 * Social Links - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\SocialLinks\Models;

use Contensio\Models\PluginEntry;

/**
 * A social link stored in contensio_plugin_entries.
 *
 * Column mapping:
 *   title      -> label (display name, e.g. "X", "Our Facebook Page")
 *   content    -> URL
 *   status     -> active / inactive
 *   sort_order -> display order (ascending)
 *   data       -> { platform, icon }
 */
class SocialLink extends PluginEntry
{
    const PLUGIN = 'contensio/plugin-social-links';

    /**
     * Known platforms with their Bootstrap Icons class and default label.
     */
    public const PLATFORMS = [
        'x'        => ['label' => 'X',        'icon' => 'bi-twitter-x'],
        'facebook' => ['label' => 'Facebook', 'icon' => 'bi-facebook'],
        'instagram'=> ['label' => 'Instagram','icon' => 'bi-instagram'],
        'linkedin' => ['label' => 'LinkedIn', 'icon' => 'bi-linkedin'],
        'youtube'  => ['label' => 'YouTube',  'icon' => 'bi-youtube'],
        'tiktok'   => ['label' => 'TikTok',   'icon' => 'bi-tiktok'],
        'pinterest'=> ['label' => 'Pinterest','icon' => 'bi-pinterest'],
        'github'   => ['label' => 'GitHub',   'icon' => 'bi-github'],
        'mastodon' => ['label' => 'Mastodon', 'icon' => 'bi-mastodon'],
        'rss'      => ['label' => 'RSS',      'icon' => 'bi-rss'],
        'custom'   => ['label' => 'Custom',   'icon' => 'bi-link-45deg'],
    ];

    protected $attributes = [
        'plugin' => 'contensio/plugin-social-links',
        'type'   => 'link',
        'status' => 'active',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('social-links', fn ($q) => $q
            ->where('plugin', 'contensio/plugin-social-links')
            ->where('type', 'link')
        );
    }

    /* ── Column mapping ────────────────────────────────────────────────── */

    public function getLabelAttribute(): ?string { return $this->title; }
    public function setLabelAttribute(?string $v): void { $this->attributes['title'] = $v; }

    public function getUrlAttribute(): ?string { return $this->content; }
    public function setUrlAttribute(?string $v): void { $this->attributes['content'] = $v; }

    public function getPlatformAttribute(): string
    {
        return $this->data['platform'] ?? 'custom';
    }
    public function setPlatformAttribute(string $v): void
    {
        $this->setDataField('platform', $v);
    }

    public function getIconAttribute(): string
    {
        return $this->data['icon'] ?? 'bi-link-45deg';
    }
    public function setIconAttribute(string $v): void
    {
        $this->setDataField('icon', $v);
    }

    /* ── Scopes ────────────────────────────────────────────────────────── */

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /* ── Helpers ───────────────────────────────────────────────────────── */

    /**
     * Next sort_order value for a new link.
     */
    public static function nextSortOrder(): int
    {
        return (int) static::max('sort_order') + 1;
    }

    /* ── Private ───────────────────────────────────────────────────────── */

    private function setDataField(string $key, mixed $value): void
    {
        $data       = $this->data ?? [];
        $data[$key] = $value;
        $this->attributes['data'] = json_encode($data);
    }
}
