@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
    <section class="admin-card">
        @forelse ($messages as $message)
            <article @class(['admin-message', 'is-unread' => ! $message->is_read])>
                <header>
                    <strong>{{ $message->subject }}</strong>
                    <span class="muted">{{ $message->name }} · <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}">{{ $message->email }}</a> · {{ $message->created_at->diffForHumans() }}</span>
                </header>
                <p>{{ $message->message }}</p>
                <form method="post" action="{{ route('admin.messages.update', $message) }}">@csrf @method('PUT')<button class="text-button" type="submit">Mark as {{ $message->is_read ? 'unread' : 'read' }}</button></form>
            </article>
        @empty
            <p class="muted">No messages yet.</p>
        @endforelse
        {{ $messages->links() }}
    </section>
@endsection
