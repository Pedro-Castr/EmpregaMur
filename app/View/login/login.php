<div class="main-container login-wrapper">
  <div class="login-box">
    <h3 class="text-center mb-4">Acesse sua conta</h3>
    <form action="login/signIn" method="POST">
      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= setValor('email') ?>" required>
      </div>
      <div class="mb-1">
        <label for="senha" class="form-label">Senha</label>
        <input type="password" class="form-control" id="senha" name="senha" required>
      </div>
      <button type="submit" class="btn btn-primary w-100 mt-3">Entrar</button>
    </form>

    <!-- Acesso rápido para quem está conhecendo o projeto -->
    <div class="border-top mt-4 pt-3 text-center">
      <small class="text-muted d-block mb-2">Só quer conhecer o sistema? Entre com uma conta de demonstração:</small>
      <?php foreach (['Candidato' => CONTAS_DEMO[0], 'Empresa' => CONTAS_DEMO[1]] as $rotulo => $email): ?>
        <form action="<?= baseUrl() ?>login/signIn" method="POST" class="d-inline">
          <input type="hidden" name="email" value="<?= $email ?>">
          <input type="hidden" name="senha" value="<?= SENHA_DEMO ?>">
          <button type="submit" class="btn btn-outline-primary btn-sm m-1">Entrar como <?= $rotulo ?></button>
        </form>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-3">
      <small>Não tem uma conta? <a href="<?= baseUrl() ?>cadastro">Cadastre-se</a></small>
    </div>
  </div>
</div>