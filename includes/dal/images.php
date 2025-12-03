<?php

	require_once __ENTITIES		. 'image.php';

	class Images {

		public function add(imageInfo $data) {
			$idx = $data->index === 0 ? '' : '_' . $data->index;
			$name = $_FILES['image']['name'];
			$filename = sprintf('%s_%s%s_%s', $data->type, $data->id, $idx, $name);
			$path = sprintf('%s%s', __ASSETS . $data->type . 's/', $filename);
			$out = @move_uploaded_file($_FILES['image']['tmp_name'], $path);

			return null;
		}

		public function delete(imageInfo $data) {
			//$idx = $data->index === 0 ? '' : '_' . $data->index;
			//@unlink(sprintf('%s%ss/%s_%s%s.%s', __ASSETS, $data->type, $data->type, $data->id, $idx, 'jpg'));
			//@unlink(sprintf('%s%ss/%s_%s%s.%s', __ASSETS, $data->type, $data->type, $data->id, $idx, 'png'));
		}

	}

?>