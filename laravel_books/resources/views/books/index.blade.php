<x-app-layout>
    @include('books._style')
    <div class="bk">
        @if (session('success'))
            <div class="bk-alert">✓ {{ session('success') }}</div>
        @endif
        <div class="bk-top">
            <div>
                <h2>Books</h2>
                <span class="bk-muted">{{ $books->total() }} books in the library</span>
            </div>
            <a class="bk-btn bk-primary" href="{{ route('books.create') }}">＋ Add new book</a>
        </div>
        <div class="bk-grid">
            @forelse ($books as $book)
                <div class="bk-card">
                    <div class="bk-icon">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 5a2 2 0 0 1 2-2h14v15H6a2 2 0 0 0-2 2zM4 20a2 2 0 0 0 2 1h14v-3"/></svg>
                    </div>
                    <div class="bk-title">{{ $book->title }}</div>
                    <div class="bk-muted">{{ $book->author }}</div>
                    <div class="bk-muted">{{ $book->published_year }} · {{ $book->pages }} pages  · ISBN : {{ $book->isbn }} </div>
                    <div class="bk-actions">
                        <a class="bk-btn" href="{{ route('books.show', $book) }}">Show</a>
                        <a class="bk-btn" href="{{ route('books.edit', $book) }}">Edit</a>
                        <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete this book?')">
                            @csrf @method('DELETE')
                            <button class="bk-btn bk-danger" title="Delete">🗑</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bk-card">No books found</div>
            @endforelse
        </div>
        @if ($books->hasPages())
            <div class="bk-pages">
                @if ($books->previousPageUrl()) <a class="bk-btn" href="{{ $books->previousPageUrl() }}">← Previous</a> @endif
                <span class="bk-muted">{{ $books->currentPage() }} / {{ $books->lastPage() }}</span>
                @if ($books->nextPageUrl()) <a class="bk-btn" href="{{ $books->nextPageUrl() }}">Next →</a> @endif
            </div>
        @endif
    </div>
</x-app-layout>
