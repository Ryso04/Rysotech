<div class="space-y-4">
    <div>
        <label for="title" class="block text-sm font-medium">Titre *</label>
        <input id="title" name="title" type="text" required
               value="{{ old('title', $service->title ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
    </div>
    <div>
        <label for="slug" class="block text-sm font-medium">Slug (adresse lisible)</label>
        <input id="slug" name="slug" type="text"
               value="{{ old('slug', $service->slug ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
        <p class="mt-1 text-xs text-slate-500">Laissez vide pour le générer depuis le titre.</p>
    </div>
    <div>
        <label for="description" class="block text-sm font-medium">Description *</label>
        <textarea id="description" name="description" rows="6" required
                  class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">{{ old('description', $service->description ?? '') }}</textarea>
    </div>
    <div>
        <label for="icon" class="block text-sm font-medium">Icône (facultatif)</label>
        <input id="icon" name="icon" type="text"
               value="{{ old('icon', $service->icon ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_published" value="1"
               @checked(old('is_published', $service->is_published ?? false))>
        Publié sur le site public
    </label>
</div>