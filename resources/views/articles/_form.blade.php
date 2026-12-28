@csrf

<div class="form__group">
    <label for="date">Дата</label>
    <input type="date" id="date" name="date"
           value="{{ old('date', isset($article) ? $article->date->format('Y-m-d') : now()->format('Y-m-d')) }}"
           class="@error('date') is-invalid @enderror">
    @error('date')
        <div class="form__error">{{ $message }}</div>
    @enderror
</div>

<div class="form__group">
    <label for="name">Название</label>
    <input type="text" id="name" name="name" value="{{ old('name', $article->name ?? '') }}"
           class="@error('name') is-invalid @enderror">
    @error('name')
        <div class="form__error">{{ $message }}</div>
    @enderror
</div>

<div class="form__group">
    <label for="short_desc">Краткое описание</label>
    <input type="text" id="short_desc" name="short_desc" value="{{ old('short_desc', $article->short_desc ?? '') }}"
           class="@error('short_desc') is-invalid @enderror">
    @error('short_desc')
        <div class="form__error">{{ $message }}</div>
    @enderror
</div>

<div class="form__group">
    <label for="desc">Текст новости</label>
    <textarea id="desc" name="desc" rows="8"
              class="@error('desc') is-invalid @enderror">{{ old('desc', $article->desc ?? '') }}</textarea>
    @error('desc')
        <div class="form__error">{{ $message }}</div>
    @enderror
</div>

<div class="form__group">
    <label>Картинка</label>
    <div class="image-choice">
        @foreach ($images as $image)
            <label class="image-choice__item">
                <input type="radio" name="preview_image" value="{{ $image }}"
                       @checked(old('preview_image', $article->preview_image ?? $images[0]) === $image)>
                <img src="{{ asset('images/' . $image) }}" alt="">
            </label>
        @endforeach
    </div>
    @error('preview_image')
        <div class="form__error">{{ $message }}</div>
    @enderror
</div>
