<?php ob_start() ?>

<form action="index.php?ctl=buscarAlimentosCombinada" method="post">
	<label for="nombre">Nombre:</label>
	<input type="text" name="nombre" id="nombre" value="<?php echo $params['nombre'] ?>">

	<label for="energia">Energía mínima:</label>
	<input type="text" name="energia" id="energia" value="<?php echo $params['energia'] ?>">

	<input type="submit" value="Buscar" class="nav-btn">
</form>

<?php if (count($params['resultado']) > 0): ?>
<table class="tabla-calida">
	<tr>
		<th>Alimento</th>
		<th>Energía</th>
	</tr>
	<?php foreach ($params['resultado'] as $a): ?>
	<tr>
		<td>
			<a href="index.php?ctl=ver&id=<?php echo $a['id'] ?>">
				<?php echo $a['nombre'] ?>
			</a>
		</td>
		<td><?php echo $a['energia'] ?></td>
	</tr>
	<?php endforeach; ?>
</table>
<?php endif; ?>

<?php $contenido = ob_get_clean() ?>
<?php include 'layout.php' ?>
