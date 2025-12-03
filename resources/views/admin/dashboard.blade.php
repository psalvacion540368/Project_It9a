@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="row">
        <div class="col-md-12">
            <h1 class="page-title">Dashboard</h1>

            {{-- FIRST ROW --}}
            <div class="row">
                <div class="col-md-3">
                    <div class="panel panel-default">
                        <div class="panel-body bk-primary text-light">
                            <div class="stat-panel text-center">
                                <div class="stat-panel-number h1">{{ $regUsers }}</div>
                                <div class="stat-panel-title text-uppercase">Reg Users</div>
                            </div>
                        </div>
                        <a href="{{ url('admin/reg-users') }}" class="block-anchor panel-footer text-center">
                            Full Detail <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="panel panel-default">
                        <div class="panel-body bk-success text-light">
                            <div class="stat-panel text-center">
                                <div class="stat-panel-number h1">{{ $totalVehicles }}</div>
                                <div class="stat-panel-title text-uppercase">Listed Vehicles</div>
                            </div>
                        </div>
                        <a href="{{ url('admin/manage-vehicles') }}" class="block-anchor panel-footer text-center">
                            Full Detail <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="panel panel-default">
                        <div class="panel-body bk-info text-light">
                            <div class="stat-panel text-center">
                                <div class="stat-panel-number h1">{{ $bookings }}</div>
                                <div class="stat-panel-title text-uppercase">Total Bookings</div>
                            </div>
                        </div>
                        <a href="{{ url('admin/manage-bookings') }}" class="block-anchor panel-footer text-center">
                            Full Detail <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="panel panel-default">
                        <div class="panel-body bk-warning text-light">
                            <div class="stat-panel text-center">
                                <div class="stat-panel-number h1">{{ $brands }}</div>
                                <div class="stat-panel-title text-uppercase">Listed Brands</div>
                            </div>
                        </div>
                        <a href="{{ url('admin/manage-brands') }}" class="block-anchor panel-footer text-center">
                            Full Detail <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- SECOND ROW --}}
            <div class="row mt-4">

                <div class="col-md-3">
                    <div class="panel panel-default">
                        <div class="panel-body bk-primary text-light">
                            <div class="stat-panel text-center">
                                <div class="stat-panel-number h1">{{ $subscribers }}</div>
                                <div class="stat-panel-title text-uppercase">Subscribers</div>
                            </div>
                        </div>
                        <a href="{{ url('admin/manage-subscribers') }}" class="block-anchor panel-footer text-center">
                            Full Detail <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="panel panel-default">
                        <div class="panel-body bk-success text-light">
                            <div class="stat-panel text-center">
                                <div class="stat-panel-number h1">{{ $queries }}</div>
                                <div class="stat-panel-title text-uppercase">Queries</div>
                            </div>
                        </div>
                        <a href="{{ url('admin/manage-contactquery') }}" class="block-anchor panel-footer text-center">
                            Full Detail <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="panel panel-default">
                        <div class="panel-body bk-info text-light">
                            <div class="stat-panel text-center">
                                <div class="stat-panel-number h1">{{ $testimonials }}</div>
                                <div class="stat-panel-title text-uppercase">Testimonials</div>
                            </div>
                        </div>
                        <a href="{{ url('admin/testimonials') }}" class="block-anchor panel-footer text-center">
                            Full Detail <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
