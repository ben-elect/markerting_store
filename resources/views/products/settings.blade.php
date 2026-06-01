<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <!-- resources/views/settings/index.blade.php -->



<div class="max-w-5xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">Settings</h1>

    <!-- Profile -->
    <div class="bg-white shadow rounded p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Profile</h2>

        <form method="POST" action="{{ route('settings.update') }}">
            @csrf

            <input type="text" name="name" value="{{ auth()->user()->name }}"
                class="w-full border p-2 mb-3 rounded" placeholder="Name">

            <input type="email" name="email" value="{{ auth()->user()->email }}"
                class="w-full border p-2 mb-3 rounded" placeholder="Email">

            <button class="bg-blue-500 text-white px-4 py-2 rounded">
                Save Changes
            </button>
        </form>
    </div>

    <!-- Password -->
    <div class="bg-white shadow rounded p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Change Password</h2>

        <form method="POST" action="{{ route('settings.password') }}">
            @csrf

            <input type="password" name="password"
                class="w-full border p-2 mb-3 rounded" placeholder="New Password">

            <input type="password" name="password_confirmation"
                class="w-full border p-2 mb-3 rounded" placeholder="Confirm Password">

            <button class="bg-red-500 text-white px-4 py-2 rounded">
                Update Password
            </button>
        </form>
    </div>

</div>
    
</body>
</html>