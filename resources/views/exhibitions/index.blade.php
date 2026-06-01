@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">Exhibitions</div>

                    <div class="card-body">
                        @auth
                            <a href="{{ route('exhibitions.create') }}" class="btn btn-success float-end mb-3">Add New Exhibition</a>
                        @endauth

                        <!-- Filter by Museum -->
                        <form method="GET" action="{{ route('exhibitions.index') }}" class="mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <select name="museum_id" class="form-control">
                                        <option value="">All Museums</option>
                                        @foreach($museums as $museum)
                                            <option value="{{ $museum->id }}" {{ request('museum_id') == $museum->id ? 'selected' : '' }}>
                                                {{ $museum->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                    <a href="{{ route('exhibitions.index') }}" class="btn btn-secondary">Reset</a>
                                </div>
                            </div>
                        </form>

                        <hr>

                        <table class="table">
                            <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Date</th>
                                <th>Museum</th>
                                @auth
                                    <th>Actions</th>
                                @endauth
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($exhibitions as $exhibition)
                                <tr>
                                    <td>{{ $exhibition->title }}</td>
                                    <td>{{ Str::limit($exhibition->description, 100) }}</td>
                                    <td>{{ $exhibition->date }}</td>
                                    <td>
                                        @if($exhibition->museum)
                                            {{ $exhibition->museum->name }}
                                        @else
                                            <span class="text-danger">[Museum deleted]</span>
                                        @endif
                                    </td>
                                    @auth
                                        <td>
                                            <a href="{{ route('exhibitions.edit', $exhibition->id) }}" class="btn btn-info btn-sm">Edit</a>
                                            <form action="{{ route('exhibitions.destroy', $exhibition->id) }}" method="POST" style="display:inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    @endauth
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
