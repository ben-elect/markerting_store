<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    @include('partials.navbar')

    <!-- Main Content -->
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Settings</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="max-w-5xl mx-auto p-6">

            <h1 class="text-2xl font-bold mb-6">Settings</h1>

            <!-- Profile -->
            <div class="bg-white shadow rounded p-6 mb-6">
                <h2 class="text-lg font-semibold mb-4">Profile</h2>

                <form method="POST" action="{{ route('settings.update') }}">
                    @csrf
                    @method('PUT')

                    <input type="text" name="name" value="{{ auth()->user()->name }}"
                        class="w-full border p-2 mb-3 rounded" placeholder="Name">

                    <input type="email" name="email" value="{{ auth()->user()->email }}"
                        class="w-full border p-2 mb-3 rounded" placeholder="Email">

                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                        Save Changes
                    </button>
                </form>
            </div>

            <!-- Password -->
            <div class="bg-white shadow rounded p-6 mb-6">
                <h2 class="text-lg font-semibold mb-4">Change Password</h2>

                <form method="POST" action="{{ route('settings.password') }}">
                    @csrf

                    <input type="password" name="current_password" class="w-full border p-2 mb-3 rounded"
                        placeholder="Current Password">

                    <input type="password" name="password" class="w-full border p-2 mb-3 rounded"
                        placeholder="New Password">

                    <input type="password" name="password_confirmation" class="w-full border p-2 mb-3 rounded"
                        placeholder="Confirm Password">

                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">
                        Update Password
                    </button>
                </form>
            </div>

        </div>
    </div>

</body>

</html>
