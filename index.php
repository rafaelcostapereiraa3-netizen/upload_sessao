<?php
session_start();

$mensagem = "";
$tipo_mensagem = "";
$imagem_enviada = "";
$diretorio = "uploads/";

if (!isset($_SESSION['visitas'])) {
    $_SESSION['visitas'] = 0;
}
$_SESSION['visitas']++;

if (!isset($_SESSION['carrinho'])) {
    $_SESSION["carrinho"] = [
        1 => [
            'nome' => 'Mouse Gamer',
            'preco' => '150.00',
            'qtd' => 2
        ],
        5 => [
            'nome' => 'Teclado Gamer',
            'preco' => 350.00,
            'qtd' => 1
        ]
    ];
}
if (!is_dir($diretorio)) {
    mkdir($diretorio, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['acao'])) {
    switch ($_POST['acao']) {
        case 'login':
            $nome = trim($_POST['nome'] ?? '');
            if ($nome === '') {
                $mensagem = "Informe seu nome para entrar";
                $tipo_mensagem = "erro";
            } else {
                $_SESSION['usuario'] = $nome;
                $_SESSION['logado'] = true;

                setcookie("usuario", $nome, time() + 3600, '/');
                $mensagem = "Bem-vindo(a)," . htmlspecialchars($nome) . "! Sessão e cookie criados.";
                $tipo_mensagem = "sucesso";
            }
            break;
        case 'logout':
            unset($_SESSION['usuario'], $_SESSION['logado']);
            setcookie("usuario", "", time() - 36000, '/');
            $mensagem = "Você saiu. A sessão foi encerrada e o cookie removido.";
            $tipo_mensagem = "sucesso";
            break;

        case 'adicionar':
            $nome_prod = trim($_POST['nome_prod'] ?? '');
            $preco_prod = (float) str_replace(',', '.', $_POST['preco_prod'] ?? '0');
            $qtd_prod = max(1, (int)($_POST['qtd_prod'] ?? 1));

            if ($nome_prod === '' || $preco_prod <= 0) {
                $mensagem = "Preencha nome e preço válidos para a adicionar ao carrinho.";
                $tipo_mensagem = "erro";
            } else {
                $id = time() . rand(100, 999);
                $_SESSION['carrinho'][$id] = [
                    'nome' => $nome_prod,
                    'preco' => $preco_prod,
                    'qtd' => $qtd_prod
                ];
                $mensagem = "Produto adicionado ao carrinho.";
                $tipo_mensagem = "sucesso";
            }
            break;

        case 'remover':
            $id = $_POST['id'] ?? '';
            if (isset($_SESSION['carrinho'])) {
                $nome_removido = $_SESSION['carrinho'][$id]['nome'];
                unset($_SESSION['carrinho'][$id]);
                $mensagem = "Removido: " . htmlspecialchars($nome_removido);
                $tipo_mensagem = "sucesso";
            }
            break;

        case 'limpar':
            $_SESSION['carrinho'] = [];
            $mensagem = "Carrinho esvaziado.";
            $tipo_mensagem = "sucesso";
            break;


        case 'upload':
            if (!isset($_FILES['imagem']) || $_FILES['imagem']['error'] === UPLOAD_ERR_NO_FILE) {
                $mensagem = "Nenhum arquivo foi selecionado.";
                $tipo_mensagem = "erro";
            } elseif ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
                $mensagem = "Erro no upload! Código: " . $_FILES['imagem']['error'];
                $tipo_mensagem = 'erro';
            } elseif ($_FILES['imagem']['size'] > 2000000) {
                $mensagem = "Arquivo muito grande! Máximo permitido: 2 MB";
                $tipo_mensagem = "erro";
            } else {
                $permitidos = ['image/jpeg', 'image/png'];

                if (!in_array($_FILES['imagem']['type'], $permitidos)) {
                    $mensagem = "Tipo não permitido! Use apenas JPG ou PNG.";
                    $tipo_mensagem = 'erro';
                } else {
                    $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
                    $nome_seguro = uniqid('img_', true) . '.' . strtolower($extensao);
                    $arquivo_final = $diretorio . $nome_seguro;

                    if (move_uploaded_file($_FILES['imagem']['tmp_name'], $arquivo_final)) {
                        $_SESSION['ultima_imagem'] = $arquivo_final;
                        $imagem_enviada = $arquivo_final;
                        $mensagem = "Arquivo salvo com sucesso em " . htmlspecialchars($arquivo_final);
                        $tipo_imagem = "sucesso";
                    } else {
                        $mensagem = "Erro ao salvar o arquivo.";
                        $tipo_imagem = "erro";
                    }
                }
            }
            break;
    }
}

