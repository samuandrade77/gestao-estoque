const formulario = document.querySelector("form");
const tabela = document.getElementById("lista_clientes");

async function listar() {
    const resposta = await requisitar("lista_clientes.php");

    if (!resposta.sucesso) {
        mostrarResposta(resposta);
        return;
    }

    tabela.textContent = "";

    resposta.dados.forEach(function (cliente) {
        const linha = tabela.insertRow();

        [cliente.id_cliente, cliente.nome, cliente.telefone, cliente.email, cliente.endereco].forEach(function (valor) {
            linha.insertCell().textContent = valor;
        });

        const acoes = linha.insertCell();
        acoes.appendChild(criarBotao("Editar", function () { editar(cliente); }));
        acoes.appendChild(criarBotao("Excluir", function () { excluir(cliente); }));
    });
}

function criarBotao(texto, acao) {
    const botao = document.createElement("button");
    botao.type = "button";
    botao.textContent = texto;
    botao.addEventListener("click", acao);
    return botao;
}

function editar(cliente) {
    limparFormulario();
    formulario.elements["id_cliente"].value = cliente.id_cliente;
    formulario.elements["nome_cliente"].value = cliente.nome;
    formulario.elements["telefone_cliente"].value = cliente.telefone;
    formulario.elements["email_cliente"].value = cliente.email;
    formulario.elements["confirmar_email"].value = cliente.email;
    formulario.elements["endereco_cliente"].value = cliente.endereco;
}

async function excluir(cliente) {
    if (!confirm("Excluir o cliente " + cliente.nome + "?")) {
        return;
    }

    const campos = new FormData();
    campos.append("id_cliente", cliente.id_cliente);

    mostrarResposta(await requisitar("exclui_cliente.php", { method: "POST", body: campos }));
    limparFormulario();
    listar();
}

function limparFormulario() {
    formulario.reset();
    formulario.elements["id_cliente"].value = "";
}

document.getElementById("limpar").addEventListener("click", limparFormulario);

formulario.addEventListener("enviado", function () {
    limparFormulario();
    listar();
});

listar();
