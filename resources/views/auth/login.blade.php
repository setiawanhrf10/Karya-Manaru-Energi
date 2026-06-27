<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .overlay {
            background: rgba(5, 10, 20, 0.75);
            backdrop-filter: blur(1px);
        }
        .card-industrial {
            background: rgba(15, 25, 40, 0.90);
            border: 1px solid rgba(255,255,255,0.08);
            border-top: 3px solid #e8890c;
            backdrop-filter: blur(12px);
        }
        .input-industrial {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #e2e8f0;
        }
        .input-industrial:focus {
            outline: none;
            border-color: #e8890c;
            box-shadow: 0 0 0 2px rgba(232,137,12,0.25);
        }
        .input-industrial::placeholder {
            color: #4a5568;
        }
        .btn-industrial {
            background: #e8890c;
            transition: background 0.2s;
        }
        .btn-industrial:hover {
            background: #d07a0a;
        }
    </style>
</head>
<body class="min-h-screen">
    <div class="overlay min-h-screen flex items-center justify-center px-4">

        <div class="w-full max-w-md">

            {{-- Logo & Title --}}
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-full mb-4" style="background:#e8890c;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h1 class="text-white text-2xl font-bold tracking-wider">PT. KARYA MANARU ENERGI</h1>
                <p class="text-gray-400 text-xs mt-1 tracking-widest uppercase">Industrial & Energy Solutions</p>
            </div>

            {{-- Card --}}
            <div class="card-industrial rounded-xl p-8">

                <h2 class="text-white text-lg font-semibold mb-6 flex items-center gap-2">
                    <span style="color:#e8890c; font-size:20px;">▍</span> Login Administrator
                </h2>

                @if($errors->any())
                    <div class="bg-red-900 border border-red-700 text-red-300 text-sm p-3 rounded mb-4">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-400 text-xs mb-2 tracking-widest uppercase">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            placeholder="admin@example.com"
                            class="input-industrial w-full rounded-lg px-4 py-3 text-sm">
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-400 text-xs mb-2 tracking-widest uppercase">Password</label>
                        <input type="password" name="password"
                            placeholder="••••••••"
                            class="input-industrial w-full rounded-lg px-4 py-3 text-sm">
                    </div>

                    <button type="submit" class="btn-industrial w-full text-white font-semibold py-3 rounded-lg tracking-wider uppercase text-sm">
                        Masuk ke Dashboard
                    </button>
                </form>
            </div>

            <p class="text-center text-gray-500 text-xs mt-6">
                © {{ date('Y') }} PT. Karya Manaru Energi. All rights reserved.
            </p>

        </div>
    </div>
</body>
</html>
