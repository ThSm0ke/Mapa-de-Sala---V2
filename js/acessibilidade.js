// =========================================
// ACESSIBILIDADE GLOBAL
// =========================================

if (localStorage.getItem("fonteGrande") === "true") {

    document.body.classList.add(
        "fonte-grande"
    );
}

if (localStorage.getItem("altoContraste") === "true") {

    document.body.classList.add(
        "alto-contraste"
    );
}

if (localStorage.getItem("reduzirAnimacoes") === "true") {

    document.body.classList.add(
        "reduzir-animacoes"
    );
}