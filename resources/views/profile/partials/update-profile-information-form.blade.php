<section>
    <header>
        <h2 class="text-lg font-normal text-white">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-white/65">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="photo" class="block text-sm font-medium text-white/85 mb-2">Foto Profil</label>
            <div class="flex flex-wrap items-center gap-4">
                <img id="photo-preview" alt="Foto profil" width="64" height="64"
                     @if ($user->photo) src="{{ asset('storage/' . $user->photo) }}" @endif
                     class="w-16 h-16 rounded-control object-cover border border-white/15 {{ $user->photo ? '' : 'hidden' }}">
                <div id="photo-fallback"
                     class="w-16 h-16 rounded-control bg-canvas border border-white/15 text-ember-soft font-mono items-center justify-center text-xl font-semibold {{ $user->photo ? 'hidden' : 'flex' }}">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <input type="file" id="photo" name="photo" accept="image/*"
                       onchange="const f=this.files[0]; if(f){const p=document.getElementById('photo-preview'); p.src=URL.createObjectURL(f); p.classList.remove('hidden'); document.getElementById('photo-fallback').classList.add('hidden');}"
                       class="block text-sm text-white/65 file:mr-3 file:border-0 file:bg-white file:text-neutral-950 file:px-4 file:py-2 file:rounded-control file:text-sm file:font-medium file:cursor-pointer hover:file:bg-neutral-200">
            </div>
            <p class="text-xs text-white/55 mt-2">JPG, PNG, atau WEBP. Maks 2 MB, minimal 200x200 px.</p>
            @error('photo') <p class="text-sm text-red-400 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3">
                    <p class="text-sm text-white/65">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-ember-soft hover:text-white rounded-control">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-ember-soft">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-ember-soft"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