$usuario_cookie = $_cookie['usuario'] ?? null;
$total_carrinho = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total_carrinho += $item['preco'] * $item['qtd'];
    //$total_carrinho = $total_carrinho + $item['preco'] * $item['qtd';]
}

$logado = !empty($_SESSION['logado']);
$nome_sessao = $_SESSION['usuario'] ?? null;
$ultima_imagem_sessao = $_SESSION['ultima-imagem'] ?? null;

if (!$imagem_enviada && $ultima_imagem_sessao && file_exists($ultima_imagem_sessao)) {
    $imagem_enviada = $ultima_imagem_sessao;
}
?>
















<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade — Upload, Sessões e Cookies</title>
    <style>
        /* Início dos estilos CSS internos */
        /* Reset global: padding/border entram na largura; remove margens/paddings padrão */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, sans-serif;
            /* Fonte padrão do sistema operacional */
            background: #f0f4f8;
            /* Fundo cinza-azulado claro */
            color: #1a202c;
            /* Cor do texto principal */
            padding: 2rem;
            /* Espaçamento interno nas bordas da página */
            line-height: 1.6;
            /* Altura da linha para leitura confortável */
        }

        .container {
            max-width: 820px;
            margin: 0 auto;
        }

        /* Centraliza conteúdo com largura máxima */
        h1 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        /* Estilo do título principal */
        .subtitulo {
            color: #4a5568;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        /* Texto secundário */
        .secao-titulo {
            font-size: 1.1rem;
            color: #2d3748;
            margin: 2rem 0 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #3182ce;
            /* Linha azul separando Parte 1 e Parte 2 */
        }

        .secao-titulo:first-of-type {
            margin-top: 0;
        }

        /* Primeira seção sem margem superior extra */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            /* Duas colunas de largura igual */
            gap: 1.25rem;
        }

        @media (max-width: 640px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }

            /* Em telas pequenas, vira uma coluna */
        }

        .card {
            background: #fff;
            /* Fundo branco do cartão */
            border-radius: 10px;
            /* Cantos arredondados */
            padding: 1.5rem;
            margin-bottom: 1.25rem;
            /* Espaço entre cartões */
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
            /* Sombra suave */
        }

        .card h2 {
            font-size: 1rem;
            margin-bottom: 0.75rem;
            color: #2d3748;
        }

        .card h3 {
            font-size: 0.9rem;
            margin: 1rem 0 0.5rem;
            color: #4a5568;
        }

        ol,
        ul {
            padding-left: 1.25rem;
        }

        li {
            margin-bottom: 0.35rem;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        /* Formulário em coluna */
        .form-row {
            display: flex;
            flex-wrap: wrap;
            /* Quebra linha em telas estreitas */
            gap: 0.75rem;
            align-items: flex-end;
            /* Alinha botão com a base dos inputs */
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            flex: 1;
            min-width: 120px;
        }

        .form-group label {
            font-size: 0.85rem;
            color: #4a5568;
            font-weight: 500;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            padding: 0.5rem 0.75rem;
            border: 1px solid #cbd5e0;
            border-radius: 8px;
            font-size: 0.95rem;
        }

        input[type="file"] {
            border: 2px dashed #cbd5e0;
            /* Borda tracejada no campo de arquivo */
            background: #f7fafc;
        }

        input:focus {
            outline: none;
            border-color: #3182ce;
            box-shadow: 0 0 0 3px rgba(49, 130, 206, .2);
        }

        button,
        .btn {
            background: #3182ce;
            /* Botão azul padrão */
            color: #fff;
            border: none;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
            cursor: pointer;
            align-self: flex-start;
        }

        button:hover,
        .btn:hover {
            background: #2b6cb0;
        }

        .btn-danger {
            background: #e53e3e;
        }

        /* Botão vermelho (Sair, Remover) */
        .btn-danger:hover {
            background: #c53030;
        }

        .btn-outline {
            background: transparent;
            color: #3182ce;
            border: 1px solid #3182ce;
            /* Botão com borda, sem preenchimento */
        }

        .btn-outline:hover {
            background: #ebf8ff;
        }

        .btn-sm {
            padding: 0.35rem 0.65rem;
            font-size: 0.8rem;
        }

        /* Botão menor na tabela */
        .alerta {
            padding: 0.85rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-weight: 500;
            /* Estilo base das mensagens de feedback */
        }

        .sucesso {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }

        /* Alerta verde */
        .erro {
            background: #fed7d7;
            color: #742a2a;
            border: 1px solid #feb2b2;
        }

        /* Alerta vermelho */
        code {
            background: #edf2f7;
            padding: 0.15rem 0.4rem;
            border-radius: 4px;
            font-size: 0.85rem;
            /* Estilo para trechos de código inline */
        }

        .exemplo {
            background: #1a202c;
            /* Fundo escuro do bloco de exemplo */
            color: #e2e8f0;
            padding: 1rem;
            border-radius: 8px;
            font-size: 0.8rem;
            overflow-x: auto;
            /* Scroll horizontal se o código for longo */
            margin-top: 0.5rem;
        }

        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            /* Formato de pílula */
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-ok {
            background: #c6f6d5;
            color: #22543d;
        }

        /* Status positivo (Logado, Ativo) */
        .badge-off {
            background: #fed7d7;
            color: #742a2a;
        }

        /* Status negativo (Não logado) */
        .badge-info {
            background: #bee3f8;
            color: #2a4365;
        }

        /* Informação (contador de visitas) */
        .status-box {
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 0.75rem;
        }

        .status-box p {
            margin-bottom: 0.4rem;
            font-size: 0.9rem;
        }

        .status-box p:last-child {
            margin-bottom: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            /* Bordas das células se fundem */
            font-size: 0.9rem;
            margin-top: 0.75rem;
        }

        th,
        td {
            text-align: left;
            padding: 0.6rem 0.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            color: #4a5568;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .total-row td {
            font-weight: 700;
            border-bottom: none;
            padding-top: 0.85rem;
        }

        /* Linha do total */
        .vazio {
            color: #718096;
            font-style: italic;
            font-size: 0.9rem;
            padding: 0.5rem 0;
        }

        .acoes-inline {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-top: 0.75rem;
        }

        .preview-imagem {
            margin-top: 1rem;
            padding: 0.75rem;
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            text-align: center;
        }

        .preview-imagem img {
            max-width: 100%;
            max-height: 400px;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .1);
        }

        .preview-imagem p {
            margin-top: 0.75rem;
            font-size: 0.85rem;
            color: #4a5568;
        }

        /* Fim dos estilos CSS */
    </style>
