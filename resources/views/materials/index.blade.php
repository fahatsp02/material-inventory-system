@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

        <h4 class="mb-0">
            Material Management
        </h4>

        <a href="{{ route('materials.create') }}"
           class="btn btn-success shadow-sm">

            + Add Material

        </a>

    </div>

    <div class="card-body">

        {{-- Filter Section --}}
        <form method="GET"
              action="{{ route('materials.index') }}"
              class="row g-3 mb-4">

            <div class="col-md-4">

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

            <div class="col-md-5">

                <input type="text"
                       name="search"
                       list="materials-list"
                       value="{{ request('search') }}"
                       class="form-control"
                       placeholder="Search Material Name...">

                <datalist id="materials-list">

                    @foreach($allMaterials as $material)

                        <option value="{{ $material->name }}">

                    @endforeach

                </datalist>

            </div>

            <div class="col-md-3">

                <button type="submit"
                        class="btn btn-primary">

                    Search

                </button>

                <a href="{{ route('materials.index') }}"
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
                        <th>Material Name</th>
                        <th>Opening Balance</th>
                        <th>Current Balance</th>
                        <th class="text-center">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($materials as $material)

                        <tr>

                            <td>
                                {{ ($materials->currentPage() - 1) * $materials->perPage() + $loop->iteration }}
                            </td>

                            <td>
                                    <span class="badge bg-info">

                                        {{ $material->category->name }}

                                    </span>

                            </td>

                            <td>

                                {{ $material->name }}

                            </td>

                            <td>

                                {{ number_format($material->opening_balance, 2) }}

                            </td>

                            <td>

                                @if($material->current_balance > 0)

                                    <span class="badge bg-success">

                                        {{ number_format($material->current_balance, 2) }}

                                    </span>

                                @elseif($material->current_balance == 0)

                                    <span class="badge bg-secondary">

                                        {{ number_format($material->current_balance, 2) }}

                                    </span>

                                @else

                                    <span class="badge bg-danger">

                                        {{ number_format($material->current_balance, 2) }}

                                    </span>

                                @endif

                            </td>

                            <td class="text-center">

                                <a href="{{ route('materials.edit', $material) }}"
                                   class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <form action="{{ route('materials.destroy', $material) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this material?')">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center text-muted py-4">

                                📦 No Materials Found

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $materials->links() }}

        </div>

    </div>

</div>

@endsection
