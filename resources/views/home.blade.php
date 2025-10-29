<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sabor do Brasil</title>
  

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #fafafa;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ======= GRID PRINCIPAL ======= */
    .container {
      display: grid;
      grid-template-columns: 330px 600px 350px;
      flex: 1;
    }

    .coluna {
      padding: 20px;
      border: 1px solid #ccc;
      background-color: #fff;
    }

    /* ======= COLUNA PERFIL ======= */
    .perfil {
      text-align: center;
    }

    .logo {
      width: 70px;
      border: 1px solid #D97014;
      border-radius: 10px;
      margin-bottom: 10px;
    }

    .titulo {
      color: #000;
      margin-bottom: 5px;
    }

    .linha {
      width: 80%;
      border: 1px solid #ccc;
      margin: 0 auto 15px auto;
    }

    .interacoes {
      display: flex;
      justify-content: space-around;
      align-items: center;
      margin-top: 10px;
    }

    .interacoes .numero {
      font-size: 24px;
      font-weight: bold;
      margin: 0;
    }

    .interacoes .rotulo {
      font-size: 14px;
      color: #555;
      margin: 0;
    }

    /* ======= COLUNA PUBLICAÇÕES ======= */
    .publicacoes {
      border: 1px solid #ccc;
      padding: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 20px;
    }

    .titulo-publicacoes {
      text-align: center;
      color: #000;
      font-size: 22px;
      margin-bottom: 15px;
      border-bottom: 2px solid #C2BEBE;
      padding-bottom: 5px;
      width: 100%;
    }

    .card-publicacao {
      border: 1px solid #C2BEBE;
      padding: 10px 15px;
      background-color: #fff;
      width: 90%;
      max-width: 600px;
    }

    .titulo-prato {
      color: #000;
      font-size: 18px;
      margin: 5px 0;
      text-align: left;
    }

    .imagem-prato {
      width: 100%;
      margin-bottom: 10px;
      border-radius: 10px;
    }

    .rodape-publicacao {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 14px;
    }

    .lado-esquerdo {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .interacoes-prato {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .icone {
      width: 18px;
      height: 18px;
    }

    /* ======= COLUNA LOGIN ======= */
    .login {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .bt_entrar {
      background-color: #d97014;
      color: white;
      padding: 12px 40px;
      border-radius: 15px;
      font-size: 18px;
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }

    .bt_entrar:hover {
      background-color: #e08e00;
    }

    /* ======= BOTÕES LIKE/DISLIKE ======= */
    .botao-com-imagem1, .botao-com-imagem2 {
      width: 20px;
      height: 20px;
      border: none;
      background-size: cover;
      cursor: pointer;
    }

    .botao-com-imagem1 {
      background-image: url('flecha_cima_vazia.svg');
    }

    .botao-com-imagem2 {
      background-image: url('flecha_baixo_vazia.svg');
    }

    .botao-com-imagem1:active {
      background-image: url('flecha_cima_cheia.svg');
    }

    .botao-com-imagem2:active {
      background-image: url('flecha_baixo_cheia.svg');
    }

    /* ======= POP-UP ======= */
     /* ======= POP-UP LOGIN ======= */
    .popup {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    .popup-content {
      background-color: white;
      padding: 25px 30px;
      border-radius: 15px;
      text-align: center;
      width: 300px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    .popup-content h2 {
      margin-bottom: 20px;
    }

    .popup-content input {
      width: 100%;
      padding: 8px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .popup-content input.erro {
      border-color: red;
    }

    .botoes-popup {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    .btn-cancelar {
      background: none;
      border: 2px solid #D97014;
      color: #D97014;
      padding: 8px 18px;
      border-radius: 10px;
      cursor: pointer;
    }

    .btn-entrar {
      background-color: #D97014;
      color: #fff;
      border: none;
      padding: 8px 18px;
      border-radius: 10px;
      cursor: pointer;
    }

    .mensagem-erro {
      color: red;
      font-size: 13px;
      margin-top: 10px;
    }

    footer {
      background-color: #D97014;
      color: white;
      text-align: center;
      padding: 12px 0;
      font-size: 14px;
      font-weight: bold;
      margin-top: auto;
    }

    /* ===== RODAPÉ ===== */
footer {
  background-color: #D97014;
  color: white;
  text-align: center;
  padding: 12px 0;
  font-size: 14px;
  font-weight: bold;
  margin-top: auto;
}

.rodape-conteudo {
  display: flex;
  justify-content: space-between;
  align-items: center;
  max-width: 900px;
  margin: 0 auto;
  padding: 0 20px;
}

.rodape-texto-esquerda,
.rodape-texto-direita {
  flex: 1;
  text-align: center;
}

.rodape-icones {
  display: flex;
  gap: 15px;
  align-items: center;
  justify-content: center;
  flex: 1;
}

.icone-rodape {
  width: 20px;
  height: 20px;
  cursor: pointer;
  filter: brightness(0) invert(1); /* deixa branco */
  transition: transform 0.2s;
}

.icone-rodape:hover {
  transform: scale(1.2);
}

  </style>
</head>

<body>

  <div class="container">
    <!-- COLUNA 1 -->
    <div class="coluna perfil">
      <img src="logo_sabor_do_brasil.png" alt="Logo Sabor do Brasil" class="logo">
      <h2 class="titulo">Sabor do Brasil</h2>
      <hr class="linha">

      <div class="interacoes">
        <div class="like">
          <p class="numero">9</p>
          <p class="rotulo">Likes</p>
        </div>
        <div class="dislike">
          <p class="numero">12</p>
          <p class="rotulo">Dislikes</p>
        </div>
      </div>
    </div>

    <!-- COLUNA 2 -->
    <div class="coluna publicacoes">
      <h1 class="titulo-publicacoes">Publicações</h1>

      <!-- PUBLICAÇÃO 1 -->
      <div class="card-publicacao">
        <h2 class="titulo-prato">Torresmo Crocante</h2>
        <img src="publicacao01.png" alt="Torresmo Crocante" class="imagem-prato">

        <div class="rodape-publicacao">
          <div class="lado-esquerdo">
            <div class="interacoes-prato">
              <button class="botao-com-imagem1"></button>
              <span class="numero">2</span>
              <button class="botao-com-imagem2"></button>
              <span class="numero">1</span>
            </div>
          </div>
          <div class="lado-direito">
            <div class="comentarios">
              <img src="chat.svg" alt="Comentários" class="icone">
              <span class="numero">4</span>
            </div>
          </div>
        </div>
      </div>

      <!-- PUBLICAÇÃO 2 -->
      <div class="card-publicacao">
        <h2 class="titulo-prato">Cuscuz Paulista</h2>
        <img src="publicacao02.png" alt="Cuscuz Paulista" class="imagem-prato">

        <div class="rodape-publicacao">
          <div class="lado-esquerdo">
            <div class="interacoes-prato">
              <button class="botao-com-imagem1"></button>
              <span class="numero">2</span>
              <button class="botao-com-imagem2"></button>
              <span class="numero">1</span>
            </div>
          </div>
          <div class="lado-direito">
            <div class="comentarios">
              <img src="chat.svg" alt="Comentários" class="icone">
              <span class="numero">10</span>
            </div>
          </div>
        </div>
      </div>

      <!-- PUBLICAÇÃO 3 -->
      <div class="card-publicacao">
        <h2 class="titulo-prato">Frango com cubos de batata</h2>
        <img src="publicacao03.png" alt="Frango com cubos de batata" class="imagem-prato">

        <div class="rodape-publicacao">
          <div class="lado-esquerdo">
            <div class="interacoes-prato">
              <button class="botao-com-imagem1"></button>
              <span class="numero">2</span>
              <button class="botao-com-imagem2"></button>
              <span class="numero">1</span>
            </div>
          </div>
          <div class="lado-direito">
            <div class="comentarios">
              <img src="chat.svg" alt="Comentários" class="icone">
              <span class="numero">2</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- COLUNA 3 -->
    <div class="coluna login">
      <button class="bt_entrar" id="abrirPopup">Entrar</button>
    </div>
  </div>

  <!-- POP-UP -->
   <div id="popup" class="popup">
    <div class="popup-content">
      <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" :value="__('Password')" />

            <input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

            <button class="ms-3">
                {{ __('Log in') }}
            </button>
        </div>
    </form>
    </div>
  </div>

  <!-- RODAPÉ -->
 <footer>
  <div class="rodape-conteudo">
    <span class="rodape-texto-esquerda">Sabor do Brasil</span>

    <div class="rodape-icones">
      <!-- TROQUE OS NOMES DOS ARQUIVOS PELOS SEUS -->
      <img src="instagram.svg" alt="Instagram" class="icone-rodape">
      <img src="Twitter.svg" alt="Twitter" class="icone-rodape">
      <img src="whatsapp.svg" alt="WhatsApp" class="icone-rodape">
      <img src="Globe.svg" alt="WhatsApp" class="icone-rodape">
    </div>

    <span class="rodape-texto-direita">Copyright - 2024</span>
  </div>
</footer>


  <!-- JAVASCRIPT -->
    

<script>
    const popup = document.getElementById('popup');
    const abrir = document.getElementById('abrirPopup');
    const cancelar = document.getElementById('cancelar');
    const entrar = document.getElementById('entrar');

    abrir.onclick = () => popup.style.display = 'flex';
    cancelar.onclick = () => popup.style.display = 'none';

    entrar.onclick = () => {
      usuario.classList.remove('erro');
      senha.classList.remove('erro');
      msgErro.textContent = '';
    };
</script>


</body>
</html>

</body>
</html>