</head>

<body>
    <div class="container">
        <h1>Atividade Prática — Upload, Sessões e Cookies</h1>
        <p class="subtitulo">
            Duas práticas em uma página: gerenciar estado com sessão/cookie e enviar arquivos com PHP.
            <!-- A tag curta de echo imprime o contador; (int) força número inteiro no badge -->
            <span class="badge badge-info">Visita #<?= (int) $_SESSION['visitas'] ?></span>
        </p>


        <?php if ($mensagem): ?>
            <!-- Só exibe o alerta se $mensagem não estiver vazia -->
            <!-- A classe CSS vem de $tipo_mensagem: "sucesso" ou "erro" -->
            <div class="alerta <?= $tipo_mensagem ?>">
                <?= $mensagem ?>
            </div>
        <?php endif; ?>


        <!-- ═══════════════════════════════════════════ -->
        <!-- PARTE 1 — SESSÕES E COOKIES                 -->
        <!-- ═══════════════════════════════════════════ -->
        <h2 class="secao-titulo">Parte 1 — Sessões e Cookies</h2>


        <div class="grid-2">
            <div class="card">
                <h2>Login simulado (sessão + cookie)</h2>
                <p style="font-size:0.9rem; margin-bottom:0.75rem;">
                    A <strong>sessão</strong> fica no servidor; o <strong>cookie</strong> é enviado ao navegador.
                </p>


                <div class="status-box">
                    <p>
                        Sessão:
                        <?php if ($logado): ?>
                            <!-- $logado veio de !empty($_SESSION['logado']) no PHP do topo -->
                            <span class="badge badge-ok">Logado</span>
                            <!-- htmlspecialchars() evita XSS ao exibir o nome do usuário -->
                            <code><?= htmlspecialchars($nome_sessao) ?></code>
                        <?php else: ?>
                            <span class="badge badge-off">Não logado</span>
                        <?php endif; ?>
                    </p>
                    <p>
                        Cookie <code>usuario</code>:
                        <?php if ($usuario_cookie): ?>
                            <!-- $usuario_cookie veio de $_COOKIE['usuario'] ?? null -->
                            <span class="badge badge-ok">Ativo</span>
                            <code><?= htmlspecialchars($usuario_cookie) ?></code>
                        <?php else: ?>
                            <span class="badge badge-off">Ausente</span>
                        <?php endif; ?>
                    </p>
                </div>


                <?php if (!$logado): ?>
                    <!-- method="POST" envia dados no corpo da requisição (necessário para acao=login) -->
                    <form method="POST" style="margin-top:1rem;">
                        <!-- Campo oculto: diz ao PHP qual case do switch executar -->
                        <input type="hidden" name="acao" value="login">
                        <div class="form-group">
                            <label for="nome">Seu nome</label>
                            <!-- name="nome" = chave usada em $_POST['nome'] no case 'login' -->
                            <input type="text" id="nome" name="nome" placeholder="Ex: João Silva" required>
                        </div>
                        <button type="submit">Entrar (criar sessão + cookie)</button>
                    </form>
                <?php else: ?>
                    <form method="POST" style="margin-top:1rem;">
                        <input type="hidden" name="acao" value="logout">
                        <button type="submit" class="btn-danger">Sair (destruir sessão + cookie)</button>
                    </form>
                <?php endif; ?>
            </div>


            <div class="card">
                <h2>Como funciona no PHP</h2>
                <!-- Bloco estático de exemplo (texto puro, não executa) -->
                <pre class="exemplo">// No topo de todos os arquivos:
