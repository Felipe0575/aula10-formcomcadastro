function validar () {
    let nome = document.querySelector("input[name='nome']");
    let senha = document.querySelector("input[name='senha']");

    if (nome.value.trim() === "" || senha.value.trim() === "") {
        alert("Preencha todos os campos!");
        return false;
    }

    return true;

}