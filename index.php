<!DOCTYPE html>
<html lang="PT-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Currículo</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="curriculo.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@400;600&family=Playfair+Display:wght@500&display=swap" rel="stylesheet">
</head>

<body>

    <!-- Hero -->
    <section class="hero">
        <video class="hero__background" autoplay muted loop>
            <source src="3866539-hd_1920_1080_25fps.mp4" type="video/mp4" />
        </video>
        <div class="hero__foreground">
            <h1 class="hero__title">Facilitando seu dia!</h1>
            <p class="hero__text">Criador de currículo gratuito.</p>
        </div>
    </section>

    <!-- Formulário -->
    <div class="card-dados">
        <h2>1 Dados Pessoais</h2>
        <form class="form-dados" action="gerar_curriculo.php" method="POST" enctype="multipart/form-data">
            <div class="campo"><label>Nome completo:</label><input type="text" name="nome" required></div>
            <div class="campo"><label>Data de nascimento:</label><input type="date" id="nasc" name="nasc" required></div>
            <div class="campo"><label>Idade:</label><input type="number" id="idade" name="idade" readonly></div>

            <!-- 🧩 Novos campos de dados pessoais -->
            <div class="campo">
                <label for="nacionalidade">Nacionalidade</label>
                <input type="text" id="nacionalidade" name="nacionalidade" placeholder="Ex: Brasileira">
            </div>

            <div class="campo">
                <label for="sexo">Sexo</label>
                <select id="sexo" name="sexo">
                    <option value="">Selecione...</option>
                    <option value="Feminino">Feminino</option>
                    <option value="Masculino">Masculino</option>
                    <option value="Outro">Outro</option>
                    <option value="Prefiro não informar">Prefiro não informar</option>
                </select>
            </div>

            <div class="campo">
                <label for="estado">Estado</label>
                <input type="text" id="estado" name="estado" placeholder="Ex: São Paulo">
            </div>

            <div class="campo">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" name="cidade" placeholder="Ex: Campinas">
            </div>

            <div class="campo">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="exemplo@dominio.com">
            </div>

            <!-- Campo de foto (mantido) -->
            <div class="campo foto-perfil-container">
                <label>Foto do perfil</label>
                <div class="foto-preview" id="preview"></div>
                <input type="file" id="foto-upload" name="foto" accept="image/*">
            </div>


            <div class="campo" style="grid-column: span 2;">
                <label>Objetivo profissional:</label>
                <textarea name="objetivo" rows="4" placeholder="Ex: Atuar na área de tecnologia..."></textarea>
            </div>

            <h2 style="grid-column: span 2;">Formação Acadêmica</h2>
            <div id="formacoes"></div>
            <button type="button" class="botao-adicionar" id="addFormacao">+ Adicionar Formação</button>

            <h2 style="grid-column: span 2;">Experiência Profissional</h2>
            <div id="experiencias"></div>
            <button type="button" class="botao-adicionar" id="addExp">+ Adicionar Experiência</button>

            <button type="submit" class="botao-salvar">Gerar Currículo</button>
        </form>
    </div>

    <div class="progress my-4">
        <div class="progress-bar bg-success" id="progressBar" role="progressbar" style="width: 0%">0% completo</div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script principal -->
    <script>
        // Calcular idade automaticamente
        document.getElementById('nasc').addEventListener('change', function() {
            const nasc = new Date(this.value);
            const hoje = new Date();
            let idade = hoje.getFullYear() - nasc.getFullYear();
            const m = hoje.getMonth() - nasc.getMonth();
            if (m < 0 || (m === 0 && hoje.getDate() < nasc.getDate())) idade--;
            document.getElementById('idade').value = idade;
        });

        // Preview da imagem
        const inputFoto = document.getElementById('foto-upload');
        const preview = document.getElementById('preview');
        inputFoto.addEventListener('change', function() {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.style.backgroundImage = `url(${e.target.result})`;
            };
            reader.readAsDataURL(this.files[0]);
        });


        // Adicionar formação
        const formacoes = document.getElementById('formacoes');
        document.getElementById('addFormacao').addEventListener('click', () => {
            const div = document.createElement('div');
            div.classList.add('campo');
            div.innerHTML = `<input type="text" name="formacao[]" placeholder="Curso - Instituição - Ano de Conclusão">`;
            formacoes.appendChild(div);
        });

        // Adicionar experiência
        const experiencias = document.getElementById('experiencias');
        document.getElementById('addExp').addEventListener('click', () => {
            const div = document.createElement('div');
            div.classList.add('campo');
            div.innerHTML = `<input type="text" name="experiencia[]" placeholder="Cargo - Empresa - Período">`;
            experiencias.appendChild(div);
        });
        // Atualizar barra de progresso
        const progressBar = document.getElementById('progressBar');
        const inputs = document.querySelectorAll('.form-dados input, .form-dados select, .form-dados textarea');

        // Função que atualiza a barra
        function atualizarProgresso() {
            let preenchidos = 0;
            inputs.forEach(input => {
                if (input.value.trim() !== '') {
                    preenchidos++;
                }
            });

            // Calcula porcentagem com base no total de campos
            const total = inputs.length;
            const porcentagem = Math.round((preenchidos / total) * 100);

            // Atualiza visualmente a barra
            progressBar.style.width = `${porcentagem}%`;
            progressBar.innerText = `${porcentagem}% completo`;
        }

        // Detecta mudança nos campos
        inputs.forEach(input => {
            input.addEventListener('input', atualizarProgresso);
            input.addEventListener('change', atualizarProgresso);
        });
        if (porcentagem < 50) {
            progressBar.classList.remove('bg-success');
            progressBar.classList.add('bg-warning');
        } else if (porcentagem < 80) {
            progressBar.classList.remove('bg-warning');
            progressBar.classList.add('bg-info');
        } else {
            progressBar.classList.remove('bg-info');
            progressBar.classList.add('bg-success');
        }
    </script>
</body>

</html>