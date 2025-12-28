<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen bg-gradient-to-br from-emerald-50 to-cyan-50 flex flex-col">
    <div class="px-6 md:px-10 pt-6">
        <a href="/tv" class="text-emerald-700 font-medium hover:underline flex items-center gap-2" wire:navigate>
            <span class="text-xl">&#8592;</span> Kembali ke Display TV
        </a>
    </div>

    <div class="flex-1 flex items-center justify-center py-8">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl md:rounded-3xl shadow-[0_24px_80px_-30px_rgba(2,6,23,0.35)] ring-1 ring-slate-100 p-8 md:p-10">
                <div class="flex flex-col items-center mb-6">
                    <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow-[0_12px_24px_-10px_rgba(16,185,129,0.6)]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                    </div>
                    <h1 class="mt-5 text-3xl font-extrabold text-slate-900">Admin Panel</h1>
                    <p class="text-slate-500 mt-1">RSI Sakinah Mojokerto</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form wire:submit="login" class="space-y-5">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z" fill="none"/><path d="M22 6l-10 7L2 6"/></svg>
                            </span>
                            <input wire:model="form.email" id="email" type="email" autocomplete="username" required autofocus
                                   class="w-full rounded-xl border border-slate-200 pl-10 pr-4 py-3 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-emerald-300 focus:border-emerald-400 outline-none shadow-[0_1px_2px_rgba(0,0,0,0.04)]"
                                   placeholder="admin@rsisakinah.com" />
                        </div>
                        <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </span>
                            <input wire:model="form.password" id="password" type="password" name="password" required autocomplete="current-password"
                                   class="w-full rounded-xl border border-slate-200 pl-10 pr-4 py-3 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-emerald-300 focus:border-emerald-400 outline-none shadow-[0_1px_2px_rgba(0,0,0,0.04)]"
                                   placeholder="••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
                    </div>

                    <!-- Remember + Submit -->
                    <div class="pt-1">
                        <label class="inline-flex items-center gap-2 select-none">
                            <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-slate-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
                            <span class="text-sm text-slate-600">Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 shadow-[0_10px_20px_-10px_rgba(16,185,129,0.7)] flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                        Masuk
                    </button>
                </form>
            </div>

            <div class="text-center mt-6 text-slate-500 text-sm">© {{ date('Y') }} RSI Sakinah Mojokerto. All rights reserved.</div>
        </div>
    </div>
</div>
