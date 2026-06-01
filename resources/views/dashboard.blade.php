<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ecommerce Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-sky-600 via-blue-600 to-indigo-700 shadow-lg p-4 rounded-b-3xl mx-4 mt-4 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
    <div class="flex items-center gap-3">
      <div class="rounded-2xl bg-white/15 p-3 shadow-inner ring-1 ring-white/20">
        <span class="font-bold text-white text-lg">MyStore</span>
      </div>
      <div>
        <h1 class="text-white text-2xl font-semibold">Dashboard</h1>
        <p class="text-sky-100 text-sm">Welcome back, Admin.</p>
      </div>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
      <a href="{{ route('settings') }}" class="inline-flex items-center rounded-full bg-white/15 px-4 py-2 text-sky-100 hover:bg-white/25 hover:text-white transition">Settings</a>
      <button id="adminInfoBtn" type="button" class="inline-flex items-center rounded-full bg-white/20 px-4 py-2 text-white hover:bg-white/30 transition">Admin Info</button>
      <form method="POST" action="{{ route('logout') }}" class="inline">
        @csrf
        <button type="submit" class="rounded-full bg-red-500 px-5 py-2 text-white font-semibold shadow-lg shadow-red-500/20 hover:bg-red-400 transition">Logout</button>
      </form>
    </div>
  </nav>

  <div id="adminInfoModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-2xl rounded-3xl bg-white shadow-2xl ring-1 ring-slate-200 overflow-hidden">
      <div class="flex items-center justify-between bg-sky-600 px-6 py-4">
        <div>
          <h2 class="text-white text-xl font-semibold">Admin Info</h2>
          <p class="text-sky-100 text-sm">Your account and app usage guide.</p>
        </div>
        <button id="adminInfoClose" class="rounded-full bg-white/20 px-3 py-2 text-white hover:bg-white/30">Close</button>
      </div>
      <div class="space-y-6 p-6 text-slate-700">
        <div class="grid gap-4 md:grid-cols-2">
          <div class="rounded-2xl bg-slate-50 p-4">
            <h3 class="font-semibold text-slate-900 mb-2">User Details</h3>
            <p><strong>Name:</strong> {{ auth()->user()->name ?? 'Admin' }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
            <p><strong>Role:</strong> Administrator</p>
          </div>
          <div class="rounded-2xl bg-slate-50 p-4">
            <h3 class="font-semibold text-slate-900 mb-2">App Info</h3>
            <p class="text-sm text-slate-600">This dashboard allows you to manage products, view orders, and update settings.</p>
            <p class="text-sm text-slate-600">Use the sidebar links to navigate between sections and the buttons to perform actions efficiently.</p>
          </div>
        </div>

        <div class="rounded-2xl bg-slate-50 p-4">
          <h3 class="font-semibold text-slate-900 mb-2">How it works</h3>
          <ul class="list-disc list-inside space-y-2 text-sm text-slate-600">
            <li>Click Products to view and edit product listings.</li>
            <li>Use Settings to update account preferences and password.</li>
            <li>Open Cart to review user orders and manage checkout items.</li>
            <li>Logout when finished to secure the admin session.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-sky-500 h-screen shadow-lg">
      <ul class="p-4 space-y-4 text-white">
        <li class="font-semibold text-white">Dashboard</li>
        <li><a href="" class="hover:text-sky-200">Orders</a></li>
        <li><a href="{{ route('products.index') }}" class="hover:text-sky-200">Products</a></li>
        <li><a href="" class="hover:text-sky-200">Customers</a></li>
        <li><a href="{{ route('analytics') }}" class="hover:text-sky-200">Analytics</a></li>
        <li><a href="{{ route('settings') }}" class="hover:text-sky-200">Settings</a></li>
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white p-4 rounded shadow">
          <h2 class="text-gray-500">Total Sales</h2>
          <p class="text-2xl font-bold">$12,000</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
          <h2 class="text-gray-500">Orders</h2>
          <p class="text-2xl font-bold">320</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
          <h2 class="text-gray-500">Customers</h2>
          <p class="text-2xl font-bold">150</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
          <h2 class="text-gray-500">Products</h2>
          <p class="text-2xl font-bold">85</p>
        </div>
      </div>

      <!-- Chart Placeholder -->
      <div class="bg-white p-6 rounded shadow mb-6">
        <h2 class="text-lg font-semibold mb-4">Sales Overview</h2>
        <div class="h-40 bg-gray-200 flex items-center justify-center rounded-xl">
          Chart Here
        </div>
      </div>

      <!-- Recent Orders Table -->
      <div class="bg-white p-6 rounded shadow mb-6">
        <h2 class="text-lg font-semibold mb-4">Recent Orders</h2>
        <div class="text-sm text-slate-600">No recent orders to display yet.</div>
      </div>

      <!-- Helpful Notes -->
      <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-semibold mb-4">Quick Tips</h2>
        <ul class="list-disc list-inside space-y-2 text-slate-600">
          <li>Use the Admin Info button to review your account details and app instructions.</li>
          <li>Use the Settings link to update your profile or password.</li>
          <li>Click Products to manage inventory and product listings.</li>
        </ul>
      </div>

    </main>
  </div>

  <script>
    const adminInfoBtn = document.getElementById('adminInfoBtn');
    const adminInfoModal = document.getElementById('adminInfoModal');
    const adminInfoClose = document.getElementById('adminInfoClose');

    if (adminInfoBtn && adminInfoModal) {
      adminInfoBtn.addEventListener('click', () => adminInfoModal.classList.remove('hidden'));
    }

    if (adminInfoClose && adminInfoModal) {
      adminInfoClose.addEventListener('click', () => adminInfoModal.classList.add('hidden'));
    }

    window.addEventListener('click', (event) => {
      if (event.target === adminInfoModal) {
        adminInfoModal.classList.add('hidden');
      }
    });
  </script>

</body>
</html>
