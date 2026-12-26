<x-app-layout>
    @include('books._style')
    <div class="bk bk-narrow">
        <div class="bk-card">
            <h2>{{ $book->title }}</h2>
            <p>👤 {{ $book->author }}</p>
            <p>ISBN: {{ $book->isbn }}</p>
            <p> {{ $book->published_year }} ·  {{ $book->pages }} pages</p>
            <p class="bk-muted">{{ $book->description }}</p>
            <div class="bk-actions">
                <a class="bk-btn" href="{{ route('books.index') }}">← Back</a>
                <a class="bk-btn bk-primary" href="{{ route('books.edit', $book) }}">Edit</a>
            </div>
        </div>
    </div>
</x-app-layout>
