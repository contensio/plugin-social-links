<?php

/**
 * Social Links - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\SocialLinks\Support;

use Contensio\SocialLinks\Models\SocialLink;
use Illuminate\Support\Collection;

/**
 * Helper for retrieving social links in themes and views.
 *
 * Usage:
 *   use Contensio\SocialLinks\Support\SocialLinksHelper;
 *
 *   foreach (SocialLinksHelper::all() as $link) {
 *       // $link->label, $link->url, $link->icon, $link->platform
 *   }
 */
class SocialLinksHelper
{
    /**
     * Get all active social links ordered by sort_order.
     */
    public static function all(): Collection
    {
        try {
            return SocialLink::active()->ordered()->get();
        } catch (\Throwable) {
            return collect();
        }
    }

    /**
     * Get a specific platform link, or null if not found / inactive.
     */
    public static function get(string $platform): ?SocialLink
    {
        try {
            return SocialLink::active()
                ->whereJsonContains('data->platform', $platform)
                ->ordered()
                ->first();
        } catch (\Throwable) {
            return null;
        }
    }
}
