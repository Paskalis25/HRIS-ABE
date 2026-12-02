<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto space-y-6">
            <div class="p-6 rounded-lg bg-white shadow">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Profil Saya</h3>

                <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('patch')

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-navy-500 focus:border-navy-500 dark:text-white dark:bg-slate-800 dark:focus:ring-navy-500 dark:focus:border-navy-500" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-navy-500 focus:border-navy-500 dark:text-white dark:bg-slate-800 dark:focus:ring-navy-500 dark:focus:border-navy-500" :value="old('email', $user->email)" required autocomplete="username" />
                        <x-input-error class="mt-1 text-sm text-red-600" :messages="$errors->get('email')" />
                    </div>

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div>
                            <p class="text-sm mt-2 text-gray-700">
                                {{ __('Alamat email Anda belum diverifikasi.') }}
                            </p>

                            <button form="send-verification" class="mt-2 inline-flex items-center gap-2 rounded-md border border-indigo-500 px-3 py-1.5 text-sm font-medium text-indigo-600 hover:bg-indigo-50 hover:text-indigo-700 dark:border-indigo-500 dark:hover:bg-indigo-600 dark:hover:text-indigo-100 dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                                <span>Kirim ulang email verifikasi</span>
                            </button>
                        </div>
                    @endif

                    <div class="flex items-center gap-4">
                        <x-primary-button type="submit">Simpan Perubahan</x-primary-button>

                        @if (session('status') === 'profile-updated')
                            <p class="text-sm text-gray-600" x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)">Perubahan disimpan.</p>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>