@extends('layouts.publica')

@section('conteudo')
    <style>
        .wc-login-wrapper {
            min-height: calc(100vh - 260px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 0;
        }
        .wc-login-card {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(214, 211, 209, 0.9);
            border-radius: 20px;
            padding: 28px 24px;
            box-shadow: 0 18px 40px rgba(12, 10, 9, 0.16);
        }
        @media (min-width: 640px) {
            .wc-login-card {
                padding: 32px;
            }
        }
        .wc-login-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            margin-bottom: 10px;
        }
        .wc-login-input {
            width: 100%;
            margin-top: 6px;
            border-radius: 12px;
            border: 1px solid #d6d3d1;
            background: rgba(255, 255, 255, 0.95);
            padding: 10px 14px;
            font-size: 14px;
            color: #1c1917;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .wc-login-input:focus {
            border-color: #d97706;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.18);
        }
        .wc-login-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.3);
            transition: filter 0.15s ease, transform 0.15s ease;
        }
        .wc-login-btn:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
        }
    </style>

    <div class="wc-login-wrapper">
        <div class="wc-login-card">
            <div class="mb-6">
                <span class="wc-login-badge">Área de acesso · WildCamp</span>
                <h1 class="text-2xl font-extrabold tracking-tight text-stone-900">
                    Entrar na tua conta
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Acede ao teu perfil, carrinho e compras ou à gestão da loja.
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-sm text-emerald-800" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-xs font-semibold uppercase tracking-wide text-stone-700" />
                    <input
                        id="email"
                        class="wc-login-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="ex.: nome@exemplo.pt"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-600" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-xs font-semibold uppercase tracking-wide text-stone-700" />

                    <input
                        id="password"
                        class="wc-login-input"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                    />

                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-red-600" />
                </div>

                <!-- Remember Me -->
                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input
                            id="remember_me"
                            type="checkbox"
                            class="rounded border-stone-300 text-amber-600 shadow-sm focus:ring-amber-500"
                            name="remember"
                        >
                        <span class="ms-2 text-sm text-stone-600">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 mt-6 pt-4 border-t border-stone-200/80">
                    @if (Route::has('password.request'))
                        <a class="underline text-xs sm:text-sm text-stone-600 hover:text-amber-700 rounded-md focus:outline-none" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif

                    <button type="submit" class="wc-login-btn ms-auto">
                        {{ __('Log in') }}
                    </button>
                </div>

                @if (Route::has('register'))
                    <p class="mt-5 text-center text-xs sm:text-sm text-stone-600">
                        Ainda não tens conta?
                        <a href="{{ route('register') }}" class="font-semibold text-amber-700 hover:text-amber-600 underline">
                            Criar conta
                        </a>
                    </p>
                @endif
            </form>
        </div>
    </div>
@endsection
