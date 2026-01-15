@extends('app')

@section('content')
    <div class="container mt-5">
        <div class="jumbotron">
            <h1 class="display-4">Welcome to {{ config('app.name') }}</h1>
            <p class="lead">This is the home page of your social media platform.</p>
            <hr class="my-4">
            <p>Explore and connect with others!</p>
            <a class="btn btn-primary mb-4" href="{{ route('groups.create') }}" role="button">Create New Group</a>
            @if (session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <h2>Recent Groups</h2>
            @if ($groups->count())
                <ul class="list-group">
                    @foreach ($groups as $group)
                        <a href="{{ route('groups.show', $group) }}" class="text-decoration-none text-dark">
                            <li class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>{{ $group->name }}</h5>
                                <span class="d-flex justify-content-between align-items-center">
                                    <h5>{{ $group->user->name }}</h5>
                                    {{-- update & delete buton here !!! --}}
                                    @if (auth()->user()->id == $group->user_id)
                                        <div class="mx-2">
                                            <a class="btn btn-sm btn-warning" href="{{ route('groups.edit', $group) }}">
                                                <i class="fa-solid fa-pen-to-square text-white"></i>
                                            </a>
                                            <form action="{{ route('groups.destroy', $group) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this group?')">
                                                    <i class="fa-solid fa-trash-can text-white"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </span>
                            </div>
                            <p>{{ str($group->description)->limit(100) }}</p>
                            <small class="text-muted">Created at: {{ $group->created_at->format('M d, Y') }}</small>
                        </li>
                        </a>
                    @endforeach
                </ul>
                <div class="mt-4">
                    {{ $groups->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
