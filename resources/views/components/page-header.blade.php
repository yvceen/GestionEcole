@props([
    'title',
    'subtitle' => null,
])

<x-ui.page-header :title="$title" :subtitle="$subtitle" />
