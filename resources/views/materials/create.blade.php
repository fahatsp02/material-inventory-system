@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-7">

        <div class="card shadow border-0">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">
                    Add Material
                </h5>

            </div>

            <div class="card-body">

                <form action="{{ route('materials.store') }}"
                    method="POST">

                    @csrf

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

                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id') == $category->id)>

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
                            value="{{ old('name') }}"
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
                            value="{{ old('opening_balance') }}"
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
                            class="btn btn-success px-4">

                            Save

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
