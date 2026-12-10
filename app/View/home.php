<div class="main-container my-4 feed-container">
  <?php foreach ($dados['postagem'] as $value): ?>
    <div class="card post mb-4 shadow-sm">
      <div class="card-body">
        <div class="d-flex align-items-center mb-3">
          <!-- Foto de perfil -->
          <div class="text-center">
            <?php if (!empty($value['foto_perfil'])): ?>
              <?php if (!empty($value['pessoa_fisica_id'])): ?>
                <img src="<?= baseUrl() . 'fotoPF.php?id=' . $value['curriculum_id'] ?>" class="rounded-circle perfil me-3">
              <?php else: ?>
                <img src="<?= baseUrl() . 'fotoPJ.php?id=' . $value['estabelecimento_id'] ?>" class="rounded-circle perfil me-3">
              <?php endif; ?>
            <?php else: ?>
              <img src="<?= baseUrl() ?>assets/img/default-profile.png" class="rounded-circle perfil me-3">
            <?php endif; ?>
          </div>

          <!-- Nome e data da postagem -->
          <div>
            <h6 class="mb-0"><?= e($value['nome']) ?></h6>
            <small class="text-muted">Postado em <?= date('d/m/Y H:i', strtotime($value['data_criacao'])) ?></small>
          </div>
        </div>

        <!-- Imagem da postagem -->
        <?php if (!empty($value['imagem'])): ?>
          <img src="<?= baseUrl() . 'post.php?id=' . $value['postagem_id'] ?>" class="img-fluid rounded imagem-post mb-3">
        <?php endif; ?>

        <!-- Comentário da postagem -->
        <p><?= e($value['comentario']) ?></p>

      </div>
    </div>
  <?php endforeach; ?>
</div>