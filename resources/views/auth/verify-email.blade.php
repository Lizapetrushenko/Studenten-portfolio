<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Bedankt voor je registratie. Bevestig je e-mailadres via de link die we hebben gestuurd.
    </div>

    @if (session('status') === 'verification-link-invalid')
        <div role="alert" aria-live="assertive" class="mt-4 rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            De bevestigingslink is ongeldig of verlopen. Vraag hieronder een nieuwe bevestigingslink aan.
        </div>
    @elseif (session('status') === 'verification-link-sent')
        <x-auth-session-status status="verification-link-sent" />
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    Bevestigingsmail opnieuw sturen
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Uitloggen
            </button>
        </form>
    </div>
</x-guest-layout>
