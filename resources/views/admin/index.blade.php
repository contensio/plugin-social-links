@extends('contensio::admin.layout')

@section('title', 'Social Links')

@section('content')
<div class="p-6">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Social Links</h1>
            <p class="mt-1 text-gray-500">Manage your site-wide social media links.</p>
        </div>
        <a href="{{ route('contensio-social-links.create') }}"
           class="inline-flex items-center gap-2 bg-ember-500 hover:bg-ember-600 text-white font-semibold text-sm px-4 py-2.5 rounded-lg transition-colors">
            <i class="bi bi-plus-lg"></i> Add link
        </a>
    </div>

    @if(session('success'))
    <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">
        {{ session('success') }}
    </div>
    @endif

    @if($links->isEmpty())
    <div class="bg-white border border-gray-200 rounded-xl py-16 text-center text-gray-400">
        <i class="bi bi-share text-4xl mb-3 block"></i>
        <p class="text-lg font-medium text-gray-500">No social links yet</p>
        <p class="text-sm mt-1 mb-5">Add your first social media link to get started.</p>
        <a href="{{ route('contensio-social-links.create') }}"
           class="inline-flex items-center gap-2 bg-ember-500 hover:bg-ember-600 text-white font-semibold text-sm px-4 py-2 rounded-lg transition-colors">
            <i class="bi bi-plus-lg"></i> Add link
        </a>
    </div>
    @else
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50">
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500 w-12">Icon</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">Platform / Label</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">URL</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500 w-28">Status</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500 w-20">Order</th>
                    <th class="px-5 py-3 w-24"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($links as $link)
                <tr class="hover:bg-gray-50 transition-colors {{ $link->status === 'inactive' ? 'opacity-60' : '' }}">
                    <td class="px-5 py-4">
                        <span class="text-xl text-gray-600">
                            <i class="bi {{ $link->icon }}"></i>
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="font-semibold text-gray-900">{{ $link->label }}</span>
                        @if($link->platform !== 'custom')
                        <span class="ml-2 text-xs text-gray-400">{{ $link->platform }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 max-w-xs">
                        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"
                           class="text-gray-500 hover:text-ember-600 transition-colors truncate block max-w-xs"
                           title="{{ $link->url }}">
                            {{ $link->url }}
                        </a>
                    </td>
                    <td class="px-5 py-4">
                        @if($link->status === 'active')
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full">
                            <i class="bi bi-check-circle-fill"></i> Active
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-gray-500 bg-gray-100 border border-gray-200 px-2 py-0.5 rounded-full">
                            <i class="bi bi-circle"></i> Inactive
                        </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-gray-400 tabular-nums text-center">
                        {{ $link->sort_order }}
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('contensio-social-links.edit', $link->id) }}"
                               class="text-gray-400 hover:text-ember-600 transition-colors" title="Edit">
                                <i class="bi bi-pencil text-base"></i>
                            </a>
                            <form method="POST" action="{{ route('contensio-social-links.destroy', $link->id) }}"
                                  onsubmit="return confirm('Delete this social link?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors" title="Delete">
                                    <i class="bi bi-trash text-base"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="mt-3 text-xs text-gray-400">Links are displayed in ascending sort order. Edit a link to change its position.</p>
    @endif

</div>
@endsection
