const formulario = document.querySelector("form");
const tabela = document.getElementById("lista_pedidos");
const itens = document.getElementById("itens");
const modeloItem = itens.querySelector(".item").cloneNode(true);

function adicionarItem(item) {
    const novo = modeloItem.cloneNode(true);

    if (item) {
        novo.querySelector("[name='id_produto[]']").value = item.id_produto;
        novo.querySelector("[name='quantidade[]']").value = item.quantidade_solicitada;
        novo.querySelector("[name='preco_unitario[]']").value = item.preco_unitario;
    }

    itens.appendChild(novo);
}

itens.addEventListener("click", function (evento) {
    if (evento.target.classList.contains("remover") && itens.querySelectorAll(".item").length > 1) {
        evento.target.parentElement.remove();
    }
});

document.getElementById("adicionar").addEventListener("click", function () {
    adicionarItem();
});

async function listar() {
    const resposta = await requisitar("lista_pedidos.php");

    if (!resposta.sucesso) {
        mostrarResposta(resposta);
        return;
    }

    tabela.textContent = "";

    resposta.dados.forEach(function (pedido) {
        const linha = tabela.insertRow();

        [pedido.id_pedido, pedido.cliente, pedido.data, pedido.situacao].forEach(function (valor) {
            linha.insertCell().textContent = valor;
        });

        const produtos = linha.insertCell();
        pedido.itens.forEach(function (item) {
            const texto = document.createElement("div");
            texto.textContent = item.id_produto + " - " + item.nome + ": " + item.quantidade_solicitada +
                " x R$ " + item.preco_unitario + " (separado: " + item.quantidade_separada + ")";
            produtos.appendChild(texto);
        });

        linha.insertCell().textContent = "R$ " + pedido.total;

        const acoes = linha.insertCell();
        acoes.appendChild(criarBotao("Editar", function () { editar(pedido); }));
        acoes.appendChild(criarBotao("Excluir", function () { excluir(pedido); }));
    });
}

function criarBotao(texto, acao) {
    const botao = document.createElement("button");
    botao.type = "button";
    botao.textContent = texto;
    botao.addEventListener("click", acao);
    return botao;
}

function editar(pedido) {
    limparFormulario();
    formulario.elements["id_pedido"].value = pedido.id_pedido;
    formulario.elements["id_cliente"].value = pedido.id_cliente;
    formulario.elements["data_pedido"].value = pedido.data_pedido;
    itens.textContent = "";
    pedido.itens.forEach(adicionarItem);
}

async function excluir(pedido) {
    if (!confirm("Excluir o pedido " + pedido.id_pedido + "?")) {
        return;
    }

    const campos = new FormData();
    campos.append("id_pedido", pedido.id_pedido);

    mostrarResposta(await requisitar("exclui_pedido.php", { method: "POST", body: campos }));
    limparFormulario();
    listar();
}

function limparFormulario() {
    formulario.reset();
    formulario.elements["id_pedido"].value = "";
    itens.textContent = "";
    adicionarItem();
}

document.getElementById("limpar").addEventListener("click", limparFormulario);

formulario.addEventListener("enviado", function () {
    limparFormulario();
    listar();
});

listar();
