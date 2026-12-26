<x-app-layout>
    @include('books._style')
    <div class="bk bk-narrow">
        <form class="bk-card" method="POST" action="{{ route('books.store') }}">
            <h2>+ New book</h2>
            
            @include('books._form')
        </form>
    </div>
</x-app-layout>
