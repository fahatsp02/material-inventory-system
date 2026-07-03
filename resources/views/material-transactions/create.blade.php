@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-7">

        <div class="card shadow border-0">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">
                    Add Material Transaction
                </h5>

            </div>

            <div class="card-body">

                <form action="{{ route('material-transactions.store') }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Material
                        </label>

                        <select name="material_id"
                                class="form-select">

                            <option value="">
                                Select Material
                            </option>

                            @foreach($materials as $material)

                                <option value="{{ $material->id }}"
                                    {{ old('material_id') == $material->id ? 'selected' : '' }}>

                                    {{ $material->category->name }}
                                    -
                                    {{ $material->name }}

                                </option>

                            @endforeach

                        </select>

                        @error('material_id')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Transaction Date
                        </label>

                        <input
                            type="date"
                            name="transaction_date"
                            value="{{ old('transaction_date') }}"
                            class="form-control">

                        @error('transaction_date')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Quantity
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="quantity"
                            value="{{ old('quantity') }}"
                            class="form-control shadow-sm"
                            placeholder="Example: 10 or -5">

                        <small class="text-muted">
                            Positive = Inward, Negative = Outward
                        </small>

                        <br>

                        @error('quantity')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="text-center mt-4">

                        <button type="submit"
                                class="btn btn-success px-4">

                            Save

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
