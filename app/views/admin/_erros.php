<?php if (!empty($erros)): ?>
    <div class="alerta alerta-erro">
        <b>Corrija os campos abaixo:</b>
        <ul>
            <?php foreach ($erros as $er): ?>
                <li><?= e($er) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
