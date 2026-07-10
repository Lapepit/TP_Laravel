@extends('CaissierLayout.master')

@section('title', 'Edit Account - MCB Bank')

@section('content')
<div class="container">
    <div class="card w-100 text-center shadowBlue">

        <div class="card-header">
            Edit Account
        </div>

        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            @foreach($errors->all() as $error)
                <div class="alert alert-danger">
                    {{ $error }}
                </div>
            @endforeach
        @endif

        <div class="card-body bg-dark text-white">

            <form method="POST" action="{{ route('accounts.update', $account->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <table class="table table-bordered table-sm text-left">
                    <tbody>

                        <tr>
                            <th>Name</th>
                            <td>
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ old('name', $account->name) }}"
                                       required>
                            </td>

                            <th>CNIC</th>
                            <td>
                                <input type="text"
                                       name="cnic"
                                       class="form-control"
                                       value="{{ old('cnic', $account->cnic) }}"
                                       required>
                            </td>
                        </tr>

                        <tr>
                            <th>Account Number</th>
                            <td>
                                <input type="text"
                                       name="accountNo"
                                       class="form-control"
                                       value="{{ old('accountNo', $account->account_no) }}"
                                       readonly>
                            </td>

                            <th>Account Type</th>
                            <td>
                                <select name="accountType" class="form-control">

                                    <option value="current"
                                        {{ $account->account_type == 'current' ? 'selected' : '' }}>
                                        Current
                                    </option>

                                    <option value="saving"
                                        {{ $account->account_type == 'saving' ? 'selected' : '' }}>
                                        Saving
                                    </option>

                                </select>
                            </td>
                        </tr>

                        <tr>
                            <th>City</th>
                            <td>
                                <input type="text"
                                       name="city"
                                       class="form-control"
                                       value="{{ old('city', $account->city) }}"
                                       required>
                            </td>

                            <th>Address</th>
                            <td>
                                <input type="text"
                                       name="address"
                                       class="form-control"
                                       value="{{ old('address', $account->address) }}"
                                       required>
                            </td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email', $account->email) }}"
                                       required>
                            </td>

                            <th>Password</th>
                            <td>
                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Laisser vide pour ne pas modifier">
                            </td>
                        </tr>

                        <tr>
                            <th>Balance</th>
                            <td>
                                <input type="number"
                                       name="balance"
                                       class="form-control"
                                       value="{{ old('balance', $account->balance) }}"
                                       required>
                            </td>

                            <th>Source</th>
                            <td>
                                <input type="text"
                                       name="source"
                                       class="form-control"
                                       value="{{ old('source', $account->source) }}"
                                       required>
                            </td>
                        </tr>

                        <tr>
                            <th>Contact</th>
                            <td>
                                <input type="text"
                                       name="number"
                                       class="form-control"
                                       value="{{ old('number', $account->contact) }}"
                                       required>
                            </td>

                            <th>Photo</th>
                            <td>
                                <input type="file"
                                       name="image"
                                       class="form-control">
                            </td>
                        </tr>

                        <tr>
                            <td colspan="4" class="text-center">

                                <button type="submit" class="btn btn-success">
                                    Update Account
                                </button>

                                <a href="{{ route('caissier.accounts') }}" class="btn btn-secondary">
                                    Cancel
                                </a>

                            </td>
                        </tr>

                    </tbody>
                </table>

            </form>

        </div>

        <div class="card-footer">
            MCB Bank
        </div>

    </div>
</div>
@endsection