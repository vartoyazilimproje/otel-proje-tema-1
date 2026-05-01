@props(['amenity'])

<div class="flex flex-col items-center border border-outline-variant/20 bg-white p-6 text-center transition hover:shadow-soft">
    <span class="material-symbols-outlined mb-4 text-4xl text-on-surface-variant">{{ $amenity->icon }}</span>
    <h3 class="mb-2 text-body-lg font-medium text-on-surface">{{ $amenity->name }}</h3>
    <p class="text-body-sm text-on-surface-variant">{{ $amenity->description }}</p>
</div>
