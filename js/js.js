//home
    function botao(){
        var b = document.querySelector(".menu");
        var b2 = document.querySelector(".menu2");

        if(b.style.display === "flex"){
            b.style.display="none";
            b2.style.display="flex";
        }else{
            b.style.display="flex";
            b2.style.display="none";
        }
    }

    function updateDisplay() {
        var b = document.querySelector(".menu");
        var b2 = document.querySelector(".menu2");
        
        if (window.innerWidth < 1000) {
            b.style.display = "none";
            b2.style.display = "flex";
        } else {
            b.style.display = "flex";
            b2.style.display = "none";
        }
    }

    window.addEventListener("resize", updateDisplay);

    function checkScrollPosition() {
        const myDiv = document.querySelector('.goup');
        const scrollPosition = window.scrollY;

        if (scrollPosition > 95) {
            myDiv.style.display = 'flex';
        } else {
            myDiv.style.display = 'none';
        }
    }

    window.addEventListener('load', checkScrollPosition);
    window.addEventListener('scroll', checkScrollPosition);

//detalhesequipatreinador
    function mostrarsubs(){
        const divsub = document.querySelector(".divsubstituicao");

        if(divsub.style.display === "flex"){
            divsub.style.display = "none";
        }else{
            divsub.style.display = "flex";
        }

        const divtroc = document.querySelector(".divtrocarposicao");
        if(divtroc.style.display === "flex"){
            divtroc.style.display = "none";
        }
    }

    function mostrartroc(){
        const divtroc = document.querySelector(".divtrocarposicao");

        if(divtroc.style.display === "flex"){
            divtroc.style.display = "none";
        }else{
            divtroc.style.display = "flex";
        }

        const divsub = document.querySelector(".divsubstituicao");
        if(divsub.style.display === "flex"){
            divsub.style.display = "none";
        }
    }

    function onchangesuplente(){
        const imgsubs = document.getElementById("imagemsubs");
        const select = document.getElementById("sup");
        if(select.value != "null"){
            const info1 = select.options[select.selectedIndex].getAttribute('data-info1');
            imgsubs.src = info1;
        }else{
            imgsubs.src = '../img/noprofile.svg';
        }
    }

    function onchangetitular(){
        const imgtit = document.getElementById("imagemtit");
        const select = document.getElementById("tit");
        if(select.value != "null"){
            const info1 = select.options[select.selectedIndex].getAttribute('data-info1');
            imgtit.src = info1;
        }else{
            imgtit.src = '../img/noprofile.svg';
        }
    }

    function onchangetrocar(){
        const imgtro = document.getElementById("imagemtroc");
        const select = document.getElementById("tro");
        const span = document.getElementById("spanposition");
        if(select.value != "null"){
            const info1 = select.options[select.selectedIndex].getAttribute('data-info1');
            imgtro.src = info1;
            const info2 = select.options[select.selectedIndex].getAttribute('data-info2');
            span.innerHTML = info2;
        }else{
            imgtro.src = '../img/noprofile.svg';
            span.innerHTML = 'Posição';
        }
    }

//administracao
    function editarDado(elemento) {
        elemento.disabled = false;
        elemento.focus();
    }

    function ativardel(elemento) {
        elemento.disabled = false;
        alert("Botão Eliminar Ativo");
        elemento.style.color="var(--amarelo)";
    }