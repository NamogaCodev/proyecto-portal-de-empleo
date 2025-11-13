<?php
    namespace model;

    class Rol {
        private $id;
        private $nombre_rol;

        public function __construct($id = null, $nombre_rol = null){
            $this->id = $id;
            $this->nombre_rol = $nombre_rol;
        }

        public function getId() {
            return $this->id;
        }

        public function getNombreRol() {
            return $this->nombre_rol;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function setNombreRol($nombre_rol) {
            $this->nombre_rol = $nombre_rol;
        }
    }
?>