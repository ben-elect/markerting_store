<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
    <div class="max-w-4xl max-sm:max-w-lg mx-auto p-6 mt-10">
        <div class="bg-white shadow-xl rounded-2xl p-8 sm:p-10">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-bold text-slate-900">Create account</h1>
                <p class="text-slate-500 mt-3">Fill in your details to save a new user in the database.</p>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="text-slate-900 text-sm font-medium mb-2 block">First Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" class="bg-slate-100 w-full text-slate-900 text-sm px-4 py-3 rounded-md border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all" placeholder="Enter first name" />
                    </div>

                    <div>
                        <label for="lname" class="text-slate-900 text-sm font-medium mb-2 block">Last Name</label>
                        <input id="lname" name="lname" type="text" value="{{ old('lname') }}" class="bg-slate-100 w-full text-slate-900 text-sm px-4 py-3 rounded-md border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all" placeholder="Enter last name" />
                    </div>

                    <div>
                        <label for="email" class="text-slate-900 text-sm font-medium mb-2 block">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="bg-slate-100 w-full text-slate-900 text-sm px-4 py-3 rounded-md border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all" placeholder="Enter email" />
                    </div>

                    <div>
                        <label for="number" class="text-slate-900 text-sm font-medium mb-2 block">Mobile No.</label>
                        <input id="number" name="number" type="text" value="{{ old('number') }}" class="bg-slate-100 w-full text-slate-900 text-sm px-4 py-3 rounded-md border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all" placeholder="Enter mobile number" />
                    </div>

                    <div>
                        <label for="password" class="text-slate-900 text-sm font-medium mb-2 block">Password</label>
                        <input id="password" name="password" type="password" class="bg-slate-100 w-full text-slate-900 text-sm px-4 py-3 rounded-md border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all" placeholder="Enter password" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="text-slate-900 text-sm font-medium mb-2 block">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="bg-slate-100 w-full text-slate-900 text-sm px-4 py-3 rounded-md border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all" placeholder="Enter confirm password" />
                    </div>
                </div>

                <div class="mt-10">
                    <button type="submit" class="mx-auto block min-w-32 py-3 px-6 text-sm font-medium tracking-wider rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none cursor-pointer">
                        Sign up
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
