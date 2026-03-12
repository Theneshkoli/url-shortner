@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold">Team of {{ $company->name }}</h2>
            <a href="{{ route('companies.users.create', $company) }}" class="px-3 py-2 bg-blue-600 text-white rounded">Create User</a>
        </div>

        <table class="w-full table-auto border-collapse border">
            <thead>
                <tr>
                    <th class="border-collapse border">ID</th>
                    <th class="border-collapse border">Name</th>
                    <th class="border-collapse border">Email</th>
                    <th class="border-collapse border">Role</th>
                    <th class="border-collapse border">Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td class="border-collapse border text-center">{{ $loop->iteration }}</td>
                        <td class="border-collapse border text-center">{{ $u->name }}</td>
                        <td class="border-collapse border text-center">{{ $u->email }}</td>
                        <td class="border-collapse border text-center">{{ $u->roleName() }}</td>
                        <td class="border-collapse border text-center">{{ optional($u->created_at)->diffForHumans() ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No members</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</div>
@endsection
