@extends('CaissierLayout.master')

@section('title','Client Details')

@section('content')

<div class="container">

    <div class="card shadowBlue">

        <div class="card-header">
            Client Details
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th>Name</th>
                    <td>{{ $account->name }}</td>
                </tr>

                <tr>
                    <th>CNIC</th>
                    <td>{{ $account->cnic }}</td>
                </tr>

                <tr>
                    <th>Account Number</th>
                    <td>{{ $account->account_no }}</td>
                </tr>

                <tr>
                    <th>Account Type</th>
                    <td>{{ $account->account_type }}</td>
                </tr>

                <tr>
                    <th>City</th>
                    <td>{{ $account->city }}</td>
                </tr>

                <tr>
                    <th>Address</th>
                    <td>{{ $account->address }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $account->email }}</td>
                </tr>

                <tr>
                    <th>Balance</th>
                    <td>{{ $account->balance }}</td>
                </tr>

                <tr>
                    <th>Source</th>
                    <td>{{ $account->source }}</td>
                </tr>

                <tr>
                    <th>Contact</th>
                    <td>{{ $account->contact }}</td>
                </tr>

            </table>

            <a href="{{ route('caissier.accounts') }}" class="btn btn-secondary">
                Back
            </a>

        </div>

    </div>

</div>

@endsection