@csrf
@foreach (['title' => 'Title', 'author' => 'Author', 'isbn' => 'ISBN', 'published_year' => 'Published year', 'pages' => 'Pages', 'description' => 'Description'] as $field => $label)
    <div>
        <label for="{{ $field }}">{{ $label }}</label>
        @if ($field === 'description')
            <textarea id="{{ $field }}" name="{{ $field }}" rows="4">{{ old($field, $book->$field) }}</textarea>
        @else
            <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $book->$field) }}">
        @endif
        @error($field) <span class="bk-error">{{ $message }}</span> @enderror
    </div>
@endforeach
<div class="bk-actions">
    <a class="bk-btn" href="{{ route('books.index') }}">Cancel</a>
    <button class="bk-btn bk-primary">💾 Save</button>
</div>
