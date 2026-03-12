@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h2 class="text-lg font-semibold mb-4">Invite Company</h2>

        <form method="POST" action="{{ route('companies.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Company Name</label>
                <input name="name" class="mt-1 block w-full" required />
            </div>

            <div>
                <button class="px-4 py-2 bg-blue-600 text-white rounded">Create Company</button>
            </div>
        </form>
    </div>
</div>
@endsection
