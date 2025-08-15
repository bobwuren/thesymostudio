@extends('admin.adminlayout.admin')
{{-- @extends('admin.adminsetting.index') --}}
@section('title', 'Dashboard')

@section('content')


    {{-- Cartes de statistiques --}}
    <div class="row">
        <div class="col-lg-4 col-md-6">
            <div class="stat-card stat-card-purple">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h5>Total Users</h5>
                <h2>{{ $userCount }}</h2>
                <p>Increased by 10%</p>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="stat-card stat-card-blue">
                <div class="card-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h5>Total Profit</h5>
                <h2>GH₵25,080</h2>
                <p>Increased by 50%</p>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="stat-card stat-card-orange">
                <div class="card-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h5>Unique Visitors</h5>
                <h2>258080</h2>
                <p>Increased by 30%</p>
            </div>
        </div>
    </div>

    {{-- Tableau des derniers utilisateurs --}}
    <div class="card data-table-card mt-4">
        <div class="card-header">
            Standard Data Table
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Usertype</th>
                        <th>Joined</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestUsers as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>Admin</td>
                        <td>{{ $user->created_at->format('jS F, Y') }}</td>
                        <td><span class="badge status-pending">Pending</span></td>
                        <td><a href="{{ route('admin.content.edit',) }}" class="btn btn-sm btn-primary"></td>

            </a>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
