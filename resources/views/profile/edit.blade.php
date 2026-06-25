<x-app-layout>

    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-4">

        <div class="container">

            <div class="row g-4">

                {{-- KIRI --}}
                <div class="col-lg-6">

                    <div class="card border-0 shadow rounded-4 h-100">
                        <div class="card-body p-4">

                            @include('profile.partials.update-profile-information-form')

                        </div>
                    </div>

                </div>

                {{-- KANAN --}}
                <div class="col-lg-6 d-flex flex-column gap-4">

                    <div class="card border-0 shadow rounded-4">
                        <div class="card-body p-4">

                            @include('profile.partials.update-password-form')

                        </div>
                    </div>

                    <div class="card border-0 shadow rounded-4">
                        <div class="card-body p-4">

                            @include('profile.partials.delete-user-form')

                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>