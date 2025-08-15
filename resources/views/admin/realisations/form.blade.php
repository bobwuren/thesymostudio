{{-- Protection contre les failles CSRF --}}
@csrf

{{-- Affichage des erreurs de validation globales --}}

{{-- Champ : Titre --}}
<div class="mb-3">
    <label for="title" class="form-label">Titre de la réalisation</label>
    <input type="text" name="title" id="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $project->title ?? '') }}" required>
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Champ : URL --}}
<div class="mb-3">
    <label for="url" class="form-label">URL du projet</label>
    <input type="url" name="url" id="url"
           class="form-control @error('url') is-invalid @enderror"
           value="{{ old('url', $project->url ?? '') }}"
           placeholder="https://www.exemple.com">
    <small class="form-text text-muted">Lien vers le projet en ligne ou le site du client.</small>
    @error('url')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Champ : Description --}}
<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea name="description" id="description"
              class="form-control @error('description') is-invalid @enderror"
              rows="5" required>{{ old('description', $project->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Champ : Image (déplacé ici) --}}
<div class="mb-3">
    <label for="image" class="form-label">Image de la réalisation</label>
    <input type="file" name="image" id="image"
           class="form-control @error('image') is-invalid @enderror" required>
    <small class="form-text text-muted">Laissez vide pour ne pas changer l'image actuelle.</small>
    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Oups !</strong> Il y a eu des problèmes avec votre saisie.<br><br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


    {{-- Aperçu de l'image uploadée --}}
    <div class="mt-2">
        <img id="preview" src="" alt="Aperçu"
             style="max-width:200px; display:none; border:1px solid #ccc; padding:5px;">
    </div>

    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Image actuelle (si modification) --}}
@isset($project)
    @if($project->image)
        <div class="mb-3">
            <p>Image actuelle :</p>
            <img src="{{ Storage::url($project->image) }}"
                 alt="Image pour {{ $project->title }}"
                 class="img-thumbnail" style="max-width: 200px;">
        </div>
    @endif
@endisset

{{-- Bouton de soumission --}}
<div class="d-grid">
    <button type="submit" class="btn btn-custom btn-lg">
        {{ isset($project) ? 'Mettre à jour la réalisation' : 'Créer la réalisation' }}
    </button>
</div>

{{-- Script d’aperçu image --}}
<script>
document.getElementById('image').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('preview');
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});
</script>
