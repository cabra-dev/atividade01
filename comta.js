// Função chamada ao clicar no botão "Calcular Total"
function calcularTotal() {

    // Seleciona todos os checkboxes que têm a classe "item"
    let itens = document.querySelectorAll(".item");

    // Variável que vai somar os valores
    let total = 0;

    // Para cada checkbox encontrado...
    itens.forEach(function (item) {

        // Verifica se o checkbox está marcado
        if (item.checked) {

            // Soma o valor do checkbox ao total
            total += Number(item.value);
        }
    });

    // Mostra o total dentro do <span id="resultado">
    document.getElementById("resultado").innerText = total.toFixed(2);
}