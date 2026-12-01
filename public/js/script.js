// ziggy - scripts da loja e do painel

document.addEventListener('DOMContentLoaded', function () {

    // ---------- confirmar antes de excluir ----------
    document.querySelectorAll('.js-excluir').forEach(function (link) {
        link.addEventListener('click', function (ev) {
            var msg = link.dataset.msg || 'Tem certeza que deseja excluir?';
            if (!confirm(msg)) {
                ev.preventDefault();
            }
        });
    });

    // ---------- validacao dos formularios ----------
    // campos usam data-obrigatorio, data-min, data-tipo e data-igual
    document.querySelectorAll('form.js-validar').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            var valido = true;

            // limpa os erros da tentativa anterior
            form.querySelectorAll('.msg-campo').forEach(function (m) { m.remove(); });
            form.querySelectorAll('.invalido').forEach(function (c) { c.classList.remove('invalido'); });

            form.querySelectorAll('input, select, textarea').forEach(function (campo) {
                var erro = validarCampo(campo, form);
                if (erro) {
                    valido = false;
                    campo.classList.add('invalido');
                    var span = document.createElement('span');
                    span.className = 'msg-campo';
                    span.textContent = erro;
                    campo.insertAdjacentElement('afterend', span);
                }
            });

            if (!valido) {
                ev.preventDefault();
                var primeiro = form.querySelector('.invalido');
                if (primeiro) primeiro.focus();
            }
        });
    });

    // ---------- mascaras ----------
    document.querySelectorAll('.mascara-telefone').forEach(function (campo) {
        campo.addEventListener('input', function () {
            var n = campo.value.replace(/\D/g, '').substring(0, 11);
            if (n.length > 10) {
                campo.value = '(' + n.substring(0, 2) + ') ' + n.substring(2, 7) + '-' + n.substring(7);
            } else if (n.length > 6) {
                campo.value = '(' + n.substring(0, 2) + ') ' + n.substring(2, 6) + '-' + n.substring(6);
            } else if (n.length > 2) {
                campo.value = '(' + n.substring(0, 2) + ') ' + n.substring(2);
            } else {
                campo.value = n;
            }
        });
    });

    document.querySelectorAll('.mascara-cnpj').forEach(function (campo) {
        campo.addEventListener('input', function () {
            var n = campo.value.replace(/\D/g, '').substring(0, 14);
            var r = n;
            if (n.length > 12) r = n.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d+)/, '$1.$2.$3/$4-$5');
            else if (n.length > 8) r = n.replace(/^(\d{2})(\d{3})(\d{3})(\d+)/, '$1.$2.$3/$4');
            else if (n.length > 5) r = n.replace(/^(\d{2})(\d{3})(\d+)/, '$1.$2.$3');
            else if (n.length > 2) r = n.replace(/^(\d{2})(\d+)/, '$1.$2');
            campo.value = r;
        });
    });

    // ---------- previa da foto do produto ----------
    document.querySelectorAll('input[type=file][data-previa]').forEach(function (input) {
        input.addEventListener('change', function () {
            var img = document.getElementById(input.dataset.previa);
            if (input.files && input.files[0] && img) {
                img.src = URL.createObjectURL(input.files[0]);
            }
        });
    });

    // ---------- aviso ao cancelar pedido ----------
    var selStatus = document.getElementById('status-pedido');
    if (selStatus) {
        selStatus.form.addEventListener('submit', function (ev) {
            if (selStatus.value === 'cancelado' && selStatus.dataset.atual !== 'cancelado') {
                if (!confirm('Cancelar o pedido? Os produtos vão voltar para o estoque.')) {
                    ev.preventDefault();
                }
            }
        });
    }

    // ---------- tela de novo pedido (admin) ----------
    var formPedido = document.getElementById('form-pedido');
    if (formPedido) {
        var tbody = document.querySelector('#tabela-itens tbody');
        var modelo = tbody.querySelector('.linha-item').cloneNode(true);

        document.getElementById('add-item').addEventListener('click', function () {
            var nova = modelo.cloneNode(true);
            nova.querySelector('.qtd-item').value = 1;
            tbody.appendChild(nova);
            calcularTotal();
        });

        // eventos nas linhas (delegacao, porque as linhas sao criadas depois)
        tbody.addEventListener('change', calcularTotal);
        tbody.addEventListener('input', calcularTotal);
        tbody.addEventListener('click', function (ev) {
            if (ev.target.classList.contains('btn-x')) {
                if (tbody.querySelectorAll('.linha-item').length > 1) {
                    ev.target.closest('tr').remove();
                    calcularTotal();
                }
            }
        });

        formPedido.addEventListener('submit', function (ev) {
            var temProduto = false;
            tbody.querySelectorAll('.sel-produto').forEach(function (s) {
                if (s.value) temProduto = true;
            });
            if (!temProduto) {
                alert('Escolha pelo menos um produto.');
                ev.preventDefault();
            }
        });

        function calcularTotal() {
            var total = 0;
            tbody.querySelectorAll('.linha-item').forEach(function (linha) {
                var sel = linha.querySelector('.sel-produto');
                var preco = parseFloat(sel.options[sel.selectedIndex].dataset.preco || 0);
                var qtd = parseInt(linha.querySelector('.qtd-item').value) || 0;
                var sub = preco * qtd;
                linha.querySelector('.subtotal-item').textContent = formatarReal(sub);
                total += sub;
            });
            document.getElementById('total-pedido').textContent = formatarReal(total);
        }
    }

    // some com a mensagem de sucesso depois de uns segundos
    var alertaOk = document.querySelector('.alerta-ok');
    if (alertaOk) {
        setTimeout(function () { alertaOk.style.display = 'none'; }, 5000);
    }
});


