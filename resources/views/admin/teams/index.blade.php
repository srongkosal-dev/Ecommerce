@extends('layouts.admin')

@section('title', 'Teams')
@section('actions')<a class="button button-red" href="{{ route('admin.teams.create') }}">+ NEW TEAM</a>@endsection

@section('content')
    <section class="admin-card">
        <table class="data-table">
            <thead><tr><th></th><th>Team</th><th>Type</th><th>Products</th><th>Order</th><th></th></tr></thead>
            <tbody>
                @forelse ($teams as $team)
                    <tr>
                        <td><img class="admin-thumb admin-thumb-contain" src="{{ $team->logoUrl() }}" alt=""></td>
                        <td><strong>{{ $team->name }}</strong><br><small class="muted">/team/{{ $team->slug }}</small></td>
                        <td>{{ $team->type === 'national' ? 'National team' : 'Club' }}</td>
                        <td>{{ $team->products_count }}</td>
                        <td>{{ $team->sort_order }}</td>
                        <td class="row-actions">
                            <a href="{{ route('admin.teams.edit', $team) }}">Edit</a>
                            <form method="post" action="{{ route('admin.teams.destroy', $team) }}" data-confirm="Delete {{ $team->name }}? Its products stay in the store.">@csrf @method('DELETE')<button type="submit">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No teams yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
