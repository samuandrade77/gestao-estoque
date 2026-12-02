const formulario = document.querySelector("form");
const tabela = document.getElementById("lista_fornecedores");

async function listar() {
    const resposta = await requisitar("lista_fornecedores.php");

    if (!resposta.sucesso) {
        mostrarResposta(resposta);
        return;
    }

    tabela.textContent = "";

    resposta.dados.forEach(function (fornecedor) {
        const linha = tabela.insertRow();

        [fornecedor.id_fornecedor, fornecedor.nome, fornecedor.cnpj, fornecedor.endereco, fornecedor.email, fornecedor.telefone].forEach(function (valor) {
            linha.insertCell().textContent = valor;
        });

        const acoes = linha.insertCell();
        acoes.appendChild(criarBotao("Editar", function () { editar(fornecedor); }));
        acoes.appendChild(criarBotao("Excluir", function () { excluir(fornecedor); }));
    });
}

function criarBotao(texto, acao) {
    const botao = document.createElement("button");
    botao.type = "button";
    botao.textContent = texto;
    botao.addEventListener("click", acao);
    return botao;
}

function editar(fornecedor) {
    limparFormulario();
    formulario.elements["id_fornecedor"].value = fornecedor.id_fornecedor;
    formulario.elements["nome_fornecedor"].value = fornecedor.nome;
    formulario.elements["cnpj_fornecedor"].value = fornecedor.cnpj;
    formulario.elements["endereco_fornecedor"].value = fornecedor.endereco;
    formulario.elements["email_fornecedor"].value = fornecedor.email;
    formulario.elements["telefone_fornecedor"].value = fornecedor.telefone;
}

async function excluir(fornecedor) {
    if (!confirm("Excluir o fornecedor " + fornecedor.nome + "?")) {
        return;
    }

    const campos = new FormData();
    campos.append("id_fornecedor", fornecedor.id_fornecedor);

    mostrarResposta(await requisitar("exclui_fornecedor.php", { method: "POST", body: campos }));
    limparFormulario();
    listar();
}

function limparFormulario() {
    formulario.reset();
    formulario.elements["id_fornecedor"].value = "";
}

document.getElementById("limpar").addEventListener("click", limparFormulario);

formulario.addEventListener("enviado", function () {
    limparFormulario();
    listar();
});

listar();
