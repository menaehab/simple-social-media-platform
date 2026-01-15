@extends('app')

@section('content')
    <div class="container mt-5">
        <h1>{{ $group->name }}</h1>
        <p>{{ $group->description }}</p>
        <small class="text-muted">Created by: {{ $group->user->name }} on
            {{ \Carbon\Carbon::parse($group->created_at)->diffForHumans() }}</small>
        <div class="border w-100 p-3">
            @foreach ($group->messages as $message)
                <div class="card mb-2">
                    <div class="card-body">
                        <div>{{ $message->user->name }}: {{ $message->content }}
                            ({{ \Carbon\Carbon::parse($message->created_at)->diffForHumans() }})
                        </div>
                        @if (auth()->user()->id == $message->user_id)
                            <form action="{{ route('messages.destroy', $message) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger mt-2"
                                    onclick="return confirm('Are you sure you want to delete this message?')">
                                    <i class="fa-solid fa-trash-can text-white"></i> Delete
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="position-absolute bottom-0 start-0 end-0 m-4">
            <form action="{{ route('messages.store', $group) }}" method="POST" id="message-form"
                class="d-flex justify-content-center">
                @csrf
                <textarea id="message-input" class="form-control w-50" name="content"
                    placeholder="Write a message... (Enter to send, Shift+Enter for newline)"></textarea>
            </form>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var textarea = document.getElementById('message-input');
                var form = document.getElementById('message-form');
                if (textarea && form) {
                    textarea.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter' && !e.shiftKey) {
                            e.preventDefault();
                            form.submit();
                        }
                    });
                }
            });
        </script>
    </div>
@endsection