function validarCampo(campo, form) {
    var valor = campo.value.trim();

    if (campo.hasAttribute('data-obrigatorio') && valor === '') {
        return 'Campo obrigatório';
    }
    if (valor === '') return '';

    var min = campo.dataset.min;
    if (min && valor.length < parseInt(min)) {
        return 'Mínimo de ' + min + ' caracteres';
    }

    var tipo = campo.dataset.tipo;
    if (tipo === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor)) {
        return 'E-mail inválido';
    }
    if (tipo === 'telefone' && valor.replace(/\D/g, '').length < 10) {
        return 'Telefone incompleto (coloque o DDD)';
    }
    if (tipo === 'cnpj' && valor.replace(/\D/g, '').length !== 14) {
        return 'CNPJ deve ter 14 números';
    }
    if (tipo === 'positivo' && !(parseFloat(valor) > 0)) {
        return 'Informe um valor maior que zero';
    }

    if (campo.dataset.igual) {
        var outro = form.querySelector('#' + campo.dataset.igual);
        if (outro && outro.value !== campo.value) {
            return 'As senhas não conferem';
        }
    }
    return '';
}

function formatarReal(valor) {
    return 'R$ ' + valor.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

const kits = [...document.querySelectorAll('.kit')];
function totalKit(form) {
    const itens = [...form.querySelectorAll(':checked')];
    form.querySelector('output').textContent = itens.reduce((s,i)=>s+Number(i.dataset.price),0).toLocaleString('pt-BR',{style:'currency',currency:'BRL'});
    form.querySelector('button').disabled = !itens.length;
}
kits.forEach(form=>{totalKit(form);form.onchange=()=>totalKit(form)});
document.querySelector('#estilo')?.addEventListener('change',event=>kits.forEach(form=>form.hidden=form.elements.estilo.value!==event.target.value));
const slides = Array.from(document.querySelectorAll('.weekly-slide'));
if (slides.length > 1) {
    let current = 0;
    function advance(focusButton = false) {
        slides[current].hidden = true;
        current = (current + 1) % slides.length;
        slides[current].hidden = false;
        if (focusButton) slides[current].querySelector('.advance').focus();
    }
    const timer = matchMedia('(prefers-reduced-motion: reduce)').matches
        ? null : setInterval(() => advance(), 6000);
    const spotlight = document.querySelector('.weekly');
    spotlight.addEventListener('focusin', () => clearInterval(timer));
    spotlight.addEventListener('pointerdown', () => clearInterval(timer));
    spotlight.querySelectorAll('.advance').forEach(button => {
        button.addEventListener('click', () => advance(true));
    });
}
document.querySelector('.poster')?.addEventListener('pointermove',e=>e.currentTarget.style.setProperty('--x',(e.clientX/innerWidth*100)+'%'));

document.querySelectorAll('.record').forEach(button => {
    button.addEventListener('click', () => {
        button.setAttribute('aria-pressed', button.getAttribute('aria-pressed') === 'false' ? 'true' : 'false');
    });
});
document.querySelectorAll('[data-login]').forEach(pass => {
    pass.addEventListener('click', () => {
        const form = pass.closest('.caixa-form').querySelector('form');
        form.elements.email.value = pass.dataset.login;
        form.elements.senha.value = pass.dataset.pass;
        form.querySelector('button').focus();
    });
});
document.querySelectorAll('.bolt,.spark,.poster h1').forEach(element => {
    element.addEventListener('pointerdown', () => {
        element.classList.remove('jump');
        void element.offsetWidth;
        element.classList.add('jump');
    });
});
