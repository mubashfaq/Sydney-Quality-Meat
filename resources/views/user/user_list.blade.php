@extends('layouts.admin_app')

@section('content')


    <div class="container  mt-3 p-3 rounded-3" style="background-color: rgb(248, 247, 245) ">


        <h2 class="m-3">All Users</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    @can('user-delete')
                        <th>Delete</th>
                    @endcan
                    @can('user-edit')
                        <th>Update</th>
                    @endcan
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }} </td>
                        <td>{{ $user->email }} </td>
                        <td>
                            @foreach ($user->getRoleNames() as $role)
                                <span class="badge bg-primary">{{ $role }}</span>
                            @endforeach
                        </td>

                        @can('user-delete')
                            <td>
                                <form action="{{ route('userDelete', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                </form>
                            </td>
                        @endcan

                        @can('user-edit')
                            <td>
                                <a href="{{ route('userEdit', $user->id) }}" class="btn btn-warning btn-sm">Update</a>
                            </td>
                        @endcan
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
@endsection
