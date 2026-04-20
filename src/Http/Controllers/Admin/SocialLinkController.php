<?php

/**
 * Social Links - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\SocialLinks\Http\Controllers\Admin;

use Contensio\SocialLinks\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SocialLinkController extends Controller
{
    public function index()
    {
        $links = SocialLink::ordered()->get();

        return view('contensio-social-links::admin.index', compact('links'));
    }

    public function create()
    {
        return view('contensio-social-links::admin.form', [
            'link'      => null,
            'platforms' => SocialLink::PLATFORMS,
            'nextOrder' => SocialLink::nextSortOrder(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        SocialLink::create($data);

        return redirect()->route('contensio-social-links.index')
            ->with('success', 'Social link added.');
    }

    public function edit(int $id)
    {
        $link = SocialLink::findOrFail($id);

        return view('contensio-social-links::admin.form', [
            'link'      => $link,
            'platforms' => SocialLink::PLATFORMS,
            'nextOrder' => null,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $link = SocialLink::findOrFail($id);
        $link->update($this->validated($request));

        return redirect()->route('contensio-social-links.index')
            ->with('success', 'Social link updated.');
    }

    public function destroy(int $id)
    {
        SocialLink::findOrFail($id)->delete();

        return back()->with('success', 'Social link deleted.');
    }

    /* ── Private helpers ─────────────────────────────────────────────────── */

    private function validated(Request $request): array
    {
        $request->validate([
            'platform'   => 'required|string|max:50',
            'label'      => 'required|string|max:150',
            'url'        => 'required|url|max:500',
            'icon'       => 'required|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'status'     => 'required|in:active,inactive',
        ]);

        return [
            'platform'   => trim($request->input('platform')),
            'label'      => strip_tags(trim($request->input('label'))),
            'url'        => trim($request->input('url')),
            'icon'       => trim($request->input('icon')),
            'sort_order' => (int) $request->input('sort_order', 0),
            'status'     => $request->input('status'),
        ];
    }
}
