@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="fw-bold mb-3">Edit Book</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('book.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Book Title</label>
                    <input type="text" name="titel" value="{{ $book->titel }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    @if($book->Picture)
                        <img src="{{ $book->Picture }}" style="height: 80px; border-radius: 8px;">
                    @else
                        <span class="text-muted">No Image</span>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Image</label>
                    <input type="file" name="Picture" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" value="{{ $book->author }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Publisher</label>
                    <input type="text" name="publisher" value="{{ $book->publisher }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-control" required>{{ $book->description }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" value="{{ $book->quantity }}" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" name="price" value="{{ $book->price }}" step="0.01" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Type</label>
                        <select name="type_id" class="form-select" required>
                            @foreach($types as $t)
                                <option value="{{ $t->id }}" @selected($t->id == $book->type_id)>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button class="btn btn-success">Update</button>
                <a href="{{ route('book.index') }}" class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>

</div>

@endsection
