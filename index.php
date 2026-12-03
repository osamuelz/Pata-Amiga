<?php
include __DIR__ . '/config/conexao.php';
// Quando a pessoa envia o contato, recebemos cada campo em uma variável.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = campo('nome');
    $email = campo('email');
    $telefone = campo('telefone');
    $servico = campo('servico');
    $mensagem = campo('mensagem');

    if ($nome == '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $servico == '' || $mensagem == '') {
        header('Location: index.php?erro=1#contato');
        exit;
    }

    // Cada ? recebe um valor do array, na mesma ordem.
    $sql = $pdo->prepare('INSERT INTO mensagens (nome, email, telefone, servico, mensagem) VALUES (?, ?, ?, ?, ?)');
    $sql->execute(array($nome, $email, $telefone, $servico, $mensagem));
    header('Location: index.php?enviado=1#contato');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="color-scheme" content="light">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Conheça a Pata Amiga, uma clínica veterinária fictícia em Cajamar. Projeto acadêmico com consultas, cuidados e produtos pet.">
        <title>Pata Amiga | Clínica veterinária em Cajamar</title>
        <link rel="icon" href="img/favicon.svg">
        <link rel="stylesheet" href="css/style.css?v=requisitos-20261203">
    </head>
    <body>
        <!-- HEADER: logotipo e links que levam às seções da mesma página. -->
        <div class="barra-topo">
            <div class="container linha">
                <span>Carinho em cada cuidado.</span>
                <span>Clínica fictícia em Cajamar · Projeto acadêmico</span>
            </div>
        </div>
        <header class="cabecalho">
            <div class="container navegacao">
                <a class="marca" href="#inicio">
                    <img src="img/favicon.svg" alt="Logotipo da Pata Amiga">
                    Pata
                    <span>Amiga</span>
                </a>
                <nav aria-label="Menu principal">
                    <a href="#sobre">Sobre nós</a>
                    <a href="#servicos">Serviços</a>
                    <a href="#galeria">Galeria</a>
                    <a href="#produtos">Produtos</a>
                    <a href="#contato">Contato</a>
                </nav>
                <a class="botao" href="#contato">Agendar uma conversa</a>
            </div>
        </header>
        <main>
            <!-- BANNER: apresentação e chamada para entrar em contato. -->
            <section class="hero" id="inicio">
                <div class="container grade-dois">
                    <div class="hero-texto">
                        <p class="etiqueta">AQUI, SEU PET É DA FAMÍLIA</p>
                        <h1>
                            Pequenas patas.
                            <br>
                            Um
                            <span>grande amor.</span>
                        </h1>
                        <p>Saúde, carinho e atenção para quem faz parte da sua família. Conheça a Pata Amiga: uma clínica veterinária pensada para aproximar patas e corações.</p>
                        <div class="botoes">
                            <a class="botao" href="#servicos">Conheça nossos serviços</a>
                            <a class="botao contorno" href="#sobre">Sobre a Pata Amiga</a>
                        </div>
                        <p class="nota">
                            Mais cuidado para o seu pet.
                            <br>
                            Mais tranquilidade para você.
                        </p>
                    </div>
                    <div class="hero-imagem">
                        <div class="forma-azul">
                        </div>
                        <img class="pata-decorativa" src="img/favicon.svg" alt="">
                        <img class="cachorro-capa" src="img/golden-hero.png" alt="Golden retriever sentado e feliz" width="1024" height="1536">
                        <p class="selo">
                            Deixe com a gente.
                            <strong>Ele está em boas patas!</strong>
                        </p>
                    </div>
                </div>
            </section>
            <!-- SOBRE: história, missão, visão e valores. -->
            <section class="secao fundo-azul" id="sobre">
                <div class="container grade-dois">
                    <div class="sobre-fotos">
                        <img class="foto-principal" src="img/amigo.jpg" alt="Golden retriever com um graveto na boca" loading="lazy">
                        <img class="foto-secundaria" src="img/companhia.jpg" alt="Pug com roupa cinza" loading="lazy">
                        <span>Carinho que aproxima.</span>
                    </div>
                    <div>
                        <p class="subtitulo">MUITO PRAZER, SOMOS A PATA AMIGA</p>
                        <h2>
                            O cuidado que você quer.
                            <br>
                            O carinho que ele merece.
                        </h2>
                        <p>Nossa história começa com uma ideia: criar, em Cajamar, um lugar acolhedor para cuidar da saúde dos animais e conversar de perto com suas famílias.</p>
                        <p>A Pata Amiga é uma clínica fictícia desenvolvida neste projeto integrador. O atendimento e o espaço apresentados fazem parte dessa proposta acadêmica.</p>
                        <a class="link-destaque" href="#contato">Vamos nos conhecer?</a>
                    </div>
                </div>
                <div class="container grade-tres valores">
                    <article>
                        <h3>Missão</h3>
                        <p>Promover cuidado veterinário com atenção ao animal e respeito a cada tutor.</p>
                    </article>
                    <article>
                        <h3>Visão</h3>
                        <p>Ser uma referência de acolhimento e cuidado para as famílias de Cajamar.</p>
                    </article>
                    <article>
                        <h3>Valores</h3>
                        <p>Respeito à vida, responsabilidade, transparência, empatia e carinho.</p>
                    </article>
                </div>
            </section>
            <!-- SERVIÇOS: cartões com os cuidados veterinários da clínica. -->
            <section class="secao" id="servicos">
                <div class="container">
                    <div class="titulo-central">
                        <p class="subtitulo">PARA CADA MOMENTO, UM CUIDADO</p>
                        <h2>Saúde para viver bons momentos.</h2>
                        <p>Uma proposta de atendimento que acompanha o seu melhor amigo.</p>
                    </div>
                    <div class="grade-tres">
                        <article class="card-servico">
                            <span class="icone-servico">+</span>
                            <p class="subtitulo">ATENÇÃO E ACOLHIMENTO</p>
                            <h3>Consultas veterinárias</h3>
                            <p>Avaliação clínica e acompanhamento da saúde de cães e gatos em cada fase da vida.</p>
                            <a class="link-destaque" href="#contato">Conversar sobre uma consulta</a>
                        </article>
                        <article class="card-servico">
                            <span class="icone-servico">♡</span>
                            <p class="subtitulo">CUIDADO QUE PREVINE</p>
                            <h3>Vacinação e prevenção</h3>
                            <p>Orientação profissional para uma rotina de prevenção adequada às necessidades de cada animal.</p>
                            <a class="link-destaque" href="#contato">Conhecer os cuidados</a>
                        </article>
                        <article class="card-servico">
                            <span class="icone-servico">✓</span>
                            <p class="subtitulo">ACOMPANHAMENTO PRÓXIMO</p>
                            <h3>Exames e bem-estar</h3>
                            <p>Organização de exames e retornos para acompanhar o tratamento e o bem-estar do pet.</p>
                            <a class="link-destaque" href="#contato">Falar com a equipe</a>
                        </article>
                    </div>
                </div>
            </section>
            <!-- GALERIA: imagens locais, sem depender de outro site para carregar. -->
            <section class="secao fundo-azul" id="galeria">
                <div class="container">
                    <div class="titulo-central">
                        <p class="subtitulo">UM LUGAR DE ACOLHIMENTO</p>
                        <h2>Espaço para cuidar. Motivos para sorrir.</h2>
                        <p>Imagens ilustrativas do espaço e dos animais do nosso projeto.</p>
                    </div>
                    <div class="grade-tres galeria">
                        <figure>
                            <img src="img/clinica.png" alt="Consultório veterinário ilustrativo com detalhes azuis" loading="lazy">
                            <figcaption>Um consultório acolhedor · imagem gerada</figcaption>
                        </figure>
                        <figure>
                            <img src="img/amigo.jpg" alt="Cachorro golden retriever brincando" loading="lazy">
                            <figcaption>Companhia que faz a vida mais leve</figcaption>
                        </figure>
                        <figure>
                            <img src="img/companhia.jpg" alt="Pug com expressão curiosa" loading="lazy">
                            <figcaption>Cada pet com o seu jeitinho</figcaption>
                        </figure>
                    </div>
                </div>
            </section>
            <!-- PRODUTOS: vitrine demonstrativa, sem compra ou pagamento online. -->
            <section class="secao" id="produtos">
                <div class="container">
                    <div class="titulo-central">
                        <p class="subtitulo">CARINHO TAMBÉM NA ROTINA</p>
                        <h2>Pequenos cuidados, todos os dias.</h2>
                        <p>Vitrine ilustrativa de produtos pet. Consulte a equipe sobre disponibilidade.</p>
                    </div>
                    <div class="grade-tres produtos">
                        <article>
                            <img src="img/racao.svg" alt="Ilustração de um pacote de ração">
                            <h3>Rações</h3>
                            <p>Opções de alimentação para diferentes fases da vida do seu companheiro.</p>
                        </article>
                        <article>
                            <img src="img/acessorios.svg" alt="Ilustração de uma coleira">
                            <h3>Acessórios</h3>
                            <p>Coleiras, guias e acessórios para passeios e momentos de brincadeira.</p>
                        </article>
                        <article>
                            <img src="img/higiene.svg" alt="Ilustração de um frasco para higiene pet">
                            <h3>Higiene e cuidados</h3>
                            <p>Produtos para manter uma rotina de higiene e conforto em casa.</p>
                        </article>
                    </div>
                </div>
            </section>
            <!-- DEPOIMENTOS: fictícios, como pede o enunciado do projeto. -->
            <section class="secao fundo-azul" id="depoimentos">
                <div class="container">
                    <div class="titulo-central">
                        <p class="subtitulo">HISTÓRIAS DE CARINHO</p>
                        <h2>Quem ama, cuida.</h2>
                        <p>Depoimentos fictícios criados para demonstrar o projeto acadêmico.</p>
                    </div>
                    <div class="grade-tres depoimentos">
                        <blockquote>
                            <p>“Gostei do acolhimento e da atenção com a rotina da Luna. Saí com minhas dúvidas respondidas.”</p>
                            <cite>Marina · tutora da Luna · personagem fictícia</cite>
                        </blockquote>
                        <blockquote>
                            <p>“O cuidado com o Thor e a conversa com a equipe fizeram toda a diferença para mim.”</p>
                            <cite>Rafael · tutor do Thor · personagem fictício</cite>
                        </blockquote>
                        <blockquote>
                            <p>“Um ambiente tranquilo para acompanhar a saúde da Nina. Carinho em cada detalhe.”</p>
                            <cite>Beatriz · tutora da Nina · personagem fictícia</cite>
                        </blockquote>
                    </div>
                </div>
            </section>
            <!-- CONTATO: o formulário envia os dados para esta mesma página. -->
            <section class="secao" id="contato">
                <div class="container grade-dois">
                    <div>
                        <p class="subtitulo">VAMOS NOS CONHECER?</p>
                        <h2>
                            O próximo amigo da
                            <br>
                            casa pode ser o seu.
                        </h2>
                        <p>Deixe uma mensagem para conversar sobre serviços e solicitar um agendamento. A equipe consulta os contatos recebidos no sistema.</p>
                        <address>
                            <strong>Pata Amiga · Cajamar/SP</strong>
                            <br>
                            Rua das Patinhas, 100 · Centro
                            <br>
                            Telefone: (11) 0000-0000
                            <br>
                            E-mail: contato@pataamiga.example
                        </address>
                        <p>
                            <a class="link-destaque" href="https://www.instagram.com/" target="_blank" rel="noopener">Instagram · demonstração</a>
                        </p>
                        <p class="ajuda">Endereço, telefone e e-mail fictícios. O link social abre o Instagram; não representa um perfil real da clínica.</p>
                    </div>
                    <div class="form-contato">
                        <h3>Deixe um oi para a gente</h3>
                        <?php if (isset($_GET['enviado'])) { ?>
                        <p class="aviso" role="status">Mensagem recebida! Este envio não confirma uma consulta.</p>
                        <?php } ?>
                        <?php if (isset($_GET['erro'])) { ?>
                        <p class="erro" role="alert">Preencha os campos obrigatórios e informe um e-mail válido.</p>
                        <?php } ?>
                        <form action="index.php" method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        
                            <label for="nome">Seu nome</label>
                            <input id="nome" name="nome" placeholder="Como podemos chamar você?" required>
                            <label for="email">E-mail</label>
                            <input type="email" id="email" name="email" placeholder="voce@example.com" required>
                            <label for="telefone">Telefone fictício (opcional)</label>
                            <input type="tel" id="telefone" name="telefone" placeholder="(11) 0000-0000">
                            <label for="servico">Como podemos ajudar?</label>
                            <select name="servico" id="servico" required>
                                <option value="">Selecione</option>
                                <option>Consulta veterinária</option>
                                <option>Vacinação e prevenção</option>
                                <option>Exames e bem-estar</option>
                                <option>Produtos pet</option>
                                <option>Outro assunto</option>
                            </select>
                            <label for="mensagem">Mensagem</label>
                            <textarea id="mensagem" name="mensagem" rows="4" placeholder="Conte um pouquinho sobre seu pet." required>
                            </textarea>
                            <p class="ajuda">Projeto demonstrativo: utilize somente informações fictícias.</p>
                            <button class="botao" type="submit">Enviar mensagem</button>
                        </form>
                    </div>
                </div>
            </section>
        </main>
        <footer class="rodape">
            <div class="container linha">
                <a class="marca" href="#inicio">
                    <img src="img/favicon.svg" alt="">
                    Pata
                    <span>Amiga</span>
                </a>
                <p>Cuidar é o nosso jeito de amar.</p>
                <a href="admin/">Área da equipe</a>
            </div>
            <div class="container rodape-final">
                <span>© 2026 Pata Amiga · Clínica fictícia · Projeto integrador</span>
                <a href="#inicio">Voltar ao início</a>
            </div>
        </footer>
    </body>
</html>
