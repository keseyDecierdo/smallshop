<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Small Shop Products</title>
    @include('partials.ui-style')
    <style>
        .flash-message {
            margin-bottom: 1.5rem;
            padding: 0.9rem 1rem;
            border-radius: 1rem;
            border: 1px solid transparent;
            font-size: 0.95rem;
            line-height: 1.5;
            font-weight: 600;
            display: block;
        }

        .flash-message-success {
            border-color: #16a34a;
            background: #ecfdf5;
            color: #166534;
        }

        .flash-message-error {
            border-color: #dc2626;
            background: #fef2f2;
            color: #991b1b;
        }

        .flash-message-warning {
            border-color: #f59e0b;
            background: #fffbeb;
            color: #92400e;
        }

        .flash-message ul {
            margin-top: 0.5rem;
            padding-left: 1.25rem;
            font-weight: 500;
        }
    </style>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <main class="mx-auto flex min-h-screen w-full max-w-7xl flex-col gap-8 px-4 py-10 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">Small Shop</h1>

        <section class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-2xl shadow-cyan-950/20">
            <div class="grid two-col p-6 lg:grid-cols-[1fr_1.2fr] lg:p-10">
                <div>
                    @if (session('success'))
                        <div class="flash-message flash-message-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="flash-message flash-message-warning">
                            {{ session('warning') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="flash-message flash-message-error">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="flash-message flash-message-error">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4 rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                        @csrf
                        <div>
                            <label for="file" class="mb-2 block text-sm font-medium text-slate-200">Upload Excel/CSV file</label>
                            <input id="file" name="file" type="file" accept=".csv,.xls,.xlsx" class="block w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200 file:mr-4 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-950 hover:border-cyan-400/50">
                        </div>
                        <p class="text-sm text-slate-400">Required columns: name, sku, price, qty.</p>
                        <div class="flex flex-wrap gap-3">
                            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">
                                Import Products
                            </button>
                            <a href="{{ route('products.template') }}" class="inline-flex items-center justify-center rounded-xl border border-cyan-400/40 bg-cyan-400/10 px-5 py-3 text-sm font-semibold text-cyan-200 transition hover:bg-cyan-400/20">
                                Download Template
                            </a>
                            <a href="{{ route('products.export.csv') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-cyan-400/50 hover:bg-white/10">
                                Export CSV
                            </a>
                            <a href="{{ route('products.export.xlsx') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-cyan-400/50 hover:bg-white/10">
                                Export Excel
                            </a>
                        </div>
                    </form>
                </div>

                <div class="rounded-3xl border border-white/10 bg-slate-950/70 p-5">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="text-lg font-semibold text-white">Current products</h2>
                        <span class="rounded-full border border-cyan-400/30 bg-cyan-400/10 px-3 py-1 text-xs font-medium text-cyan-200">{{ $products->count() }} records</span>
                    </div>

                    <div class="mt-5 overflow-hidden rounded-2xl border border-white/10">
                        <table class="min-w-full divide-y divide-white/10 text-left text-sm">
                            <thead class="bg-white/5 text-slate-300">
                                <tr>
                                    <th class="px-4 py-3 font-medium">ID</th>
                                    <th class="px-4 py-3 font-medium">Name</th>
                                    <th class="px-4 py-3 font-medium">SKU</th>
                                    <th class="px-4 py-3 font-medium">Price</th>
                                    <th class="px-4 py-3 font-medium">Qty</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10 bg-slate-900/40 text-slate-100">
                                @forelse ($products as $product)
                                    <tr class="hover:bg-white/5">
                                        <td class="px-4 py-3 text-slate-400">{{ $product->id }}</td>
                                        <td class="px-4 py-3">{{ $product->name }}</td>
                                        <td class="px-4 py-3 text-slate-300">{{ $product->sku }}</td>
                                        <td class="px-4 py-3 text-slate-300">{{ number_format((float) $product->price, 2) }}</td>
                                        <td class="px-4 py-3 text-slate-300">{{ $product->quantity }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-10 text-center text-slate-400">No products found yet. Import a file to populate the table.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>