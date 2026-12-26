<x-app-layout>
    @include('books._style')
    <div class="bk bk-narrow">
        <form class="bk-card" method="POST" action="{{ route('books.update', $book) }}">
            <h2>✏️ Edit book</h2>
            @method('PATCH')
            @include('books._form')
        </form>
    </div>
</x-app-layout>
