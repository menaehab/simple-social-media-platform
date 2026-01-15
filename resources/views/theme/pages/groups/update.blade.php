@extends('app')

@section('content')
    <div class="container mt-4">
        <h1>Update Group</h1>
        <form action="{{ route('groups.update', $group) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">name</label>
                <input type="text" class="form-control" placeholder="enter group name" name="name"
                    value="{{ old('name', $group->name) }}">
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">description</label>
                <textarea class="form-control" rows="3" placeholder="enter group description" name="description">{{ old('description', $group->description) }}</textarea>
                @error('description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update Group</button>
        </form>
    </div>
@endsection
