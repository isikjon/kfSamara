<?php

	require_once __ENGINE	. 'sections.php';

	require_once __ENUMS	. 'commonstatus.php';

	class ProductsController extends ProductsBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function byIdsGet($ids) {
			$res = $this->controller->byIdsGet($ids);
			Logs::add(null);
			return $res;
		}

		public function actualCheck($data) {
			$areaId = isset($data['areaId']) ? $data['areaId'] : null;
			$ids = isset($data['ids']) ? $data['ids'] : null;
			$sections = new SectionsController($this->conn, 'sections');
			$sectionsAll = $sections->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE)),'orders' => array(array('k' => 'sortOrder', 'isd' => BaseOrderTypeEnum::ASC))));
			$active = array();
			$inactive = array();
			$products = sizeof($ids) ? $this->byIdsGet($ids) : array();
			for ($i = 0, $j = sizeof($products); $i < $j; $i++) {
				if ($products[$i]->status === CommonStatusEnum::ACTIVE) {
					$isOff = $this->isAreaOff($products[$i], $areaId);
					if ($isOff) {
						array_push($inactive, $products[$i]);
						continue;
					}
					$sec = $this->sectionGet($products[$i]->sectionId, $sectionsAll);
					if ($sec) {
						array_push($active, $products[$i]);
						continue;
					}
				}
				array_push($inactive, $products[$i]);
			}
			return array('active' => $active, 'inactive' => $inactive);
		}

		// functions

		private function isAreaOff($product, $areaId) {
			if ($product->area1Off === 1 && $product->area2Off === 1) return true;
			if ($areaId === 1) return $product->area1Off === 1;
			if ($areaId === 2) return $product->area2Off === 1;
			return false;
		}

		private function sectionGet($id, $sections) {
			foreach ($sections as $sec) {
				if ($sec->id === $id) return $sec;
			}
			return null;
		}

	}

?>