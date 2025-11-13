<?php
    namespace model;

    class Ciclo {
        private $id;
        private $nombre;
        private $nivel;
        private $familia;

        public function __construct($id = null, $nombre = null, $nivel = null, $familia = null){
            $this->id = $id;
            $this->nombre = $nombre;
            $this->nivel = $nivel;
            $this->familia = $familia;
        }

        public function getId() {
            return $this->id;
        }

        public function getNombre() {
            return $this->nombre;
        }

        public function getNivel() {
            return $this->nivel;
        }

        public function getFamilia() {
            return $this->familia;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function setNombre($nombre) {
            $this->nombre = $nombre;
        }

        public function setNivel($nivel) {
            $this->nivel = $nivel;
        }

        public function setFamilia($familia) {
            $this->familia = $familia;
        }
    }
?>