<footer class="border-t border-gray-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-8 text-xs text-gray-500 sm:flex-row sm:items-center sm:justify-between lg:px-8">
        <p>&copy; {{ date('Y') }} IFMaker Uruaçu · Instituto Federal de Goiás</p>
        <div class="flex flex-wrap gap-5">
            <a href="https://www.ifg.edu.br/" target="_blank" rel="noreferrer" class="hover:text-ifg-700">Portal IFG</a>
            <a href="{{ url('/laboratorio') }}" class="hover:text-ifg-700">Laboratório</a>
            <a href="{{ route('eventos.index') }}" class="hover:text-ifg-700">Eventos</a>
            <a href="{{ url('/contatos') }}" class="hover:text-ifg-700">Contatos</a>
        </div>
    </div>
</footer>