session_start();


// Grava na sessão (servidor)
$_SESSION['usuario'] = "João Silva";
$_SESSION['logado'] = true;


// Cria cookie (navegador, 1 hora)
setcookie("usuario", "João", time() + 3600);


// Lê o cookie na próxima requisição
echo $_COOKIE['usuario'];</pre>
            </div>
        </div>


        <div class="card">
            <h2>Carrinho na sessão (<code>$_SESSION['carrinho']</code>)</h2>
            <p style="font-size:0.9rem; margin-bottom:0.5rem;">
                Dados temporários como um carrinho ficam na sessão — somem quando a sessão expira ou você limpa.
            </p>


            <?php if (empty($_SESSION['carrinho'])): ?>
                <!-- empty() retorna true se o array estiver vazio -->
                <p class="vazio">Carrinho vazio. Adicione um produto abaixo.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Preço</th>
                            <th>Qtd</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['carrinho'] as $id => $item): ?>
                            <!-- $id = chave do array (1, 5, etc.); $item = array com nome, preco, qtd -->
                            <?php $subtotal = $item['preco'] * $item['qtd']; ?>
                            <tr>
                                <td><?= htmlspecialchars($item['nome']) ?></td>
                                <!-- number_format(valor, decimais, separador decimal, separador milhar) -->
                                <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                                <td><?= (int) $item['qtd'] ?></td>
                                <td>R$ <?= number_format($subtotal, 2, ',', '.') ?></td>
                                <td>
                                    <!-- Formulário inline por linha: envia acao=remover e o id do produto -->
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="acao" value="remover">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id) ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Remover</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="total-row">
                            <td colspan="3">Total</td>
                            <!-- $total_carrinho foi calculado no PHP do topo com foreach -->
                            <td colspan="2">R$ <?= number_format($total_carrinho, 2, ',', '.') ?></td>
                        </tr>
                    </tbody>
                </table>
            <?php endif; ?>


            <h3>Adicionar produto</h3>
            <form method="POST">
                <input type="hidden" name="acao" value="adicionar">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nome_prod">Nome</label>
                        <input type="text" id="nome_prod" name="nome_prod" placeholder="Ex: Headset USB" required>
                    </div>
                    <div class="form-group" style="max-width:120px;">
                        <label for="preco_prod">Preço (R$)</label>
                        <input type="text" id="preco_prod" name="preco_prod" placeholder="99,90" required>
                    </div>
                    <div class="form-group" style="max-width:80px;">
                        <label for="qtd_prod">Qtd</label>
                        <input type="number" id="qtd_prod" name="qtd_prod" value="1" min="1">
                    </div>
                    <button type="submit">Adicionar</button>
                </div>
            </form>


            <?php if (!empty($_SESSION['carrinho'])): ?>
                <div class="acoes-inline">
                    <form method="POST">
                        <input type="hidden" name="acao" value="limpar">
                        <button type="submit" class="btn-outline">Esvaziar carrinho</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>


        <div class="card">
            <h2>Sessão vs Cookie</h2>
            <ol>
                <li><strong>Sessão</strong> — dados no servidor; identificada por um ID enviado via cookie (<code>PHPSESSID</code>). Ideal para carrinho, login, dados sensíveis.</li>
                <li><strong>Cookie</strong> — arquivo pequeno no navegador. Ideal para preferências, "lembrar nome", idioma.</li>
                <li><code>session_start()</code> e <code>setcookie()</code> devem ser chamados <strong>antes</strong> de qualquer HTML.</li>
            </ol>
        </div>


        <!-- ═══════════════════════════════════════════ -->
        <!-- PARTE 2 — UPLOAD DE IMAGENS                 -->
        <!-- ═══════════════════════════════════════════ -->
        <h2 class="secao-titulo">Parte 2 — Upload de Imagens</h2>


        <?php if ($imagem_enviada): ?>
            <!-- Só exibe preview se $imagem_enviada tiver caminho (upload atual ou da sessão) -->
            <div class="card">
                <h2>Imagem enviada</h2>
                <div class="preview-imagem">
                    <!-- htmlspecialchars() no src evita injeção de código na URL da imagem -->
                    <img src="<?= htmlspecialchars($imagem_enviada) ?>" alt="Imagem enviada">
                    <!-- basename() retorna só o nome do arquivo, sem a pasta -->
                    <p>Arquivo: <code><?= htmlspecialchars(basename($imagem_enviada)) ?></code></p>
                    <?php if ($ultima_imagem_sessao === $imagem_enviada): ?>
                        <p style="margin-top:0.5rem;">Caminho guardado em <code>$_SESSION['ultima_imagem']</code> — persiste enquanto a sessão existir.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>


        <div class="card">
            <h2>Formulário de envio</h2>
            <p style="font-size:0.9rem; margin-bottom:0.75rem;">
                O formulário precisa de <code>method="POST"</code>, <code>enctype="multipart/form-data"</code> e o campo <code>type="file"</code>.
            </p>
            <!-- enctype="multipart/form-data" = codificação obrigatória para upload de arquivos -->
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="acao" value="upload">
                <!-- name="imagem" = chave usada em $_FILES['imagem'] no case 'upload' -->
                <!-- accept filtra no seletor: só JPG e PNG -->
                <input type="file" name="imagem" accept="image/jpeg,image/png" required>
                <button type="submit">Enviar imagem</button>
            </form>
        </div>


        <div class="card">
            <h2>Entenda o array <code>$_FILES</code></h2>
            <pre class="exemplo">$_FILES['imagem'] = [
    'name'     => 'foto.jpg',        // nome original do arquivo
    'type'     => 'image/jpeg',      // tipo MIME informado pelo navegador
    'tmp_name' => '/tmp/phpYzd72',   // caminho temporário do PHP
    'error'    => 0,                 // 0 = sem erro (UPLOAD_ERR_OK)
    'size'     => 15420              // tamanho em bytes
];</pre>
        </div>


        <div class="card">
            <h2>Validações implementadas no upload</h2>
            <ol>
                <li>Verificar se houve erro no upload (<code>UPLOAD_ERR_OK</code>)</li>
                <li>Limitar tamanho a 2 MB (<code>size &gt; 2000000</code>)</li>
                <li>Permitir apenas JPG e PNG (<code>image/jpeg</code>, <code>image/png</code>)</li>
                <li>Salvar com nome único usando <code>uniqid()</code></li>
                <li>Mover com <code>move_uploaded_file()</code> para a pasta <code>uploads/</code></li>
                <li>Guardar o caminho em <code>$_SESSION['ultima_imagem']</code> após sucesso</li>
            </ol>
        </div>


        <!-- DESAFIOS: exercícios opcionais para praticar depois -->
        <div class="card">
            <h2>Desafios extras (para você praticar)</h2>
            <ul>
                <li>Alterar a quantidade de um item no carrinho em vez de só remover.</li>
                <li>Guardar o tema (claro/escuro) em um cookie que dura 30 dias.</li>
                <li>Listar todas as imagens já salvas na pasta <code>uploads/</code>.</li>
                <li>Usar <code>finfo_file()</code> para validar o tipo real do arquivo (mais seguro que <code>type</code>).</li>
                <li>Criar um botão para excluir imagens enviadas.</li>
            </ul>
        </div>
    </div>
</body>

</html>