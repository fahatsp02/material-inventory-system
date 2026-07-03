@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-7">

        <div class="card shadow border-0">

            <div class="card-header bg-warning">

                <h5 class="mb-0 text-dark">
                    Edit Material
                </h5>

            </div>

            <div class="card-body">

                <form action="{{ route('materials.update', $material) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Category
                        </label>

                        <select name="category_id"
                                class="form-select">

                            <option value="">
                                Select Category
                            </option>

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $material->category_id) == $category->id ? 'selected' : '' }}>

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                        @error('category_id')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Material Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $material->name) }}"
                            class="form-control shadow-sm"
                            placeholder="Enter Material Name">

                        @error('name')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Opening Balance
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            name="opening_balance"
                            value="{{ old('opening_balance', $material->opening_balance) }}"
                            class="form-control shadow-sm"
                            placeholder="Enter Opening Balance">

                        @error('opening_balance')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="text-center mt-4">

                        <button type="submit"
                                class="btn btn-primary px-4">

                            Update

                        </button>

                        <a href="{{ route('materials.index') }}"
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
