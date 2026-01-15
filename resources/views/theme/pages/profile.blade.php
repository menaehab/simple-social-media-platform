@extends('app')

@section('content')
    <div class="container mt-5">
        <h1>Profile</h1>
        <h1>{{ auth()->user()->name }}</h1>

        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/profile') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Avatar</label>
                @if(auth()->user()->getFirstMediaUrl('avatars','avatar'))
                    <div class="mb-2">
                        <img src="{{ auth()->user()->getFirstMediaUrl('avatars','avatar') }}" alt="avatar" class="rounded-circle" style="width:80px;height:80px;object-fit:cover;">
                    </div>
                @endif
                <input class="form-control @error('avatar') is-invalid @enderror" type="file" name="avatar" accept="image/*">
                @error('avatar')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-primary">Update Profile</button>
        </form>
    </div>
@endsection
