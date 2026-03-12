@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto space-y-6">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h2 class="text-lg font-semibold mb-4">Create User for {{ $company->name }}</h2>

                <form method="POST" action="{{ route('companies.users.store', $company) }}">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input id="name" name="name" class="mt-1 block w-full" required />
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input id="email" name="email" type="email" class="mt-1 block w-full" required />
                    </div>

                    <div class="mb-4">
                        <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                        <select id="role" name="role" class="mt-1 block w-full">
                            <option>Admin</option>
                            <option>Member</option>
                        </select>
                    </div>

                    <div>
                        <button class="px-4 py-2 bg-blue-600 text-white rounded">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
