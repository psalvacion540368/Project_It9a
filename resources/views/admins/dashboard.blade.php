@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Registered Users</h5>
                                    <p class="card-text">
                                        <?php 
                                        $sql ="SELECT id from users ";
                                        $query = DB::getPdo()->prepare($sql);
                                        $query->execute();
                                        $regusers = $query->rowCount();
                                        ?>
                                        {{ $regusers }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Listed Vehicles</h5>
                                    <p class="card-text">
                                        <?php 
                                        $sql1 ="SELECT id from vehicles ";
                                        $query1 = DB::getPdo()->prepare($sql1);
                                        $query1->execute();
                                        $totalvehicle = $query1->rowCount();
                                        ?>
                                        {{ $totalvehicle }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total Bookings</h5>
                                    <p class="card-text">
                                        <?php 
                                        $sql2 ="SELECT id from bookings ";
                                        $query2 = DB::getPdo()->prepare($sql2);
                                        $query2->execute();
                                        $bookings = $query2->rowCount();
                                        ?>
                                        {{ $bookings }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Listed Brands</h5>
                                    <p class="card-text">
                                        <?php 
                                        $sql3 ="SELECT id from brands ";
                                        $query3 = DB::getPdo()->prepare($sql3);
                                        $query3->execute();
                                        $brands = $query3->rowCount();
                                        ?>
                                        {{ $brands }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Subscribers</h5>
                                    <p class="card-text">
                                        <?php 
                                        $sql4 ="SELECT id from subscribers ";
                                        $query4 = DB::getPdo()->prepare($sql4);
                                        $query4->execute();
                                        $subscribers = $query4->rowCount();
                                        ?>
                                        {{ $subscribers }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Queries</h5>
                                    <p class="card-text">
                                        <?php 
                                        $sql6 ="SELECT id from contact_us_queries ";
                                        $query6 = DB::getPdo()->prepare($sql6);
                                        $query6->execute();
                                        $queries = $query6->rowCount();
                                        ?>
                                        {{ $queries }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Testimonials</h5>
                                    <p class="card-text">
                                        <?php 
                                        $sql5 ="SELECT id from testimonials ";
                                        $query5 = DB::getPdo()->prepare($sql5);
                                        $query5->execute();
                                        $testimonials = $query5->rowCount();
                                        ?>
                                        {{ $testimonials }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection