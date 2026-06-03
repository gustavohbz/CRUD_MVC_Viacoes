<?php

declare(strict_types=1);

use App\Models\Viacao;

/** @var list<Viacao> $viacoesAtivas */

?>
<?php
//aqui chamo o arquivo de conexao.php para estabelecer a conexão
 //mesmo que esteja vermelho ta suave
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Quero Passagem: Passagem sem sair de casa</title>
    <link rel="stylesheet" href="/styles/lp.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.2.0/css/line.css">
    <link rel="icon" type="image" href="../media/favicon.ico">
    <!--tive que usar esse link para que alguns icones do container cinza funcionassem !-->
    <script src="script.js"> </script>
</head>
<body>
<header id="headerpadrao">
    <div class="container-do-header"><!-- separado em duas partes, esquerda e direita!-->
        <div class="logo">
            <a href="https://queropassagem.com.br/">
                <img class="logo" src="../media/logo_nova_grande.png" alt="Logo nova grande" style="height: 65px">
            </a>
        </div>
        <div class="img-onEhot">
            <div>
                <img src="../media/rodoviario.svg" alt="rodoviario">
            </div>
            <div class="nav">
                <nav class='tipoBusca'>
                    <a class="mini-icones" href="#">
                        <p>Passagens</p>
                    </a>
                </nav>
            </div>
            <div>
                <img src="../media/hotel.svg" alt="hotel">
            </div>
            <div class="nav">
                <nav class='tipoBusca'>
                    <a class="mini-icones" href="#">
                        <p>Hotéis</p>
                    </a>
                </nav>
            </div>
            <div class="novo">
                Novo!
            </div>
        </div>
        <div class="direita">
            <div class="group">
                <div class="menu-group">
                    <a href="https://queropassagem.com.br/atendimento">
                        <img style=" height:55px; width: 40px" src="../media/icon_atendimento-online_ajuda.svg"
                             alt="Icon de Interrogação">
                        <!-- o button é mais simples que parece...!, aqui apenas atribui uma classe e coloquei o valor dele no meio das tags-->
                    </a>
                </div>
                <div class="bot-central-ajuda">
                    <button class="btn-central-de-ajuda">Central de Ajuda</button>
                </div>
                <div class="minha-conta">
                    <a href="https://queropassagem.com.br/minha-conta">
                        <button class="btn-entrar-conta">ENTRAR</button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="home-2026"> <!-- div nomeada(mãe da página inteira, a totalidade do conteúdo esta dentro dela(VENN)!-->
    <div class="banner-por-sol"
         style="background-image:url('https://assets.queropassagem.com.br/public/Upload/fundo/home_fundo_1.jpg?1775602515');">
        <!-- Motivo do Uso das aspas simples. Quando usei aspas duplas a tag de style estava sendo encerrada no url, e dando conflito, por isso troquei pelas aspas simples, tendo em vista que no contexto ambas têm a função de delimitar string!-->
        <div class="container" style="padding:0 120px;"> <!-- padding ajudou a centralizar!-->
            <div class="search">
                <div class="titulo-search" style>
                    <h1>Comprar Passagens de ônibus</h1>
                </div>
                <div class="form-buscador">
                    <form id="formulario_buscador">
                        <div class="label">
                            <img src="../media/icon_circle-desativado.svg" alt="icon desativado" style="height: 30px">
                            <input id="partindo-de" type="text" value="Partindo de">
                        </div>
                        <div class="label">
                            <img src="../media/icon_pin_outline-desativado.svg" alt="icon-outline" style="height: 30px">
                            <input id="indo-para" type="text" value="Indo Para">
                        </div>
                        <div class="label">
                            <img src="../media/icon_calendar_outline.svg" alt="icon-circle" style="height: 30px">
                            <input id="data-saida" type="date" value="datadesaida">
                        </div>
                        <div class="label">
                            <img src="../media/icon_calendar_outline-desativado.svg" alt="icon circle"
                                 style="height: 30px">
                            <input id="data-retorno" type="date" value="Data de Retorno">
                        </div>
                    </form>
                </div>
                <div class="btn-buscar">
                    <button class="btn-passagem">Buscar Passagem</button>
                </div>
            </div>
        </div>
    </div>

    <section class="argumentos">
        <!--aqui tem um container para conter os textos, todos em divs separadas!e todas elas terão uma imagem e um texto-->
        <div class="container-cinza">
            <div class="imagem">
                <i class="uil uil-trophy"></i>
            </div>
            <div class="argumento">
                <div class="Texto">
                    <!-- todas serão nomeadas de argumento e mais divs filhas, uma de texto e uma de imagem!-->
                    <div class="argumento-titulo"> Viagens Seguras</div>
                    <div class="argumento-info"> Mais de 30 milhões de compras</div>
                </div>
            </div>
            <div class="imagem">
                <i class="uil uil-credit-card"></i>
            </div>
            <div class="argumento">
                <div class="Texto">
                    <div class="argumento-titulo"> Pagamento</div>
                    <div class="argumento-info">Pague com pix, Nupay ou em até 12x</div>
                </div>
            </div>
            <div class="imagem">
                <i class="uil uil-shield-check"></i>
            </div>
            <div class="argumento">
                <div class="Texto">
                    <div class="argumento-titulo"> Cancelamento</div>
                    <div class="argumento-info"> Passagens flexíveis e atendimento personalizado</div>
                </div>
            </div>
        </div>
    </section>
    <!-- agora a parte de Viações, contém imagem!-------------->
    <div class="tudo-de-viacao">

        <div class="titulo-viacoes">
            <h2>Passagens de Ônibus Baratas: Viações de Ônibus</h2>
        </div>

        <div class="subtitulo">
            <p class="Subtitulo">A sua passagem de ônibus na viação de sua preferência</p>
        </div>

        <div class="logos-das-viacoes">

            <?php foreach ($viacoesAtivas as $v): ?>

                <?php
                $logo = !empty($v->logo)
                    ? "/uploads/" . $v->logo
                    : "/uploads/default.png";
                ?>

                <div class="wrapper">
                    <div class="box">
                        <img src="<?= $logo ?>" alt="<?= htmlspecialchars($v->nome) ?>" width="110" height="44">
                    </div>

                    <h3 class="nome-viacoes">
                        <?= htmlspecialchars($v->nome) ?>
                    </h3>
                </div>

            <?php endforeach; ?>

        </div>

        <div class="btn-mostremais">
            <a href="/../viacoes" class="mostrememaisviacoes">MOSTRE-ME MAIS VIAÇÕES</a>
        </div>

    </div>
    <div class="DestinosdoFundo"> <!-- mesmo estilo de codar das Viações só adiciono hrefs para links-->
        <div class="titulo-escolha-destino">
            <h2> Escolha seu Destino</h2>
            <p class="subtitulo"> São mais de 5 mil destinos em todo o país para escolher sem sair de casa.</p>
        </div>
        <div class="swippergrande">
            <div class="swiper-singular">
                <div class="SaoPaulo" style="margin-right:10px">
                    <div class="img">
                        <img class="lazyloaded" src="../media/SP.jpg" alt="Imagem de SP">
                    </div>
                    <h3>São Paulo</h3>
                    <div class="title-span">
                        <span>Partindo de</span>
                        <span>A Partir de </span>
                    </div>
                    <a class="buscapassagemPadrao"
                       href="https://queropassagem.com.br/onibus/belo-horizonte-mg-para-sao-paulo-sp">
                        <div class="title-span">
                            <span>Belo Horizonte, BH </span>
                            <span>R$ 139 </span>
                        </div>
                    </a>
                    <a class="buscapassagemPadrao"
                       href="https://queropassagem.com.br/onibus/ribeirao-preto-sp-para-sao-paulo-sp">
                        <div class="title-span">
                            <span>Ribeirão Preto, SP</span>
                            <span>R$ 64 </span>
                        </div>
                    </a>
                    <a class="buscapassagemPadrao"
                       href="https://queropassagem.com.br/onibus/ribeirao-preto-sp-para-sao-paulo-sp">
                        <div class="title-span">
                            <span>Ribeirão Preto, SP</span>
                            <span>R$ 144 </span>
                        </div>
                    </a>
                    <a class="buscapassagemPadrao"
                       href="hhttps://queropassagem.com.br/onibus/sorocaba-sp-para-sao-paulo-sp">
                        <div class="title-span">
                            <span>Sorocaba, SP</span>
                            <span>R$ 44 </span>
                        </div>
                    </a>
                </div>
            </div>

            <div class="Rio_de_Janeiro">
                <div class="swiper-singular">
                    <div class="Rio" style="margin-right:10px">
                        <div class="img">
                            <img class="lazyloaded" src="../media/RJ.jpg" alt="Imagem de RJ">
                        </div>
                        <h3>Rio de Janeiro</h3>
                        <div class="title-span">
                            <span>Partindo de</span>
                            <span>A Partir de </span>
                        </div>
                    </div>
                    <a class="buscapassagemPadrao"
                       href="https://queropassagem.com.br/onibus/sao-paulo-sp-para-rio-de-janeiro-novo-rio-rj">
                        <div class="title-span">
                            <span>São Paulo, SP</span>
                            <span>R$ 105</span>
                        </div>
                    </a>
                    <a class="buscapassagemPadrao"
                       href="https://queropassagem.com.br/onibus/belo-horizonte-mg-para-rio-de-janeiro-novo-rio-rj">
                        <div class="title-span">
                            <span>Belo Horizonte, MG </span>
                            <span>R$ 89 </span>
                        </div>
                    </a>
                    <a class="buscapassagemPadrao"
                       href="https://queropassagem.com.br/onibus/cabo-frio-rj-para-rio-de-janeiro-novo-rio-rj">
                        <div class="title-span">
                            <span>Cabo Frio, RJ</span>
                            <span>R$ 75 </span>
                        </div>
                    </a>
                    <a class="buscapassagemPadrao"
                       href="https://queropassagem.com.br/onibus/macae-rj-para-rio-de-janeiro-novo-rio-rj">
                        <div class="title-span">
                            <span>Macaé, RJ</span>
                            <span>R$ 89 </span>
                        </div>
                    </a>
                </div>
            </div>

            <div class="Curitiba">
                <div class="swiper-singular">
                    <div class="CWB">
                        <div class="img">
                            <img class="lazyloaded" src="../media/CWB.jpg" alt="Imagem de CWB">
                        </div>
                        <h3>Curitiba</h3>
                        <div class="title-span">
                            <span>Partindo de</span>
                            <span>A Partir de </span>
                        </div>
                        <a class="buscapassagemPadrao"
                           href="https://queropassagem.com.br/onibus/florianopolis-sc-para-curitiba-pr">
                            <div class="title-span">
                                <span>Florianópolis, SC </span> <!-- span usado para pequenas infos !-->
                                <span>R$ 68</span>
                            </div>
                        </a>
                        <a class="buscapassagemPadrao"
                           href="https://queropassagem.com.br/onibus/porto-alegre-rs-para-curitiba-pr">
                            <div class="title-span">
                                <span>Porto Alegre, SC </span>
                                <span>R$ 27 </span>
                            </div>
                        </a>
                        <a class="buscapassagemPadrao"
                           href="https://queropassagem.com.br/onibus/joinville-sc-para-curitiba-pr">
                            <div class="title-span">
                                <span>Joinville, SC</span>
                                <span>R$ 38 </span>
                            </div>
                        </a>
                        <a class="buscapassagemPadrao"
                           href="https://queropassagem.com.br/onibus/rio-de-janeiro-rj-para-curitiba-pr">
                            <div class="title-span">
                                <span>Rio de Janeiro, RJ</span>
                                <span>R$ 22 </span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="imagem-banner" style="height: 400px; background: #2764C0">
        <div class="banner-image" style="background-image: url('../media/banner_download_app_2.png')">
            <img url=('../media/banner_download_app_2.png')
        </div>
    </div>
    <!-- parte de 15 trechos considerada "pleonasmo" pois ja tem uma parte de destinos mais visitados--!-->
    <div class="container-parceiro">
        <div class="parceiro-img">
            <img src="../media/parceiro.png" alt="Parceiro" height="298px">
        </div>
        <div class="direita-dos-parceiros">
            <div class="agencia">
                <div class="img-agencia">
                    <img src="../media/agencia.png" alt="agencia" style="height: 55px;">
                </div>
                <div class="agencia-texto">
                    <h3 class="agencia-h"> Agência de Viagem</h3>
                    Sistema completo de emissão e venda de passagens rodoviárias<br> para agências de viagens.
                </div>
            </div>
            <div class="ota">
                <div class="img-ota">
                    <img src="../media/otas.png" alt="ota" style="height: 55px;">
                </div>
                <div class="ota-texto">
                    <h3 class="ota-h">OTA´s</h3>
                    Insira nosso banner (buscador de passagens) em seu site e ganhe <br>comissões por cada
                </div>
            </div>
            <div class="saber-mais">
                <button class="btn-Saber">Saiba Mais</button>
            </div>
        </div>

    </div>
    <div class="newsletter">
        <div class="formulario">
            <div class="titulo-newsletter">
                <h3 class="news">Deseja receber e-mails com novidades e descontos exclusivos?</h3>
            </div>
            <div class="formulario-newsletter">
                <form class="newsletter">
                    <div class="icon-pessoa">
                        <img src='../media/icon_pessoa_outline.png' alt="icon pessoa">
                    </div>
                    <div class="label">
                        <input class="input-att" type="text" placeholder="Seu nome"><!--place holder serve como fundo!-->
                    </div>
                    <div class="icon-cartinha">
                        <img src="../media/icon_mail_outline.png" alt="icon mail">
                    </div>
                    <div class="label">
                        <input class="input-att" type="text" placeholder="E-mail">
                    </div>
                </form>
            </div>
            <div class="btn-inscreva">
                <a href="#">
                    <button class="btn-entrar-conta"> Inscreva-se</button>
                </a>
            </div>

        </div>
    </div>

    <div class="about">
        <div class="titulo-escolha-destino1">
            <h4>Viajar de Ônibus é rápido e fácil com a Quero Passagem</h4>
            <p class="textoviajar ">A Quero Passagem é o maior <strong>Portal de Passagens de Ônibus do Brasil</strong>
                - sua Central de
                Passagens Rodoviárias online.<br> Pesquise viações, compare horários, preços e compre passagens
                rodoviárias
                sem sair de casa. <br> São mais de 5 mil destinos em todo o país, conectando cidades como<br> <strong>Belo
                    Horizonte,
                    Curitiba, Brasília, São Paulo, Rio de Janeiro, Salvador, Goiânia </strong>e muito mais.
            </p>
        </div>
        <!-- Estruturação de Cards: se dá por 1 div mãe, dentro 1 div com imagem e um parágrafo!-->
        <div class="cards">
            <div class="cards-singular">
                <img src="../media/cards/card_pagamento.png" alt="pagamento">
                <p class="textoviajar">Escolha a melhor forma de pagamento para você: compre sua passagem de ônibus em
                    até 12x
                    no cartão
                    de crédito ou pague com débito, transferência bancária, boleto ou via Pix.
                </p>
            </div>
            <div class="cards-singular">
                <img src="../media/cards/card_onibus.png" alt="onibus">
                <p class="textoviajar">Viaje com conforto e segurança nas melhores companhias de ônibus do Brasil, como
                    Viação
                    Cometa,
                    1001, Catarinense, Itapemirim, Guanabara e outras 350 viações parceiras.
                </p>
            </div>
            <div class="cards-singular">
                <img src="../media/cards/card_bilhetes.png" alt="bilhetes" style="background-color:lightblue">
                <p class="textoviajar">Na Quero Passagem, você escolhe o horário, o assento e a empresa favorita para
                    viajar.
                    Finalize
                    sua compra de passagem rodoviária online de forma rápida, segura e sem complicação.
                </p>
            </div>
            <div class="cards-singular">
                <img src="../media/cards/card_praia.png" alt="praia">
                <p class="textoviajar">Confiança de quem já colocou mais de 15 milhões de passageiros na estrada. Compre
                    sua
                    passagem de
                    ônibus em menos de 5 minutos e bora viajar tranquilo.
                </p>
            </div>
        </div>
    </div>

    <div class="faq">
        <div class="faq-titulo">
            <h4> Perguntas Frequentes</h4>
        </div>
        <div class="listagem-faq">
            <div class="listagem-item">
                <details class="item-faq">
                    <summary>Quero Passagem é seguro para comprar passagens online?</summary>
                    Sim! Comprar sua passagem pela Quero Passagem é seguro. A plataforma utiliza tecnologia de
                    proteção
                    de dados e pagamentos confiáveis para garantir que suas informações estejam sempre
                    protegidas.
                </details>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Quero Passagem é Confiável?</summary>
                        Sim! A Quero Passagem conecta você a diversas empresas de ônibus em todo o Brasil,
                        permitindo
                        comparar preços, horários e rotas para escolher a melhor opção.
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Como fazer o cancelamento da minha passagem de ônibus?</summary>
                        Basta acessar Minha Conta, localizar sua passagem e seguir as orientações. O pedido deve
                        ser
                        feito antes do horário da viagem e segue as regras da empresa de ônibus.
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Como e onde vou receber a confirmação de compra da minha passagem de ônibus?
                        </summary>
                        Assim que o pagamento for aprovado, você recebe um e-mail com todos os detalhes da sua
                        viagem,
                        como dados da passagem, horário e orientações para o embarque.
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Como alterar a data ou o horário da minha viagem de ônibus?</summary>
                        Basta acessar Minha Conta, encontrar sua passagem e solicitar a mudança. A alteração
                        depende da
                        disponibilidade de novos horários e das regras da empresa de ônibus.
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Como usar o ID Jovem na reserva da passagem de ônibus?</summary>
                        Se você possui o ID Jovem, pode utilizar o benefício em viagens interestaduais. Para a
                        compra, é
                        necessário utilizar o link:
                        <a href="https://queropassagem.com.br/gratuidade.">https://queropassagem.com.br/gratuidade.</a>
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Qual é o Telefone e WhatsApp da QP?</summary>
                        O número de WhatsApp da Quero Passagem é 11 4680-2994.
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Quais são os canais de atendimento da Quero Passagem?</summary>
                        Você pode falar com a equipe de atendimento pelo chat no Minha Conta, e-mail ou
                        <a href="#">WhatsApp da QP.</a>
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Quanto tempo demora para confirmar a passagem de ônibus na Quero Passagem?
                        </summary>
                        Normalmente a confirmação acontece logo após a aprovação do pagamento.
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Quais as regras para viajar com animais de estimação?</summary>
                        As regras variam por empresa e políticas internas delas baseadas no
                        <a href="https://www.planalto.gov.br/ccivil_03/decreto/d2521.htm">Decreto n.º
                            2.521/1998.</a>
                        Em geral, o pet deve estar em caixa de transporte adequada e com a documentação
                        veterinária
                        exigida.
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Quais são os documentos necessários para embarcar no ônibus da rodoviária?
                        </summary>
                        Basta apresentar um documento oficial e físico com foto, como RG, CNH ou Passaporte.
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Quais são os meios de pagamento aceitos na Quero Passagem?</summary>
                        São aceitos cartão de crédito, Pix, Boleto, Transferência Bancária, Carteira Digital e
                        outras
                        opções disponíveis no momento da compra.
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Posso comprar passagens de ônibus para outras pessoas/terceiros?</summary>
                        Sim! Basta preencher os dados do passageiro que irá viajar no momento da compra.
                    </details>
                </div>
                <div class="listagem-item" style>
                    <details class="item-faq">
                        <summary>Qual limite de peso e com quantas bagagens eu posso embarcar na minha viagem de
                            ônibus?
                        </summary>
                        Normalmente é permitido levar até 30 kg no bagageiro e até 5 kg de bagagem de mão, mas
                        as regras
                        podem variar dependendo da empresa de ônibus.
                    </details>
                </div>
            </div>
        </div>
    </div>
    <footer id="footerv1">
        <section id="tops">
            <div class="container-coluna">
                <div class="coluna">
                    <div class="titulo-top-viacoes"> Top Destinos</div>
                    <ul><!-- Lista não ordenada de elementos, serão 6 ao total!-->
                        <li><a class="destinos" href="#">Ônibus Rio de Janeiro</a></li>
                        <li><a href="#" class="destinos">Ônibus São Paulo</a></li>
                        <li><a href="#" class="destinos">Ônibus Brasília</a></li>
                        <li><a href="#" class="destinos">Ônibus Campinas</a></li>
                        <li><a href="#" class="destinos">Ônibus Londrina</a></li>
                        <li><a href="#" class="destinos">+ Destinos</a></li>
                    </ul>
                </div>
                <div class="coluna">
                    <div class="titulo-top-viacoes"> Top Viações</div>
                    <ul><!-- Lista não ordenada de elementos, serão 6 ao total!-->
                        <li><a href="#" class="destinos">Passagens Cometa</a></li>
                        <li><a href="#" class="destinos">Passagens Gotijo</a></li>
                        <li><a href="#" class="destinos">Passagens 1001</a></li>
                        <li><a href="#" class="destinos">Passagens Águia Branca</a></li>
                        <li><a href="#" class="destinos">Passagens Pássaro Marrom</a></li>
                        <li><a href="#" class="destinos">+ Viações</a></li>
                    </ul>
                </div>
                <div class="coluna">
                    <div class="titulo-top-viacoes"> Top Rodoviárias</div>
                    <ul><!-- Lista não ordenada de elementos, serão 6 ao total!-->
                        <li><a href="#" class="destinos">Rodoviária São Paulo - Tietê</a></li>
                        <li><a href="#" class="destinos">Rodoviária Rio de Janeiro - Novo Rio</a></li>
                        <li><a href="#" class="destinos">Rodoviária Belo Horizonte - Gov. Israel Pinheiro (Tergip)</a>
                        </li>
                        <li><a href="#" class="destinos">Rodoviária Curitiba</a></li>
                        <li><a href="#" class="destinos">Rodoviária São Paulo - Barra Funda</a></li>
                        <li><a href="#" class="destinos">+ Rodoviária</a></li>
                    </ul>
                </div>
            </div>
        </section>
        <section id="dados">
            <div class="container-pai">
                <div class="esquerda">
                    <img src="../media/logo_nova_grande.png" alt="logo nova" class="logo-do-footer" style="height: 70px;">
                    <p class="esquerda-texto">Na Quero Passagem sua compra é totalmente segura!</p>
                    <p class="esquerda-texto">Para garantirmos que seus dados estejam sempre protegidos, não armazenamos
                        nenhuma informação
                        do
                        cartão de crédito utilizado, seguindo os protocolos de criptografia e de segurança das
                        principais
                        instituições bancárias do Brasil.
                    </p>
                </div>
                <div class="direita1">
                    <div class="coluna2">
                        <ul>
                            <li><a href="#">Sobre Nós</a></li>
                            <li><a href="#">Termos de Uso </a></li>
                            <li><a href="#">Política de Privacidade </a></li>
                            <li><a href="#">Termos de Uso Lounge VIP </a></li>
                            <li><a href="#">Imprensa</a></li>
                            <li><a href="#">Minha Conta</a></li>
                        </ul>
                    </div>
                </div>
                <div class="direita1">
                    <div class="coluna2">
                        <ul>
                            <li><a href="#">Atendimento Online</a></li>
                            <li><a href="#">Trabalhe Conosco</a></li>
                            <li><a href="#">Gratuidade</a></li>
                            <li><a href="#">Auto Viações</a></li>
                            <li><a href="#">Rodoviárias</a></li>
                            <li><a href="#">Destinos</a></li>
                        </ul>
                    </div>
                </div>
                <div class="direita1">
                    <div class="coluna2">
                        <ul>
                            <li><a href="#">Afiliados</a></li>
                            <li><a href="#">Versão Mobile</a></li>
                            <li><a href="#">Rodomilhas</a></li>
                            <li><a href="#">Viajo Mucho</a></li>
                            <li><a href="#">La terminal Costa Rica</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="container-grupoqp">
                <div class="container-grupoqp2">
                    <div class="titulo-redes">CONHEÇA O GRUPO QP</div>
                    <div class="logos-grupo-qp">
                        <!--PQ colocar a img dentro do href: a imagem toda virará um link acessável!-->
                        <!-- Logo RODON estava muito grande, por isso foi colocado style direto no html para alteração!-->
                        <!-- o target =blank apenas abrirá uma página/guia nova com o destino do href!-->
                        <a href="#" target="_blank">
                            <img style='height:26px' src="../media/Parceiros/rodoviaria-online.svg" alt="rodon-logo">
                        </a>
                        <a href="#">
                            <img src="../media/Parceiros/viajo-mucho.svg" alt="viajomucho-logo">
                        </a>
                        <a href="#">
                            <img src="../media/Parceiros/la-terminal.svg" alt="laterminal-logo">
                        </a>
                    </div>
                </div>
            </div>
            <hr>
        </section>
        <section id="logos-pagamentos-selos">
            <div class="container-maior-grupo-e-seg">
                <div class="formas-de-pagamento">
                    <div class="titulo-formas-de-pagamento">FORMAS DE PAGAMENTO</div>
                    <div class="imagens">
                        <img src="../media/Formas_de_Pagamento/mastercard.svg" alt="mastercard">
                        <img src="../media/Formas_de_Pagamento/visa.svg" alt="visa">
                        <img src="../media/Formas_de_Pagamento/hipercard.svg" alt="hipercard">
                        <img src="../media/Formas_de_Pagamento/american.svg" alt="american">
                        <img src="../media/Formas_de_Pagamento/elo.svg" alt="elo">
                        <img src="../media/Formas_de_Pagamento/pix.svg" alt="pix">
                        <img src="../media/Formas_de_Pagamento/mercado-pago.svg" style="height: 35px" alt="mercado-pago">
                        <img src="../media/Formas_de_Pagamento/boleto.png" alt="boleto">
                        <img src="../media/Formas_de_Pagamento/nupay.svg" alt="nupay">
                    </div>
                </div>
                <div class="segurança">
                    <div class="titulo-seguranca">SEGURANÇA</div>
                    <div class="logos-seguranca">
                        <img src="../media/Seguranca/cadastur.svg" style="height: 35px" alt="Cadastur">
                        <img src="../media/Seguranca/compra-segura.png" style="height: 45px" alt="Compra segura">
                    </div>
                </div>
            </div>
        </section>
        <section id="copyright-endereco-sede">
            <p>Calçada das Margaridas, 163 - Sala 02 - Condomínio Centro Comercial Alphaville, Barueri-SP | CEP:
                06453-038 |
                CNPJ: 18.087.991/0001-57 | saconibus@queropassagem.com.br</p>
            <p>Copyright 2026 © QueroPassagem.com.br</p>
        </section>
    </footer>
</body>
</html>
