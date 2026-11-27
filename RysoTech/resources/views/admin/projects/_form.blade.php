<div class="space-y-4">
    <div>
        <label for="title" class="block text-sm font-medium">Titre *</label>
        <input id="title" name="title" type="text" required
               value="{{ old('title', $project->title ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
    </div>
    <div>
        <label for="slug" class="block text-sm font-medium">Slug</label>
        <input id="slug" name="slug" type="text"
               value="{{ old('slug', $project->slug ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
        <p class="mt-1 text-xs text-slate-500">Laissez vide pour le générer depuis le titre.</p>
    </div>
    <div>
        <label for="category_id" class="block text-sm font-medium">Catégorie</label>
        <select id="category_id" name="category_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
            <option value="">Sans catégorie</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $project->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="summary" class="block text-sm font-medium">Résumé (une phrase)</label>
        <input id="summary" name="summary" type="text"
               value="{{ old('summary', $project->summary ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
    </div>
    <div>
        <label for="description" class="block text-sm font-medium">Description *</label>
        <textarea id="description" name="description" rows="8" required
                  class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">{{ old('description', $project->description ?? '') }}</textarea>
    </div>
    <div>
        <label for="project_url" class="block text-sm font-medium">Lien du projet</label>
        <input id="project_url" name="project_url" type="url" placeholder="https://..."
               value="{{ old('project_url', $project->project_url ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
    </div>
    <div>
        <label for="image" class="block text-sm font-medium">Image (jpg, png, webp, 2 Mo max)</label>
        @if (!empty($project->image))
            <img src="{{ asset('storage/'.$project->image) }}" alt="" class="mt-2 h-24 rounded border">
            <p class="mt-1 text-xs text-slate-500">Choisir un nouveau fichier remplace l'image actuelle.</p>
        @endif
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
               class="mt-2 block w-full text-sm">
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_published" value="1"
               @checked(old('is_published', $project->is_published ?? false))>
        Publié sur le site public
    </label>
</div>