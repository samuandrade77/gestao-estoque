const formulario = document.querySelector("form");
const tabela = document.getElementById("lista_produtos");

async function listar() {
    const resposta = await requisitar("lista_produtos.php");

    if (!resposta.sucesso) {
        mostrarResposta(resposta);
        return;
    }

    tabela.textContent = "";

    resposta.dados.forEach(function (produto) {
        const linha = tabela.insertRow();

        [produto.id_produto, produto.nome, produto.descricao, produto.preco, produto.quantidade_estoque, produto.fornecedor].forEach(function (valor) {
            linha.insertCell().textContent = valor;
        });

        const acoes = linha.insertCell();
        acoes.appendChild(criarBotao("Editar", function () { editar(produto); }));
        acoes.appendChild(criarBotao("Excluir", function () { excluir(produto); }));
    });
}

function criarBotao(texto, acao) {
    const botao = document.createElement("button");
    botao.type = "button";
    botao.textContent = texto;
    botao.addEventListener("click", acao);
    return botao;
}

function editar(produto) {
    limparFormulario();
    formulario.elements["id_produto"].value = produto.id_produto;
    formulario.elements["nome"].value = produto.nome;
    formulario.elements["descricao"].value = produto.descricao;
    formulario.elements["preco"].value = produto.preco;
    formulario.elements["quantidade_estoque"].value = produto.quantidade_estoque;
    formulario.elements["id_fornecedor"].value = produto.id_fornecedor;
}

async function excluir(produto) {
    if (!confirm("Excluir o produto " + produto.nome + "?")) {
        return;
    }

    const campos = new FormData();
    campos.append("id_produto", produto.id_produto);

    mostrarResposta(await requisitar("exclui_produto.php", { method: "POST", body: campos }));
    limparFormulario();
    listar();
}

function limparFormulario() {
    formulario.reset();
    formulario.elements["id_produto"].value = "";
}

document.getElementById("limpar").addEventListener("click", limparFormulario);

formulario.addEventListener("enviado", function () {
    limparFormulario();
    listar();
});

listar();
