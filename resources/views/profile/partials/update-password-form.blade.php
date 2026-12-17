<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Wachtwoord wijzigen
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            We sturen een eenmalige code naar je e-mailadres. Je wordt daarna uitgelogd; voer de code in om een nieuw wachtwoord in te stellen.
        </p>
    </header>

    <form method="post" action="{{ route('password.reset.email') }}" class="mt-6 space-y-6">
        @csrf

        <div class="flex items-center gap-4">
            <x-primary-button>Stuur resetcode per e-mail</x-primary-button>
        </div>
    </form>
</section>
