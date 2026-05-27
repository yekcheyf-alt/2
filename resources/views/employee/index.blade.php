@extends('layouts.app')


@section('content')
    <div class="container">
        <h1>Employee List</h1>
        <a href="{{ route('employee.create') }}" class="btn btn-primary mb-3">Add Employee</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Middle Name</th>
                    <th>Address</th>
                    <th>Age</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employee as $employees)
                    <tr>
                        <td>{{ $employees->id }}</td>
                        <td>{{ $employees->fname }}</td>
                        <td>{{ $employees->lname }}</td>
                        <td>{{ $employees->mname }}</td>
                        <td>{{ $employees->address }}</td>
                        <td>{{ $employees->age }}</td>

                        <td>
                            <a href="{{ route('employee.edit', $employees->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ route('employee.destroy', $employees->id) }}" class="btn btn-sm btn-danger" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $employees->id }}').submit();">Delete</a>
                            <form id="delete-form-{{ $employees->id }}" action="{{ route('employee.destroy', $employees->id) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

