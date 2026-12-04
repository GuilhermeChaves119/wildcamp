@extends('layouts.publica')

@section('conteudo')
    <style>
        .wc-register-wrapper {
            min-height: calc(100vh - 260px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 0;
        }
        .wc-register-card {
            width: 100%;
            max-width: 460px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(214, 211, 209, 0.9);
            border-radius: 20px;
            padding: 28px 24px;
            box-shadow: 0 18px 40px rgba(12, 10, 9, 0.16);
        }
        @media (min-width: 640px) {
            .wc-register-card {
                padding: 32px;
            }
        }
        .wc-register-badge {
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
        .wc-register-input {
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
        .wc-register-input:focus {
            border-color: #d97706;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.18);
        }
        .wc-register-btn {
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
        .wc-register-btn:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
        }
    </style>

    <div class="wc-register-wrapper">
        <div class="wc-register-card">
            <div class="mb-6">
                <span class="wc-register-badge">Nova conta · WildCamp</span>
                <h1 class="text-2xl font-extrabold tracking-tight text-stone-900">
                    Criar a tua conta
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Regista-te para guardar o carrinho, acompanhar compras e gerir o teu perfil.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" class="text-xs font-semibold uppercase tracking-wide text-stone-700" />
                    <input
                        id="name"
                        class="wc-register-input"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Ex.: Guilherme Silva"
                    />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs text-red-600" />
                </div>

                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="email" :value="__('Email')" class="text-xs font-semibold uppercase tracking-wide text-stone-700" />
                    <input
                        id="email"
                        class="wc-register-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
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
                        class="wc-register-input"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                    />

                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-red-600" />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-xs font-semibold uppercase tracking-wide text-stone-700" />

                    <input
                        id="password_confirmation"
                        class="wc-register-input"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                    />

                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs text-red-600" />
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 mt-6 pt-4 border-t border-stone-200/80">
                    <a class="underline text-xs sm:text-sm text-stone-600 hover:text-amber-700 rounded-md focus:outline-none" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                    <button type="submit" class="wc-register-btn ms-auto">
                        {{ __('Register') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
