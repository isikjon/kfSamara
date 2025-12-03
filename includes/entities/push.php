<?php

	class pushInfo {

		public $title, $subtitle, $text, $tag, $value, $data, $target;

		function __construct($data = null) {
			if (!is_null($data)) {
				$this->title = isset($data['title']) ? $data['title'] : null;
				$this->subtitle = isset($data['subtitle']) ? $data['subtitle'] : null;
				$this->text = isset($data['text']) ? $data['text'] : null;
				$this->tag = isset($data['tag']) ? $data['tag'] : null;
				$this->value = isset($data['value']) ? $data['value'] : null;
				$this->data = isset($data['data']) ? $data['data'] : null;
				$this->target = isset($data['target']) ? $data['target'] : null;
			}
			return $this;
		}

		public static function create($title, $subtitle, $text, $tag, $value, $data, $target) {
			$instance = new self(null);
			$instance->title = $title;
			$instance->subtitle = $subtitle;
			$instance->text = $text;
			$instance->tag = $tag;
			$instance->value = $value;
			$instance->data = $data;
			$instance->target = $target;
			return $instance;
		}

	}

?>