@if(session('status') || session('credentials') || (isset($errors) && $errors->any()))
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
        <div class="bg-white shadow-sm rounded-lg p-4">
            @if(session('status'))
                <div class="mb-3 text-green-600">{{ session('status') }}</div>
            @endif

            @if(session('credentials'))
                <div class="mb-3 p-3 rounded">
                    <strong>Generated credentials:</strong>
                    <div>Email: {{ session('credentials.email') }}</div>
                    <div>Password: {{ session('credentials.password') }}</div>
                    @if(session('credentials.company'))
                        <div>Company: {{ session('credentials.company') }}</div>
                    @endif
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-3">
                    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
@endif
