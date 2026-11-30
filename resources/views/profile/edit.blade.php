<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (\App\Models\RestaurantSetting::current()['loyalty_enabled'])
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h3 class="font-semibold text-lg">Puntos de fidelidad</h3>
                    <p class="mt-2">Saldo actual: <strong>{{ auth()->user()->points_balance }} puntos</strong>.</p>
                    <p class="text-sm text-gray-600">Ganas puntos cuando un pedido pagado se marca como entregado. Puedes canjearlos durante el checkout.</p>
                    <div class="mt-4 space-y-2">
                        @forelse (auth()->user()->loyaltyTransactions()->latest()->take(10)->get() as $movement)
                            <div class="flex justify-between gap-4 border-b pb-2">
                                <span>{{ $movement->description }} · {{ $movement->created_at->format('d/m/Y') }}</span>
                                <strong>{{ $movement->points > 0 ? '+' : '' }}{{ $movement->points }}</strong>
                            </div>
                        @empty
                            <p class="text-sm text-gray-600">Todavía no hay movimientos.</p>
                        @endforelse
                    </div>
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
