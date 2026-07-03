@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

        <h4 class="mb-0">
            Material Transactions
        </h4>

        <a href="{{ route('material-transactions.create') }}"
           class="btn btn-success shadow-sm">

            + Add Transaction

        </a>

    </div>

    <div class="card-body">

        {{-- Filter Section --}}
        <form method="GET"
              action="{{ route('material-transactions.index') }}"
              class="row g-3 mb-4">

            <div class="col-md-3">

                <select name="category_id"
                        class="form-select">

                    <option value="">
                        All Categories
                    </option>

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}"
                            {{ request('category_id') == $category->id ? 'selected' : '' }}>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3">

                <select name="material_id"
                        class="form-select">

                    <option value="">
                        All Materials
                    </option>

                    @foreach($materials as $material)

                        <option value="{{ $material->id }}"
                            {{ request('material_id') == $material->id ? 'selected' : '' }}>

                            {{ $material->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3">

                <input type="text"
                       name="search"
                       list="materials-list"
                       value="{{ request('search') }}"
                       class="form-control"
                       placeholder="Search Material Name...">

                <datalist id="materials-list">

                    @foreach($materials as $material)

                        <option value="{{ $material->name }}">

                    @endforeach

                </datalist>

            </div>

            <div class="col-md-3">

                <button type="submit"
                        class="btn btn-primary">

                    Search

                </button>

                <a href="{{ route('material-transactions.index') }}"
                   class="btn btn-secondary">

                    Reset

                </a>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>#</th>
                        <th>Category</th>
                        <th>Material</th>
                        <th>Date</th>
                        <th>Quantity</th>
                        <th class="text-center">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($transactions as $transaction)

                        <tr>

                            <td>

                                {{ ($transactions->currentPage() - 1) * $transactions->perPage() + $loop->iteration }}

                            </td>

                            <td>

                                <span class="badge bg-info">

                                    {{ $transaction->material->category->name }}

                                </span>

                            </td>

                            <td>

                                {{ $transaction->material->name }}

                            </td>

                            <td>

                                {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d-m-Y') }}

                            </td>

                            <td>

                                @if($transaction->quantity >= 0)

                                    <span class="badge bg-success">

                                        +{{ number_format($transaction->quantity, 2) }}

                                    </span>

                                @else

                                    <span class="badge bg-danger">

                                        {{ number_format($transaction->quantity, 2) }}

                                    </span>

                                @endif

                            </td>

                            <td class="text-center">

                                <form action="{{ route('material-transactions.destroy', $transaction) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this transaction?')">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center text-muted py-4">

                                📦 No Transactions Found

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $transactions->links() }}

        </div>

    </div>

</div>

@endsection
