@php($category = $category ?? null)

<div class="form-group">
    <label class="form-label" for="name">Category name</label>
    <input class="form-input" id="name" type="text" name="name" required maxlength="100" value="{{ old('name', $category->name ?? '') }}">
    @error('name')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label class="form-label" for="description">Description</label>
    <textarea class="form-textarea" id="description" name="description" rows="3" maxlength="500">{{ old('description', $category->description ?? '') }}</textarea>
    @error('description')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label class="form-label" for="sort_order">Sort order</label>
        <input class="form-input" id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}">
        @error('sort_order')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-check">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))>
            <span>Active (visible to customers)</span>
        </label>
    </div>
</div>

<div class="btn-group mt-md">
    <button class="btn" type="submit">Save Category</button>
    <a class="btn btn--secondary" href="{{ route('admin.categories.index') }}">Cancel</a>
</div>
