@extends('layouts.app')

@section('title', 'Estúdio de Tatuagem')

@section('content')

<!-- Link para o CSS do AOS -->
<header class="py-16 bg-primary text-white relative flex items-center justify-center" data-aos="fade-up">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center px-6">
        <!-- Foto do Tatuador -->
        <div class="w-full md:w-1/2 flex justify-center">
            <div class="max-w-[450px] rounded-lg overflow-hidden shadow-lg relative">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-30 z-10"></div>
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo Scott" class="w-full max-w-[450px] h-auto object-cover rounded-lg shadow-lg">
            </div>
        </div>

        <!-- Texto de boas-vindas -->
        <div class="w-full md:w-1/2 text-center md:text-left md:pl-8 mt-6 md:mt-0 relative z-20">
            <h1 class="text-3xl font-bold mb-4">Bem-vindo ao Estúdio de Tatuagem</h1>
            <p class="text-lg">Transformando sua ideia em arte na pele. Agende já sua sessão!</p>

            <!-- Link de contato via WhatsApp -->
            <a href="https://wa.me/5561982466131?text=Quero%20agendar%20uma%20sess%C3%A3o!" class="btn-whatsapp bg-accent text-primary px-6 py-3 rounded-full shadow-md hover:bg-secondary transition duration-300 ease-in-out mt-4 inline-block">
                <i class="fa-brands fa-whatsapp"></i> Fale Conosco
            </a>
        </div>
    </div>
</header>

<!-- Seção "Sobre o Tatuador" com efeito de rolagem -->
<section id="sobre" class="sobre-tatuador py-16 bg-primary text-white" data-aos="fade-up">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center px-6">
        <div class="text-section md:w-1/2 text-center md:text-left md:pl-8 mb-6 md:mb-0">
            <h2 class="text-3xl font-bold mb-4">Sobre o Pedro Scott</h2>
            <p class="text-lg">Com anos de experiência, eu tatuador me especializei em criar artes personalizadas e exclusivas, com um olhar atento às necessidades e preferências de cada cliente.
                Transformo ideias e histórias pessoais em arte única e duradoura, criando um ambiente seguro, acolhedor e profissional. Minha missão é proporcionar aos meus clientes uma experiência inesquecível, com tatuagens feitas com precisão, criatividade e respeito, valorizando a individualidade de cada um e garantindo a máxima qualidade e cuidado em cada detalhe.
            </p>
        </div>
        <div class="w-full md:w-1/2 flex justify-center">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo Scott" class="w-full max-w-[450px] h-auto object-cover rounded-lg shadow-lg">
        </div>
    </div>
</section>

<!-- Desenvolvimento - Vídeo Reels -->
<section class="p-10 bg-secondary text-black text-center" data-aos="fade-up">
    <div class="flex flex-col md:flex-row items-center justify-center">
        <!-- Vídeo -->
        <div class="md:w-1/2 flex justify-center">
            <video class="w-full max-w-[450px] rounded-lg shadow-lg" autoplay loop muted>
                <source src="{{ asset('images/videotatto.mp4') }}" type="video/mp4">
                Seu navegador não suporta vídeos.
            </video>
        </div>
        <!-- Texto -->
        <div class="text-section md:w-1/2 text-center md:text-left md:pl-8 mb-6 md:mb-0">
            <h2 class="text-3xl font-bold mb-6">Desenvolvimento</h2>
            <p class="text-lg mb-4">Trabalho com transparência e ética, garantindo que nossos clientes sejam sempre informados sobre o processo, os cuidados e as expectativas em relação às suas tatuagens.
            </p>
        </div>
    </div>
</section>

