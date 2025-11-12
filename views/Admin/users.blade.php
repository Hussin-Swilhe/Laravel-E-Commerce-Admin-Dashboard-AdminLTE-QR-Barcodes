@extends('adminlte::page')

@section('title', 'Dashborad Admin')

@section('content_header')
    <h1>Users</h1>
@endsection

@section('content')
      <h3>List Of Users</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{$user->id}}</td>
                    <td>{{$user->name}}</td>
                    <td>{{$user->email}}</td>
                    <td>{{$user->role}}</td>
                <tr>
            @endforeach

        </tbody>
    </table>
@endsection
