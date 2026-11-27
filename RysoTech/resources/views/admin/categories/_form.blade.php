<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium">Nom *</label>
        <input id="name" name="name" type="text" required
               value="{{ old('name', $category->name ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
    </div>
    <div>
        <label for="slug" class="block text-sm font-medium">Slug</label>
        <input id="slug" name="slug" type="text"
               value="{{ old('slug', $category->slug ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
        <p class="mt-1 text-xs text-slate-500">Laissez vide pour le générer depuis le nom.</p>
    </div>
    <div>
        <label for="description" class="block text-sm font-medium">Description</label>
        <textarea id="description" name="description" rows="4"
                  class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">{{ old('description', $category->description ?? '') }}</textarea>
    </div>
</div>