<!-- Execução - Vídeo Reels -->
<section id="execucao" class="p-10 bg-secondary text-black text-center" data-aos="fade-up">
    <div class="flex flex-col md:flex-row items-center justify-center">
        <!-- Texto -->
        <div class="text-section md:w-1/2 text-center md:text-left md:pl-8 mb-6 md:mb-0">
            <h2 class="text-3xl font-bold mb-6">Objetivo</h2>
            <a href="#formulario">
                <p class="text-lg mb-4">Meu objetivo é criar uma conexão genuína com os meus clientes, oferecendo um atendimento personalizado e atento para que cada tatuagem seja uma experiência inesquecível.</p>
                <button class="mt-4 bg-black text-white text-2xl px-6 py-3 rounded-full hover:bg-white hover:text-black transition duration-300 ease-in-out">
                    Faça sua arte
                </button>
            </a>
        </div>
        <!-- Foto -->
        <div class="md:w-1/2 flex justify-center">
            <img class="w-full max-w-[500px] rounded-lg shadow-lg" src="{{ asset('images/execucao.jpg') }}" alt="Imagem Principal">
        </div>
    </div>
</section>

<!-- Feedbacks -->
<section id="feedbacks" class="p-10 bg-secondary text-black text-center" data-aos="fade-up">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 gap-8 max-w-6xl mx-auto">

        <!-- Imagem 1 -->
        <div class="feedback-item text-center relative">
            <div class="relative overflow-hidden group">
                <img
                    src="{{ asset('images/feedback1.jpg') }}"
                    alt="feedback 1"
                    class="w-full h-[600px] object-cover rounded-lg shadow-lg transform transition-all duration-500 ease-in-out group-hover:scale-105 group-hover:shadow-xl">
            </div>
            <p class="mt-4 text-lg font-medium text-black">"Melhor experiência possível"</p>
            <p class="text-sm text-gray-900">- Fulano</p>
        </div>

        <!-- Imagem 2 -->
        <div class="feedback-item text-center relative">
            <div class="relative overflow-hidden group">
                <img
                    src="{{ asset('images/feedback2.jpg') }}"
                    alt="Feedback 2"
                    class="w-full h-[600px] object-cover rounded-lg shadow-lg transform transition-all duration-500 ease-in-out group-hover:scale-105 group-hover:shadow-xl">
            </div>
            <p class="mt-4 text-lg font-medium text-black">"Ficou muito bonito e não doeu muito"</p>
            <p class="text-sm text-gray-900">- Fulano</p>
        </div>

        <!-- Imagem 3 -->
        <div class="feedback-item text-center relative">
            <div class="relative overflow-hidden group">
                <img
                    src="{{ asset('images/feedback3.jpg') }}"
                    alt="Feedback 3"
                    class="w-full h-[600px] object-cover rounded-lg shadow-lg transform transition-all duration-500 ease-in-out group-hover:scale-105 group-hover:shadow-xl">
            </div>
            <p class="mt-4 text-lg font-medium text-black">"Com certeza irei voltar para fazer outra"</p>
            <p class="text-sm text-gray-900">- Fulano</p>
        </div>

        <!-- Imagem 4 -->
        <div class="feedback-item text-center relative">
            <div class="relative overflow-hidden group">
                <img
                    src="{{ asset('images/feedback4.jpg') }}"
                    alt="Feedback 4"
                    class="w-full h-[600px] object-cover rounded-lg shadow-lg transform transition-all duration-500 ease-in-out group-hover:scale-105 group-hover:shadow-xl">
            </div>
            <p class="mt-4 text-lg font-medium text-black">"Muito bom"</p>
            <p class="text-sm text-gray-900">- Fulano</p>
        </div>

    </div>
</section>




<!-- Localização -->
<div id="map" style="height: 400px; width: 100%;"></div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var map = L.map('map').setView([-15.869, -48.020], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '© OpenStreetMap'
    }).addTo(map);

    L.marker([-15.869, -48.020]) 
      .addTo(map)
      .bindPopup('Scott Tattoo Studio')
      .openPopup();
  });
</script>



