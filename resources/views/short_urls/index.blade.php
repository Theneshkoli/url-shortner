@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h2 class="text-lg font-semibold mb-4">Short URLs</h2>

        @if(auth()->check() && auth()->user()->hasGrant('generate_url'))
            <form method="POST" action="{{ route('short-urls.store') }}" class="mb-4 flex gap-2">
                @csrf
                <input name="original_url" placeholder="https://example.com" class="flex-1 rounded p-2 border" required />
                @if(auth()->user()->isSuperAdmin())
                    <input name="company_id" placeholder="company id (optional)" class="w-48 rounded p-2 border" />
                @endif
                <button class="px-4 py-2 bg-blue-600 text-white rounded">Create</button>
            </form>
        @endif

        <table class="w-full table-auto border-collapse border">
            <thead>
                <tr>
                    <th class="border-collapse border">Code</th>
                    <th class="border-collapse border">Original URL</th>
                    <th class="border-collapse border">Company</th>
                    <th class="border-collapse border">Creator</th>
                    <th class="border-collapse border">Visits</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($shortUrls) && $shortUrls->count() > 0)
                    @foreach($shortUrls as $s)
                        <tr>
                            <td class="border-collapse border text-center">{{ $loop->iteration }}</td>
                            <td class="border-collapse border text-center">{{ $s->original_url }}</td>
                            <td class="border-collapse border text-center">{{ optional($s->company)->name }}</td>
                            <td class="border-collapse border text-center">{{ optional($s->creator)->name }}</td>
                            <td class="border-collapse border text-center">{{ $s->visits }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5">No URLs created</td>
                    </tr>
                @endif
                
            </tbody>
        </table>

        @if (!empty($shortUrls) && $shortUrls->count() > 0)
            <div class="mt-4">{{ $shortUrls->links() }}</div>
        @endif
    </div>
</div>
@endsection
