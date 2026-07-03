@extends('layouts.app')

@section('content')

<div class="row mb-4">

    <div class="col-md-12">

        <div class="card shadow border-0">

            <div class="card-body text-center py-5">

                <h1 class="fw-bold text-primary">
                    Material Inventory System
                </h1>

                <p class="text-muted fs-5">
                    Inventory Management Dashboard
                </p>

            </div>

        </div>

    </div>

</div>

<div class="row g-4">

    <div class="col-md-4">

        <div class="card shadow border-0 h-100">

            <div class="card-body text-center">

                <h3 class="text-primary">
                    Categories
                </h3>

                <p class="text-muted">
                    Manage Material Categories
                </p>

                <a href="{{ route('categories.index') }}"
                   class="btn btn-primary">

                    Open Module

                </a>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow border-0 h-100">

            <div class="card-body text-center">

                <h3 class="text-success">
                    Materials
                </h3>

                <p class="text-muted">
                    Manage Materials & Opening Balance
                </p>

                <a href="{{ route('materials.index') }}"
                   class="btn btn-success">

                    Open Module

                </a>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow border-0 h-100">

            <div class="card-body text-center">

                <h3 class="text-warning">
                    Transactions
                </h3>

                <p class="text-muted">
                    Manage Inward / Outward Quantity
                </p>

                <a href="{{ route('material-transactions.index') }}"
                   class="btn btn-warning">

                    Open Module

                </a>

            </div>

        </div>

    </div>

</div>

@endsection