<!-- Formulário -->
<section id="formulario" class="p-10 text-center bg-primary text-white" data-aos="fade-up">
    <h2 class="text-2xl font-bold">Dê o seu primeiro passo</h2>
    <p class="mb-4 text-gray-300">Preencha o formulário e envie sua ideia para o WhatsApp</p>
    <form id="meuFormulario" class="max-w-lg mx-auto bg-gray-900 p-6 rounded-lg shadow-md">
        <input type="text" id="nome" placeholder="Nome" class="w-full p-3 border rounded mb-3 bg-black text-white border-gray-700" required>
        <input type="text" id="telefone" placeholder="Telefone" class="w-full p-3 border rounded mb-3 bg-black text-white border-gray-700" required>

        <label for="localCorpo" class="block text-left text-gray-300">Local do corpo</label>
        <select id="localCorpo" class="w-full p-3 border rounded mb-3 bg-black text-white border-gray-700" required>
            <option value="">Selecione</option>
            <option value="Perna">Perna</option>
            <option value="Peito">Peito</option>
            <option value="Braço">Braço</option>
            <option value="Costas">Costas</option>
            <option value="Outro">Outro (especifique abaixo)</option>
        </select>
        <input type="text" id="outraParte" placeholder="Outra parte do corpo" class="w-full p-3 border rounded mb-3 bg-black text-white border-gray-700 hidden">

        <label for="tamanhoTatuagem" class="block text-left text-gray-300">Tamanho da tatuagem</label>
        <select id="tamanhoTatuagem" class="w-full p-3 border rounded mb-3 bg-black text-white border-gray-700" required>
            <option value="">Selecione</option>
            <option value="Pequena">Pequena</option>
            <option value="Média">Média</option>
            <option value="Grande">Grande</option>
        </select>

        <label for="ideiaTatuagem" class="block text-left text-gray-300">Sua ideia de tatuagem</label>
        <textarea id="ideia" placeholder="Exemplo: Leão" class="w-full p-3 border rounded mb-3 bg-black text-white border-gray-700" required></textarea>

        <button type="submit" id="enviarWhatsApp" class="mt-4 bg-white text-black px-6 py-3 rounded hover:bg-gray-800 hover:text-white border-2 border-white transition duration-300 ease-in-out">
            Enviar para WhatsApp
        </button>
    </form>
</section>

<script>
    document.getElementById("localCorpo").addEventListener("change", function () {
    let outraParteInput = document.getElementById("outraParte");
    if (this.value === "Outro") {
        outraParteInput.classList.remove("hidden");
        outraParteInput.required = true;
    } else {
        outraParteInput.classList.add("hidden");
        outraParteInput.required = false;
    }
});

document
    .getElementById("meuFormulario")
    .addEventListener("submit", function (event) {
        event.preventDefault();

        let nome = document.getElementById("nome").value;
        let telefone = document.getElementById("telefone").value;
        let localCorpo = document.getElementById("localCorpo").value;
        let outraParte = document.getElementById("outraParte").value;
        let tamanhoTatuagem = document.getElementById("tamanhoTatuagem").value;
        let ideia = document.getElementById("ideia").value;

        if (localCorpo === "Outro") {
            localCorpo = `Outro: ${outraParte}`;
        }

        let mensagem = `Olá, gostaria de fazer uma tatuagem!%0A%0A*Nome:* ${nome}%0A*Telefone:* ${telefone}%0A*Local do corpo:* ${localCorpo}%0A*Tamanho da tatuagem:* ${tamanhoTatuagem}%0A*Ideia:* ${ideia}`;

        let numeroWhatsApp = "5561982466131"; // Substitua pelo número do tatuador (com DDD e código do país)
        let url = `https://wa.me/${numeroWhatsApp}?text=${mensagem}`;

        window.open(url, "_blank");
    });

function scrollToNext(button, targetId) {
    const nextSection = document.querySelector(targetId);
    if (nextSection) {
        nextSection.scrollIntoView({
            behavior: "smooth",
        });
    }
}

//Script para inicializar o AOS

AOS.init({
    duration: 1000,
    easing: "ease-in-out",
    once: true,
});


</script>