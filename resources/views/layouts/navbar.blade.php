<header class="border-b border-gray-200 bg-green-500 ">
    <nav class="container mx-auto px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <a href="/" class="text-3xl font-bold">
                <span class="text-ifmaker-green">IFMA</span><span class="text-gray-800">KER</span>
            </a>
            <span class="text-xl font-medium text-gray-700 mt-1">Laboratório</span>
        </div>
        <div class="flex items-center gap-6 text-gray-800 font-medium">
            <a href="/" class="cursor-default text-ifmaker-green cursor-pointer">Home</a>
            <a href="/sobre" class="cursor-default hover:text-ifmaker-green transition cursor-pointer">Sobre Nós</a>
            <a href="/laboratorio" class="cursor-default hover:text-ifmaker-green transition cursor-pointer ">Laboratório</a>
            <a href="{{ route('eventos.index') }}" class="hover:text-ifmaker-green transition">Eventos</a>
            <a href="/contatos" class="cursor-default hover:text-ifmaker-green transition cursor-pointer">Contatos</a>

        </div>
    </nav>
</header>