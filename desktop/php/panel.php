<?php

if (!isConnect()) {
	throw new Exception('{{401 - Accès non autorisé}}');
}

$pluginName = init('m');

$eqLogics = eqLogic::byType($pluginName);
if (!$eqLogics) {
	throw new Exception('{{Aucun équipement trouvé. Pour en créer un, allez dans Plugins -> Objets connectés -> My BMW.<br/> Puis cliquz sur Ajouter et paramétrez le !}}');
}

// Véhicules activés uniquement
$vehicles = array_filter($eqLogics, function ($myBMW) {
	return $myBMW->getIsEnable() == 1;
});

// Véhicule affiché : celui demandé dans l'URL, sinon le premier de la liste
$activeId = init('eqLogic_id');
if ($activeId == '' && count($vehicles) > 0) {
	$activeId = reset($vehicles)->getId();
}

?>

<!-- Le fond et les couleurs viennent des fichiers CSS du panel (myBMW_panel_style_common.css + thème), chargés par le template -->
<div class="row row-overflow mybmw-panel-page">

	<!-- Sélection du véhicule -->
	<div class="col-lg-2 col-md-3 col-sm-4 mybmw-panel-page__sidebar" id="div_display_eqLogicList">
		<div class="mybmw-panel-page__title">{{Mes véhicules}}</div>
		<ul class="mybmw-vehicle-list">
			<?php
			foreach ($vehicles as $myBMW) {
				$isActive = ($myBMW->getId() == $activeId);
				echo '<li class="mybmw-vehicle-list__item li_object' . ($isActive ? ' is-active active' : '') . '">';
				echo '<a data-eqLogic_id="' . $myBMW->getId() . '" href="index.php?v=d&p=panel&m=' . $pluginName . '&eqLogic_id=' . $myBMW->getId() . '">';
				echo '<i class="fas fa-car"></i><span>' . $myBMW->getName() . '</span>';
				echo '</a></li>';
			}
			?>
		</ul>
	</div>

	<!-- Panel du véhicule sélectionné -->
	<div class="col-lg-10 col-md-9 col-sm-8 mybmw-panel-page__content" id="div_display_eqLogic">
		<div class="mybmw-panel-page__scroll">
			<?php
			foreach ($vehicles as $myBMW) {
				if ($myBMW->getId() == $activeId) {
					echo $myBMW->toHtml('panel');
				}
			}
			?>
		</div>
	</div>

</div>

<?php include_file('desktop', 'panel', 'js', 'myBMW');?>
