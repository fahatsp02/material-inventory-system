@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="card shadow border-0">

            <div class="card-header bg-warning">

                <h5 class="mb-0 text-dark">
                    Edit Category
                </h5>

            </div>

            <div class="card-body">

                <form action="{{ route('categories.update', $category) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Category Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $category->name) }}"
                            class="form-control shadow-sm"
                            placeholder="Enter Category Name">

                        @error('name')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Category Code
                        </label>

                        <input
                            type="text"
                            name="code"
                            value="{{ old('code', $category->code) }}"
                            class="form-control shadow-sm"
                            placeholder="Enter Category Code">

                        @error('code')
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

                        <a href="{{ route('categories.index') }}"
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
