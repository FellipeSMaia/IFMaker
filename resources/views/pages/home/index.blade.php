@extends('app')

@section('content')

    <div class="min-h-screen px-5 py-5">
        <div class="mx-auto max-w-7xl space-y-8">
            <section class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-14">
                <div class="space-y-6">
                    <h1 class="text-5xl font-extrabold text-ifmaker-green leading-tight">
                        Laboratório IFMaker
                    </h1>
                    <p class="text-xl text-gray-800 max-w-lg leading-relaxed">
                        Bem-vindo ao portal do IFMaker Uruaçu. Explore nosso acervo de ferramentas, planeje seus projetos e conecte-se com as nossas atividades.
                    </p>
                    <div class="flex items-center gap-4 pt-4">
                        <a href="/laboratorio" class="inline-block cursor-pointer bg-ifmaker-green text-white px-8 py-3 rounded-full font-semibold shadow-lg">
                            Nosso Laboratório
                        </a>
                        <a href="/sobre" class="inline-block bg-white text-ifmaker-green border-2 border-ifmaker-green px-8 py-3 rounded-full font-semibold hover:bg-ifmaker-green hover:text-black transition cursor-pointer">
                            Saiba Mais
                        </a>
                    </div>
                </div>
                <div class="flex justify-center md:justify-end">
                    <img
                        src="{{ asset('images/logo-ifmaker.png') }}"
                        alt="Logo IFMaker"
                        class="h-500 w-auto object-contain transition-transform duration-300 hover:scale-105"
                    />
                </div>
            </section>

            <section class="text-center">
                <h2 class="text-4xl font-bold text-ifmaker-green mb-16">
                    Recursos Principais
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-left">
                    
                    <div class="bg-gray-50 p-8 rounded-2xl shadow-sm border border-gray-100 transform hover:scale-105 transition duration-300">
                        <h3 class="text-2xl font-semibold text-ifmaker-green mb-4">Estoque</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Consulte o catálogo de ferramentas, componentes e materiais disponíveis no laboratório.
                        </p>
                    </div>
                    
                    <div class="bg-gray-50 p-8 rounded-2xl shadow-sm border border-gray-100 transform hover:scale-105 transition duration-300">
                        <h3 class="text-2xl font-semibold text-ifmaker-green mb-4">Serviços</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Solicite serviços de manutenção, reparo ou suporte técnico para seus projetos e equipamentos.
                        </p>
                    </div>
                    
                    <div class="bg-gray-50 p-8 rounded-2xl shadow-sm border border-gray-100 transform hover:scale-105 transition duration-300">
                        <h3 class="text-2xl font-semibold text-ifmaker-green mb-4">Eventos</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Fique por dentro do calendário de oficinas, workshops e capacitações abertas à comunidade estudantil.
                        </p>
                    </div>
                    
                </div>
            </section>
        </div>
    </div>




@endsection