@extends('layouts.app')

@section('title', 'Scott Tattoo Studio | Arte na pele')

@section('content')
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="#inicio" aria-label="Scott Tattoo Studio — início">
            <span class="brand-mark" aria-hidden="true">S</span>
            <span>SCOTT <small>TATTOO STUDIO</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">
            <span class="sr-only">Abrir menu</span>
            <span class="menu-icon" aria-hidden="true"></span>
        </button>
        <nav class="main-nav" id="main-nav" aria-label="Navegação principal">
            <a href="#sobre">O estúdio</a>
            <a href="#trabalhos">Trabalhos</a>
            <a href="#localizacao">Localização</a>
            <a class="nav-cta" href="#agendamento">Agendar sessão <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>

<main id="conteudo">
    <section class="hero" id="inicio">
        <div class="hero-image" aria-hidden="true">
            <img src="{{ asset('images/execucao.jpg') }}" alt="" fetchpriority="high">
        </div>
        <div class="hero-shade"></div>
        <div class="hero-content">
            <p class="eyebrow"><span></span> TATUAGEM AUTORAL · ATENDIMENTO PERSONALIZADO</p>
            <h1>Arte que conta<br><em>a sua história.</em></h1>
            <p class="hero-copy">Ideias, referências e histórias transformadas em tatuagens feitas para acompanhar você.</p>
            <div class="hero-actions">
                <a class="button button-light" href="#agendamento">Vamos criar sua tattoo <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="#trabalhos">Conheça os trabalhos <span aria-hidden="true">↓</span></a>
            </div>
        </div>
        <span class="hero-index" aria-hidden="true">SCOTT TATTOO — 01 / 04</span>
    </section>

    <section class="intro section-pad" id="sobre">
        <div class="section-kicker"><span>01</span><span class="rule"></span><span>O estúdio</span></div>
        <div class="intro-grid">
            <div>
                <p class="eyebrow eyebrow-dark">SUA IDEIA, NOSSA CRIAÇÃO</p>
                <h2>Uma tattoo com<br><em>significado próprio.</em></h2>
            </div>
            <div class="intro-copy">
                <p>Com um olhar atento para cada história, Pedro Scott cria artes personalizadas e exclusivas. Do primeiro esboço aos cuidados depois da sessão, cada etapa é conduzida com atenção, diálogo e respeito à sua individualidade.</p>
                <a class="text-link text-link-dark" href="#agendamento">Conte sua ideia <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="feature-strip">
            <div><span class="feature-number">01</span><span>Arte pensada para você</span></div>
            <div><span class="feature-number">02</span><span>Conversa clara em cada etapa</span></div>
            <div><span class="feature-number">03</span><span>Orientação de cuidados</span></div>
        </div>
    </section>

    <section class="process section-pad">
        <div class="process-media">
            <video class="process-video" autoplay loop muted playsinline preload="metadata" poster="{{ asset('images/execucao.jpg') }}" aria-label="Vídeo de uma sessão de tatuagem">
                <source src="{{ asset('images/videotatto.mp4') }}" type="video/mp4">
                Seu navegador não suporta a reprodução de vídeo.
            </video>
            <span class="media-caption">DO PRIMEIRO TRAÇO AO RESULTADO FINAL</span>
        </div>
        <div class="process-copy">
            <div class="section-kicker section-kicker-light"><span>02</span><span class="rule"></span><span>O processo</span></div>
            <p class="eyebrow">CUIDADO EM CADA DETALHE</p>
            <h2>Da ideia à pele,<br><em>com intenção.</em></h2>
            <p>Vamos conversar sobre referências, estilo, tamanho e local da tatuagem. Assim, o desenho e a sessão começam com expectativas alinhadas e um plano feito para você.</p>
            <a class="button button-outline" href="#agendamento">Comece uma conversa <span aria-hidden="true">↗</span></a>
        </div>
    </section>

    <section class="work section-pad" id="trabalhos">
        <div class="section-kicker"><span>03</span><span class="rule"></span><span>Trabalhos</span></div>
        <div class="work-heading">
            <div>
                <p class="eyebrow eyebrow-dark">TRAÇOS, IDEIAS E HISTÓRIAS</p>
                <h2>Feitas para <em>ficar.</em></h2>
            </div>
            <p>Alguns registros de trabalhos e momentos do estúdio.</p>
        </div>
        <div class="gallery">
            <figure class="gallery-card gallery-tall">
                <img src="{{ asset('images/feedback1.jpg') }}" alt="Registro de tatuagem feita no estúdio" loading="lazy">
                <figcaption><span>01</span> Trabalho autoral</figcaption>
            </figure>
            <figure class="gallery-card gallery-offset">
                <img src="{{ asset('images/feedback2.jpg') }}" alt="Detalhe de tatuagem feita no estúdio" loading="lazy">
                <figcaption><span>02</span> Detalhe de sessão</figcaption>
            </figure>
            <figure class="gallery-card">
                <img src="{{ asset('images/feedback3.jpg') }}" alt="Outro trabalho de tatuagem do estúdio" loading="lazy">
                <figcaption><span>03</span> Arte na pele</figcaption>
            </figure>
            <figure class="gallery-card gallery-offset-small">
                <img src="{{ asset('images/feedback4.jpg') }}" alt="Registro de trabalho finalizado" loading="lazy">
                <figcaption><span>04</span> Trabalho finalizado</figcaption>
            </figure>
        </div>
        <div class="gallery-cta"><p>Tem uma ideia em mente?</p><a class="text-link text-link-dark" href="#agendamento">Vamos conversar <span aria-hidden="true">↗</span></a></div>
    </section>

    <section class="location section-pad" id="localizacao">
        <div class="location-copy">
            <div class="section-kicker section-kicker-light"><span>04</span><span class="rule"></span><span>Visite o estúdio</span></div>
            <p class="eyebrow">O PRÓXIMO PASSO COMEÇA COM UMA CONVERSA</p>
            <h2>Seu projeto<br><em>começa aqui.</em></h2>
            <p>Entre em contato para conversar sobre sua ideia e combinar os detalhes da sessão.</p>
            <a class="button button-light" href="https://www.openstreetmap.org/?mlat=-15.869&mlon=-48.020#map=16/-15.869/-48.020" target="_blank" rel="noopener noreferrer">Abrir mapa <span aria-hidden="true">↗</span></a>
        </div>
        <div class="map-frame">
            <iframe title="Mapa da região do Scott Tattoo Studio" src="https://www.openstreetmap.org/export/embed.html?bbox=-48.03%2C-15.879%2C-48.01%2C-15.859&amp;layer=mapnik&amp;marker=-15.869%2C-48.020" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

    <section class="booking section-pad" id="agendamento">
        <div class="booking-heading">
            <p class="eyebrow eyebrow-dark">SEU PRÓXIMO CAPÍTULO</p>
            <h2>Conte a sua <em>ideia.</em></h2>
            <p>Preencha os detalhes e continue a conversa pelo WhatsApp.</p>
        </div>
        <form class="booking-form" id="booking-form">
            <div class="form-grid">
                <div class="field">
                    <label for="nome">Seu nome</label>
                    <input id="nome" name="nome" type="text" autocomplete="name" placeholder="Como podemos chamar você?" required>
                </div>
                <div class="field">
                    <label for="telefone">Seu telefone</label>
                    <input id="telefone" name="telefone" type="tel" autocomplete="tel" inputmode="tel" placeholder="(00) 00000-0000" required>
                </div>
                <div class="field">
                    <label for="local-corpo">Local do corpo</label>
                    <select id="local-corpo" name="local" required>
                        <option value="" selected disabled>Selecione uma opção</option>
                        <option>Braço</option><option>Perna</option><option>Peito</option><option>Costas</option><option>Outro</option>
                    </select>
                </div>
                <div class="field">
                    <label for="tamanho">Tamanho aproximado</label>
                    <select id="tamanho" name="tamanho" required>
                        <option value="" selected disabled>Selecione uma opção</option>
                        <option>Pequena</option><option>Média</option><option>Grande</option><option>Ainda não sei</option>
                    </select>
                </div>
                <div class="field field-wide">
                    <label for="ideia">Fale um pouco sobre sua ideia</label>
                    <textarea id="ideia" name="ideia" rows="4" placeholder="Referências, estilo ou o significado por trás dela..." required></textarea>
                </div>
            </div>
            <button class="button button-dark" type="submit">Continuar pelo WhatsApp <span aria-hidden="true">↗</span></button>
            <p class="form-note" id="form-status" role="status" aria-live="polite">Seus dados serão usados apenas para iniciar esta conversa.</p>
        </form>
    </section>
</main>

<footer class="site-footer">
    <a class="brand brand-footer" href="#inicio"><span class="brand-mark" aria-hidden="true">S</span><span>SCOTT <small>TATTOO STUDIO</small></span></a>
    <p>Arte que conta a sua história.</p>
    <a class="footer-top" href="#inicio">Voltar ao topo ↑</a>
    <small class="copyright">© {{ date('Y') }} Scott Tattoo Studio</small>
</footer>
@endsection
