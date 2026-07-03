@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-7">

        <div class="card shadow border-0">

            <div class="card-header bg-warning">

                <h5 class="mb-0 text-dark">
                    Edit Material Transaction
                </h5>

            </div>

            <div class="card-body">

                <form action="{{ route('material-transactions.update', $materialTransaction) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Material
                        </label>

                        <select name="material_id"
                                class="form-select">

                            @foreach($materials as $material)

                                <option value="{{ $material->id }}"
                                    {{ old('material_id', $materialTransaction->material_id) == $material->id ? 'selected' : '' }}>

                                    {{ $material->category->name }}
                                    -
                                    {{ $material->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Transaction Date
                        </label>

                        <input
                            type="date"
                            name="transaction_date"
                            value="{{ old('transaction_date', $materialTransaction->transaction_date) }}"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Quantity
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="quantity"
                            value="{{ old('quantity', $materialTransaction->quantity) }}"
                            class="form-control shadow-sm">

                    </div>

                    <div class="text-center mt-4">

                        <button type="submit"
                                class="btn btn-primary px-4">

                            Update

                        </button>

                        <a href="{{ route('material-transactions.index') }}"
                           class="btn btn-secondary px-4">

                            Back

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
