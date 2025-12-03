@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Manage Bookings</div>

                <div class="card-body">
                    @if ($error)
                        <div class="alert alert-danger" role="alert">
                            <strong>ERROR:</strong> {{ $error }}
                        </div>
                    @elseif ($msg)
                        <div class="alert alert-success" role="alert">
                            <strong>SUCCESS:</strong> {{ $msg }}
                        </div>
                    @endif

                    <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Vehicle</th>
                                <th>From Date</th>
                                <th>To Date</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Posting date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Vehicle</th>
                                <th>From Date</th>
                                <th>To Date</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Posting date</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach ($bookings as $booking)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $booking->FullName }}</td>
                                    <td><a href="edit-vehicle.php?id={{ $booking->vid }}">{{ $booking->BrandName }}, {{ $booking->VehiclesTitle }}</a></td>
                                    <td>{{ $booking->FromDate }}</td>
                                    <td>{{ $booking->ToDate }}</td>
                                    <td>{{ $booking->message }}</td>
                                    <td>
                                        @if ($booking->Status == 0)
                                            Not Confirmed yet
                                        @elseif ($booking->Status == 1)
                                            Confirmed
                                        @else
                                            Cancelled
                                        @endif
                                    </td>
                                    <td>{{ $booking->PostingDate }}</td>
                                    <td>
                                        <a href="manage-bookings.php?aeid={{ $booking->id }}" onclick="return confirm('Do you really want to Confirm this booking')"> Confirm</a> /
                                        <a href="manage-bookings.php?eid={{ $booking->id }}" onclick="return confirm('Do you really want to Cancel this Booking')"> Cancel</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection