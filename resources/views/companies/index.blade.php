@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold">Companies</h2>
            @if(Auth::check() && Auth::user()->isSuperAdmin())
                <a href="{{ route('companies.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">Invite Company</a>
            @endif
            @if(Auth::check() && Auth::user()->isAdmin())
                <a href="{{ route('companies.users.create', Auth::user()->company_id) }}" class="px-3 py-2 bg-green-600 text-white rounded">Create User</a>
            @endif
        </div>

        {{-- flashes are displayed globally via partials/flash included in layout --}}

        <table class="w-full table-auto border-collapse border">
            <thead>
                <tr>
                    <th class="border-collapse border">ID</th>
                    <th class="border-collapse border">Name</th>
                    <th class="border-collapse border">Created</th>
                </tr>
            </thead>
            <tbody>
                @foreach($companies as $c)
                <tr>
                    <td class="border-collapse border text-center">{{ $loop->iteration }}</td>
                    <td class="border-collapse border text-center">{{ $c->name }}</td>
                    <td class="border-collapse border text-center">{{ optional($c->created_at)->diffForHumans() ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $companies->links() }}</div>
    </div>
</div>
@endsection
