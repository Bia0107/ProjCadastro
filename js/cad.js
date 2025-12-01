document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("formCad");
    const btnCadastrar = document.getElementById("btn-cad");

    btnCadastrar.addEventListener("click", () => {
        if (validaFormulario()) {
            form.submit();   // envia o formulário se tudo estiver válido
        }
    });
});

function validaFormulario() {
    const nome = document.getElementById("nomecad").value.trim();
    const nasc = document.getElementById("nasc").value;
    const genero = document.querySelector("input[name='genero']:checked");
    const estCivil = document.getElementById("est-civil").value;

    // Validando nome
    if (nome === "") {
        alert("Obrigatório informar o nome!");
        return false;
    }

    // Validando nas
    if (nasc === "") {
        alert("Obrigatório informar a data de nascimento!");
        return false;
    }

    // Validando Gênero
    if (!genero) {
        alert("Obrigatório informar seu gênero!");
        return false;
    }

    // Validando Estado Civil
    if (estCivil === "") {
        alert("Obrigatório informar seu estado civil!");
        return false;
    }

    return true; 
}
