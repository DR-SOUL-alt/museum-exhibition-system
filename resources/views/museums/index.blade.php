@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">Museums</div>

                    <div class="card-body">
                        <a href="{{ route('museums.create') }}" class="btn btn-success float-end">Add New Museum</a>
                        <hr class="mt-5">

                        <table class="table">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Exhibitions Count</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($museums as $museum)
                                <tr>
                                    <td>{{ $museum->id }}</td>
                                    <td>{{ $museum->name }}</td>
                                    <td>{{ $museum->exhibitions->count() }}</td>
                                    <td>
                                        <a href="{{ route('museums.edit', $museum->id) }}" class="btn btn-info btn-sm">Edit</a>
                                        <form action="{{ route('museums.destroy', $museum->id) }}" method="POST" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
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
