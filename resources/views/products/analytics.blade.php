<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Analytics Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

  @include('partials.navbar')

  <main class="max-w-6xl mx-auto p-6 space-y-6">
    <section class="bg-white rounded-3xl shadow p-6">
      <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
          <p class="text-sm uppercase tracking-[0.3em] text-sky-500 font-semibold">Analytics</p>
          <h1 class="text-3xl font-bold text-slate-900 mt-2">Site Activity Overview</h1>
          <p class="mt-2 text-slate-600">View visitor trends, product engagement, and cart behavior in one place.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 w-full sm:w-auto">
          <div class="rounded-3xl bg-sky-50 p-4 text-slate-900">
            <p class="text-sm uppercase tracking-[0.2em] text-sky-500">Visitors</p>
            <p class="mt-3 text-3xl font-bold">{{ number_format($visitors) }}</p>
          </div>
          <div class="rounded-3xl bg-slate-50 p-4 text-slate-900">
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Cart adds</p>
            <p class="mt-3 text-3xl font-bold">{{ number_format($cartAdds) }}</p>
          </div>
          <div class="rounded-3xl bg-slate-50 p-4 text-slate-900">
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Tracked pages</p>
            <p class="mt-3 text-3xl font-bold">{{ count($pageViews) }}</p>
          </div>
        </div>
      </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
      <div class="bg-white rounded-3xl shadow p-6">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h2 class="text-xl font-semibold text-slate-900">Page Visits</h2>
            <p class="text-sm text-slate-500">Where visitors land on your site.</p>
          </div>
        </div>
        <div class="space-y-3">
          @foreach($pageViews as $page => $count)
            <div class="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
              <div>
                <p class="font-semibold text-slate-900">{{ $page }}</p>
                <p class="text-sm text-slate-500">Page views recorded</p>
              </div>
              <span class="text-lg font-bold text-slate-900">{{ number_format($count) }}</span>
            </div>
          @endforeach
        </div>
      </div>

      <div class="bg-white rounded-3xl shadow p-6">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h2 class="text-xl font-semibold text-slate-900">User dropoff</h2>
            <p class="text-sm text-slate-500">Interpreting where visitors leave the flow.</p>
          </div>
        </div>
        <div class="rounded-3xl bg-slate-50 p-6 text-slate-700">
          <p class="font-semibold text-slate-900 mb-3">Dropoff insight</p>
          <p class="text-sm leading-7">This analytics page is tracking site visits, product clicks, and cart adds. Actual checkout and exit-path tracking can be added next to capture where users leave the site.</p>
        </div>
      </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
      <div class="bg-white rounded-3xl shadow p-6">
        <h2 class="text-xl font-semibold text-slate-900 mb-4">Top clicked products</h2>
        @if($topClicked->count())
          <div class="space-y-3">
            @foreach($topClicked as $item)
              <div class="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                <div>
                  <p class="font-semibold text-slate-900">{{ $item['name'] }}</p>
                  <p class="text-sm text-slate-500">Clicked {{ number_format($item['clicks']) }} times</p>
                </div>
                <span class="text-slate-900 font-bold">{{ number_format($item['clicks']) }}</span>
              </div>
            @endforeach
          </div>
        @else
          <p class="text-slate-500">No product click data yet.</p>
        @endif
      </div>

      <div class="bg-white rounded-3xl shadow p-6">
        <h2 class="text-xl font-semibold text-slate-900 mb-4">Most added to cart</h2>
        @if($topAdded->count())
          <div class="space-y-3">
            @foreach($topAdded as $item)
              <div class="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                <div>
                  <p class="font-semibold text-slate-900">{{ $item['name'] }}</p>
                  <p class="text-sm text-slate-500">Added to cart {{ number_format($item['added_to_cart']) }} times</p>
                </div>
                <span class="text-slate-900 font-bold">{{ number_format($item['added_to_cart']) }}</span>
              </div>
            @endforeach
          </div>
        @else
          <p class="text-slate-500">No cart activity captured yet.</p>
        @endif
      </div>
    </section>

    <section class="bg-white rounded-3xl shadow p-6">
      <h2 class="text-xl font-semibold text-slate-900 mb-4">What to track next</h2>
      <ul class="list-disc list-inside space-y-3 text-slate-600">
        <li>Track checkout completions to see what users actually bought.</li>
        <li>Capture exit page data when the user leaves or closes the app.</li>
        <li>Connect events to orders and revenue for a full analytics view.</li>
      </ul>
    </section>
  </main>

</body>
</html>
