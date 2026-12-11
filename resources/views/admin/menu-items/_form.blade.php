@php($menuItem = $menuItem ?? null)

<div class="form-row">
    <div class="form-group">
        <label class="form-label" for="category_id">Category</label>
        <select class="form-select" id="category_id" name="category_id" required>
            <option value="">Select a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $menuItem->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="name">Item name</label>
        <input class="form-input" id="name" type="text" name="name" required maxlength="150" value="{{ old('name', $menuItem->name ?? '') }}">
        @error('name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="form-group">
    <label class="form-label" for="description">Description</label>
    <textarea class="form-textarea" id="description" name="description" rows="3" maxlength="1000">{{ old('description', $menuItem->description ?? '') }}</textarea>
    @error('description')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label class="form-label" for="price">Price ({{ config('foodiego.currency_symbol') }})</label>
        <input class="form-input" id="price" type="number" name="price" step="0.01" min="0" required value="{{ old('price', $menuItem->price ?? '') }}">
        @error('price')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="prep_time">Prep time (minutes)</label>
        <input class="form-input" id="prep_time" type="number" name="prep_time" min="1" max="180" required value="{{ old('prep_time', $menuItem->prep_time ?? 15) }}">
        @error('prep_time')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="form-group">
    <label class="form-label" for="image">Image</label>
    <input class="form-file" id="image" type="file" name="image" accept="image/*" data-image-input="image-preview">
    <p class="form-hint">JPG, PNG, or WebP up to 4MB. Leave blank to keep the current image.</p>
    @error('image')
        <p class="form-error">{{ $message }}</p>
    @enderror
    <img id="image-preview" class="image-preview" src="{{ $menuItem?->image_path ? $menuItem->imageUrl() : '' }}" alt="{{ $menuItem->name ?? 'Selected image' }}" @if (! $menuItem?->image_path) hidden @endif>
</div>

<label class="form-check">
    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $menuItem->is_available ?? true))>
    <span>Available for ordering</span>
</label>

<div class="btn-group mt-md">
    <button class="btn" type="submit">Save Item</button>
    <a class="btn btn--secondary" href="{{ route('admin.menu-items.index') }}">Cancel</a>
</div>
