<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Clothes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <h1>Clothes Details</h1>
    {{-- <a href="{{ route('clothes.index') }}">Back to List</a> --}}
    {{-- <p>my name is : {{ $clothe }}</p> --}}



    <div
        class="rounded-lg border shadow-sm overflow-hidden bg-white border-slate-200 shadow-slate-950/5 flex h-full w-full max-w-[48rem] flex-row">
        <img class="w-2/5 object-cover" src="
            {{ $clothe->image ? $clothe->image : 'https://placehold.co/600x400' }}"
            alt="card-image" />
        <div class="w-full h-max rounded p-4">
            <small class="font-sans antialiased text-sm mb-4 font-bold uppercase text-slate-600">
                {{ $clothe->name }}
            </small>
            <h5 class="font-sans antialiased font-bold text-lg md:text-xl lg:text-2xl text-current mb-2">
                {{ $clothe->name }} - ${{ number_format($clothe->price, 2) }}
            </h5>
            <p class="font-sans antialiased text-base mb-8 text-slate-600">
              {{ $clothe->description }}
            </p>
            <a class="border font-sans font-medium text-center transition-all duration-300 ease-in disabled:opacity-50 disabled:shadow-none disabled:cursor-not-allowed text-sm rounded-md py-2 px-4 shadow-sm hover:shadow-md bg-slate-800 border-slate-800 text-slate-50 hover:bg-slate-700 hover:border-slate-700 mb-2 flex w-fit items-center gap-2"
                href="#">
                Learn More
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3">
                    </path>
                </svg>
            </a>
        </div>
    </div>
</body>

</html>
