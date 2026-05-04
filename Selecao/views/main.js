function carregarBandeira() {
    const select = document.getElementById('selecaoSelect');
    const preview = document.getElementById('previewBandeira');
    const hidden = document.getElementById('bandeiraHidden');
    
    const pais = select.value;
    if (pais) {
        // Mapeamento direto (ou use AJAX com paises.json)
        const bandeiras = {
            'Brasil': 'Selecao/assets/bandeiras/brasil.png',
            'Argentina': 'assets/bandeiras/argentina.png',
            'Franca': 'assets/bandeiras/franca.png',
            'Alemanha': 'assets/bandeiras/alemanha.png',
            'Inglaterra': 'assets/bandeiras/inglaterra.png',
            'Espanha': 'assets/bandeiras/espanha.png',
            'Portugal': 'assets/bandeiras/portugal.png',
            'Holanda': 'assets/bandeiras/holanda.png'
        };
        
        const caminho = bandeiras[pais];
        if (caminho) {
            preview.src = caminho;
            preview.style.display = 'inline';
            hidden.value = caminho;  // Salva no hidden para POST
        }
    } else {
        preview.style.display = 'none';
        hidden.value = '';
    }
}
