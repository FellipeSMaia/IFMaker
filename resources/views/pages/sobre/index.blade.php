@extends('app')

@section('content')
   <div class="min-h-screen bg-white px-5 py-12 font-sans relative overflow-hidden">
        
        <!-- Background Decorativo Opcional (Bolinhas flutuantes vistas no design) -->
        <div class="absolute top-10 left-10 w-4 h-4 bg-gray-200 rounded-full opacity-50"></div>
        <div class="absolute bottom-40 right-20 w-6 h-6 bg-gray-100 rounded-full opacity-50 border border-gray-200"></div>

        <div class="mx-auto max-w-7xl space-y-20">
            
            <!-- Seção Principal: Hero / Sobre -->
            <div class="flex flex-col md:flex-row items-center justify-between gap-12 lg:gap-20">
                
                <!-- Coluna de Texto -->
                <div class="w-full md:w-1/2 flex flex-col space-y-6 z-10">
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-[#0B3B24] tracking-tight">
                        Sobre o IFMaker Uruaçu
                    </h1>
                    
                    <p class="text-lg text-gray-800 leading-relaxed text-justify sm:text-left">
                        Laboratório do Programa de Extensão Meninas Cientistas do IFG Uruaçu com o objetivo de interiorização e popularização da ciência, 
                        tecnologia e inovação em Goiás. Os objetivos do laboratório são: inclusão, criatividade e inovação. 
                        Trata-se de uma estrutura fixa com ações móveis principalmente em comunidades quilombolas, áreas rurais e urbanas de Robótica, 
                        Modelagem e Impressão 3D, Geoprocessamento, Popularização da Ciência, Literatura, Química, Construção Civil.

                    </p>
                    
                    <!-- Botões de Ação -->
                    <div class="flex flex-wrap gap-4 pt-4">
                        <a href="https://extensao.ifg.edu.br/ifmakeruruacu/" target="_blank" rel="noopener noreferrer" class="px-8 py-3 bg-[#0B3B24] text-white text-sm font-semibold rounded-full hover:bg-opacity-90 transition shadow-md text-center">
                            Saiba Mais
                        </a>
                        <a href="https://www.fomentabr.org/laboratorios/12897" target="_blank" rel="noopener noreferrer" class="px-8 py-3 bg-transparent border-2 border-[#0B3B24] text-[#0B3B24] text-sm font-semibold rounded-full hover:bg-[#0B3B24] hover:text-white transition text-center">
                           Formenta
                        </a>
                    </div>
                </div>

                <!-- Coluna da Imagem (Mascote) -->
                <div class="w-full md:w-1/2 flex justify-center relative z-10">
                    <!-- Substitua o src pelo caminho correto da sua imagem no Laravel -->
                    <img src="{{ asset('images/logo-ifmaker.png') }}" alt="Mascote IFMaker Uruaçu" class="max-w-md w-full object-contain drop-shadow-xl hover:scale-105 transition-transform duration-300">
                </div>
            </div>

            <!-- Seção: Nossos Valores -->
            <div class="pt-10 pb-16">
                <h2 class="text-3xl font-extrabold text-center text-[#0B3B24] mb-14">
                    Nossos Valores
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10 lg:gap-16">
                    
                    <!-- Valor 1: Inovação -->
                    <div class="flex flex-col items-center text-center space-y-4">
                        <div class="w-20 h-20 bg-green-50 text-green-600 rounded-full flex items-center justify-center mb-2 shadow-sm border border-green-100">
                            <!-- Ícone Lâmpada (Inovação) -->
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Inovação</h3>
                        <p class="text-gray-700 leading-relaxed px-4">
                            Criatividade para solucionar problemas.
                        </p>
                    </div>

                    <!-- Valor 2: Colaboração -->
                    <div class="flex flex-col items-center text-center space-y-4">
                        <div class="w-20 h-20 bg-green-50 text-green-600 rounded-full flex items-center justify-center mb-2 shadow-sm border border-green-100">
                            <!-- Ícone Mãos/Grupo (Colaboração) -->
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Colaboração</h3>
                        <p class="text-gray-700 leading-relaxed px-4">
                            Um ambiente aberto para compartilhar ideias e aprender juntos.
                        </p>
                    </div>

                    <!-- Valor 3: Tecnologia -->
                    <div class="flex flex-col items-center text-center space-y-4">
                        <div class="w-20 h-20 bg-green-50 text-green-600 rounded-full flex items-center justify-center mb-2 shadow-sm border border-green-100">
                            <!-- Ícone Computador/Ferramentas (Tecnologia) -->
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Tecnologia</h3>
                        <p class="text-gray-700 leading-relaxed px-4">
                            Acesso a ferramentas modernas de fabricação, eletrônica e prototipagem.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
    
@endsection