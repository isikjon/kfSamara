<?php

	require_once __SITE_PATH . 'plugins/vendor/autoload.php';

	use Location\Coordinate;
	use Location\Polygon;

	class geo {

		public static function byAreaGet($area, $latitude, $longitude) {
			$geofence = new Polygon();
			for ($i = 0, $j = sizeof($area)-1; $i<$j; $i++) $geofence->addPoint(new Coordinate($area[$i][1], $area[$i][0]));
			$coordinate = new Coordinate($latitude, $longitude);
			return $geofence->contains($coordinate);
		}

	}

?>