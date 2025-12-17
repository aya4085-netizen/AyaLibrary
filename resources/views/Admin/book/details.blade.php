@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="fw-bold mb-3">Book Details</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <p><strong>Title:</strong> {{ $book->titel }}</p>
            <p><strong>Author:</strong> {{ $book->author }}</p>
            <p><strong>Publisher:</strong> {{ $book->publisher }}</p>
            <p><strong>Type:</strong> {{ $book->type }}</p>
            <p><strong>Price:</strong> {{ $book->price }}</p>
            <p><strong>Quantity:</strong> {{ $book->quantity }}</p>
            <p><strong>Description:</strong> {{ $book->description }}</p>

            @if($book->Picture)
                <p><strong>Book Image:</strong></p>
                <img src="{{ $book->Picture }}" class="img-fluid rounded" style="max-height: 250px;">
            @endif
            <br>

            <a href="{{ route('book.index') }}" class="btn btn-secondary mt-3">Back</a>

        </div>
    </div>

</div>

@endsection
