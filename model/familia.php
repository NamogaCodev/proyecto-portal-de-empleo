<?php
    namespace model;
    
    class Familia {
        private $id;
        private $nombre;

        public function __construct($id = null, $nombre = null){
            $this->id = $id;
            $this->nombre = $nombre;
        }

        public function getId() {
            return $this->id;
        }

        public function getNombre() {
            return $this->nombre;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function setNombre($nombre) {
            $this->nombre = $nombre;
        }
    }
?>