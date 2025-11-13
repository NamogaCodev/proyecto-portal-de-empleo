<?php
    namespace model;

    class Empresa {
        private $id;
        private $nombre;
        private $telefono;
        private $direccion;
        private $nombre_persona;
        private $telefono_persona;
        private $logo;
        private $user_id;

        public function __construct($id = null, $nombre = null, $telefono = null, $direccion = null, $nombre_persona = null, $telefono_persona = null, $logo = null, $user_id = null){
            $this->id = $id;
            $this->nombre = $nombre;
            $this->telefono = $telefono;
            $this->direccion = $direccion;
            $this->nombre_persona = $nombre_persona;
            $this->telefono_persona = $telefono_persona;
            $this->logo = $logo;
            $this->user_id = $user_id;
        }

        public function getId() {
            return $this->id;
        }

        public function getNombre() {
            return $this->nombre;
        }

        public function getTelefono() {
            return $this->telefono;
        }

        public function getDireccion() {
            return $this->direccion;
        }

        public function getNombrePersona() {
            return $this->nombre_persona;
        }

        public function getTelefonoPersona() {
            return $this->telefono_persona;
        }

        public function getLogo() {
            return $this->logo;
        }

        public function getUserId() {
            return $this->user_id;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function setNombre($nombre) {
            $this->nombre = $nombre;
        }

        public function setTelefono($telefono) {
            $this->telefono = $telefono;
        }

        public function setDireccion($direccion) {
            $this->direccion = $direccion;
        }

        public function setNombrePersona($nombre_persona) {
            $this->nombre_persona = $nombre_persona;
        }

        public function setTelefonoPersona($telefono_persona) {
            $this->telefono_persona = $telefono_persona;
        }

        public function setLogo($logo) {
            $this->logo = $logo;
        }

        public function setUserId($user_id) {
            $this->user_id = $user_id;
        }
    }
?>