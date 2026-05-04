<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor API Documentation | PT Anyar Retail Indonesia</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Prism.js for Syntax Highlighting -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .method-badge {
            min-width: 80px;
            text-align: center;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800">

    <div class="max-w-5xl mx-auto px-4 py-12">
        <!-- Header -->
        <header class="mb-12 border-b border-slate-200 pb-8">
            <h1 class="text-4xl font-extrabold text-slate-900 flex items-center gap-3">
                <i class="fas fa-book-medical text-blue-600"></i>
                Open API Vendor/Supplier
            </h1>
            <p class="text-slate-500 mt-2 text-lg">Dokumentasi integrasi sistem PO & Booking</p>
        </header>

        <div class="grid grid-cols-1 gap-8">

            <!-- 1. Authentication -->
            <section class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="bg-slate-900 px-6 py-4 flex justify-between items-center text-white">
                    <h2 class="text-lg font-semibold flex items-center gap-2">
                        <i class="fas fa-lock text-yellow-400"></i> 1. Authentication (JWT/Sanctum)
                    </h2>
                    <span class="text-xs text-slate-400 uppercase tracking-widest font-bold">Public Endpoint</span>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="method-badge bg-blue-600 text-white text-sm font-bold py-1 px-3 rounded">POST</span>
                        <code class="text-slate-700 bg-slate-100 py-1 px-3 rounded border font-semibold">/api/login</code>
                    </div>
                    <p class="text-slate-600 mb-6">Gunakan endpoint ini untuk mendapatkan <strong>Bearer Token</strong>. Token ini diperlukan untuk mengakses semua endpoint lainnya.</p>

                    <h4 class="text-sm font-bold text-slate-400 uppercase mb-2">Request Body (JSON)</h4>
                    <pre><code class="language-json">{
    "email": "vendor@rkm.co.id",
    "password": "password123"
}</code></pre>
                </div>
            </section>

            <!-- 2. Get Purchase Order -->
            <section class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="bg-slate-900 px-6 py-4 flex justify-between items-center text-white">
                    <h2 class="text-lg font-semibold flex items-center gap-2">
                        <i class="fas fa-file-invoice text-blue-400"></i> 2. Get Purchase Order
                    </h2>
                    <span class="text-xs text-slate-400 uppercase tracking-widest font-bold">Secured Endpoint</span>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="method-badge bg-green-600 text-white text-sm font-bold py-1 px-3 rounded">GET</span>
                        <code class="text-slate-700 bg-slate-100 py-1 px-3 rounded border font-semibold">/api/vendor/po</code>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h4 class="text-sm font-bold text-slate-400 uppercase mb-2">Required Header</h4>
                            <div class="bg-slate-50 border rounded p-3 text-sm">
                                <span class="text-slate-500 italic">Authorization:</span>
                                <span class="font-mono text-blue-600">Bearer {token}</span>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-400 uppercase mb-2">Query Parameters</h4>
                            <ul class="text-sm space-y-1">
                                <li><code>page</code> (integer): Nomor halaman (default: 1)</li>
                                <li><code>limit</code> (integer): Data per halaman (default: 10)</li>
                            </ul>
                        </div>
                    </div>

                    <p class="text-slate-600 mb-2 italic text-sm"><i class="fas fa-info-circle mr-1 text-blue-500"></i> Hanya menampilkan PO milik vendor yang sedang login.</p>
                </div>
            </section>

            <!-- 3. Create Booking -->
            <section class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="bg-slate-900 px-6 py-4 flex justify-between items-center text-white">
                    <h2 class="text-lg font-semibold flex items-center gap-2">
                        <i class="fas fa-calendar-check text-green-400"></i> 3. Create Booking
                    </h2>
                    <span class="text-xs text-slate-400 uppercase tracking-widest font-bold">Secured Endpoint</span>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="method-badge bg-blue-600 text-white text-sm font-bold py-1 px-3 rounded">POST</span>
                        <code class="text-slate-700 bg-slate-100 py-1 px-3 rounded border font-semibold">/api/vendor/booking</code>
                    </div>

                    <p class="text-slate-600 mb-6 font-medium">Validasi Booking:</p>
                    <ul class="list-disc list-inside text-sm text-slate-600 space-y-1 mb-6">
                        <li>PO harus valid dan milik vendor yang bersangkutan</li>
                        <li><strong>qty_kirim</strong> tidak boleh melebihi sisa qty PO</li>
                        <li><strong>tanggal</strong> tidak boleh di masa lampau</li>
                        <li>Slot waktu (tanggal & jam) tidak boleh duplikat</li>
                    </ul>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <div>
                            <h4 class="text-sm font-bold text-slate-400 uppercase mb-2">Request Body (JSON)</h4>
                            <pre><code class="language-json">{
    "no_po": "PO123456",
    "tanggal": "2026-04-30",
    "jam": "10:00",
    "qty_kirim": 50,
    "no_kendaraan": "B1234XYZ",
    "driver": "Budi"
}</code></pre>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-400 uppercase mb-2">Success Response</h4>
                            <pre><code class="language-json">{
    "status": "success",
    "message": "Booking berhasil",
    "data": {
        "id_booking": "BOOK-001",
        "no_po": "PO123456"
    }
}</code></pre>
                        </div>
                    </div>
                </div>
            </section>

        </div>

        <footer class="mt-12 text-center text-slate-400 text-sm italic">
            &copy; 2026 PT Anyar Retail Indonesia
        </footer>
    </div>

    <!-- Prism.js Script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-json.min.js"></script>
</body>

</html>
