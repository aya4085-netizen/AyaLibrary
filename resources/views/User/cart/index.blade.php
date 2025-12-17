@extends('layouts.main')

@section('content')
<div class="container mt-4">

    <h3 class="mb-4">My Cart</h3>

    {{-- alerts --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($cartitem->count() == 0)
        <div class="alert alert-info">
            Your cart is empty
        </div>
    @else
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Book</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            @php $grandTotal = 0; @endphp

            @foreach($cartitem as $item)
                @php
                    $total = $item->quntity * $item->book->price;
                    $grandTotal += $total;
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->book->title }}</td>
                    <td>{{ number_format($item->book->price, 2) }}</td>

                    <td>
                        <div class="d-flex justify-content-center gap-1">

                            {{-- remove --}}
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $item->book_id }}">
                                <button class="btn btn-sm btn-outline-danger">-</button>
                            </form>

                            <span class="px-2">{{ $item->quntity }}</span>

                            {{-- add --}}
                            <form action="{{ route('cart.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $item->book_id }}">
                                <button class="btn btn-sm btn-outline-success">+</button>
                            </form>

                        </div>
                    </td>

                    <td>{{ number_format($total, 2) }}</td>

                    <td>
                        <form action="{{ route('cart.destroy') }}" method="POST"
                              onsubmit="return confirm('Delete this item?')">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="book_id" value="{{ $item->book_id }}">
                            <button class="btn btn-sm btn-danger">
                                Remove
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="text-end">
            <h4>Total: <span class="text-success">
                {{ number_format($grandTotal, 2) }}
            </span></h4>
        </div>

    @endif

</div>
@endsection
